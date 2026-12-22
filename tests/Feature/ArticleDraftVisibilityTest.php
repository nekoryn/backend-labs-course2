<?php

namespace Tests\Feature;

use App\Events\NewArticleEvent;
use App\Jobs\VeryLongJob;
use App\Models\Article;
use App\Models\Comment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class ArticleDraftVisibilityTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_policy_allows_only_moderators_to_view_drafts(): void
    {
        $draft = Article::factory()->draft()->create();
        $published = Article::factory()->published()->create();

        $moderatorView = Gate::forUser($this->moderator())->inspect('view', $draft);
        $this->assertTrue($moderatorView->allowed());

        $reader = $this->reader();
        $readerDraftView = Gate::forUser($reader)->inspect('view', $draft);
        $this->assertTrue($readerDraftView->denied());
        $this->assertSame(404, $readerDraftView->status());
        $this->assertTrue(Gate::forUser($reader)->inspect('view', $published)->allowed());

        $guestDraftView = Gate::forUser(null)->inspect('view', $draft);
        $this->assertTrue($guestDraftView->denied());
        $this->assertSame(404, $guestDraftView->status());
        $this->assertTrue(Gate::forUser(null)->inspect('view', $published)->allowed());
    }

    public function test_guest_does_not_see_drafts_in_article_index(): void
    {
        $published = Article::factory()->published()->create(['title' => 'Опубликованная новость']);
        $draft = Article::factory()->draft()->create(['title' => 'Секретный черновик']);

        $this->get(route('articles.index'))
            ->assertOk()
            ->assertSee($published->title)
            ->assertDontSee($draft->title)
            ->assertDontSee(route('articles.show', $draft), false);
    }

    public function test_reader_does_not_see_drafts_in_article_index(): void
    {
        $published = Article::factory()->published()->create(['title' => 'Новость для читателя']);
        $draft = Article::factory()->draft()->create(['title' => 'Черновик не для читателя']);

        $this->actingAs($this->reader())
            ->get(route('articles.index'))
            ->assertOk()
            ->assertSee($published->title)
            ->assertDontSee($draft->title);
    }

    public function test_moderator_sees_drafts_and_published_articles_in_article_index(): void
    {
        $published = Article::factory()->published()->create(['title' => 'Опубликованный материал']);
        $draft = Article::factory()->draft()->create(['title' => 'Черновик модератора']);

        $this->actingAs($this->moderator())
            ->get(route('articles.index'))
            ->assertOk()
            ->assertSee($published->title)
            ->assertSee($draft->title)
            ->assertSee('Черновик');
    }

    public function test_article_index_cache_does_not_leak_drafts_between_moderators_and_public(): void
    {
        $draft = Article::factory()->draft()->create(['title' => 'Кешированный черновик']);
        $moderator = $this->moderator();

        $this->actingAs($moderator)->get(route('articles.index'))->assertSee($draft->title);
        $this->asGuest()->get(route('articles.index'))->assertOk()->assertDontSee($draft->title);
        $this->actingAs($moderator)->get(route('articles.index'))->assertSee($draft->title);

        $this->asGuest()->get(route('articles.index'))->assertOk()->assertDontSee($draft->title);
        $this->actingAs($moderator)->get(route('articles.index'))->assertSee($draft->title);
        $this->asGuest()->get(route('articles.index'))->assertOk()->assertDontSee($draft->title);
    }

    public function test_guest_cannot_open_draft_article_directly(): void
    {
        $draft = Article::factory()->draft()->create(['title' => 'Недоступный черновик']);

        $this->get(route('articles.show', $draft))
            ->assertNotFound()
            ->assertDontSee($draft->title);
    }

    public function test_reader_cannot_open_draft_article_directly(): void
    {
        $draft = Article::factory()->draft()->create(['title' => 'Черновик по прямой ссылке']);

        $this->actingAs($this->reader())
            ->get(route('articles.show', $draft))
            ->assertNotFound()
            ->assertDontSee($draft->title);
    }

    public function test_moderator_can_open_draft_article_directly(): void
    {
        $draft = Article::factory()->draft()->create([
            'title' => 'Черновик открыт модератором',
            'content' => 'Текст черновика для проверки',
        ]);

        $this->actingAs($this->moderator())
            ->get(route('articles.show', $draft))
            ->assertOk()
            ->assertSee($draft->title)
            ->assertSee($draft->content);
    }

    public function test_guest_cannot_view_comments_of_draft_article(): void
    {
        $draft = Article::factory()->draft()->create();
        $comment = Comment::factory()->approved()->for($draft)->create();

        $this->get(route('articles.comments.index', $draft))->assertNotFound();
        $this->get(route('articles.comments.show', [$draft, $comment]))->assertNotFound();
    }

    public function test_reader_cannot_access_comment_routes_of_draft_article(): void
    {
        $reader = $this->reader();
        $draft = Article::factory()->draft()->create();
        $comment = Comment::factory()->approved()->for($draft)->create([
            'user_id' => $reader->id,
            'content' => 'Комментарий к черновику',
        ]);

        $this->actingAs($reader)->get(route('articles.comments.index', $draft))->assertNotFound();
        $this->actingAs($reader)->get(route('articles.comments.create', $draft))->assertNotFound();
        $this->actingAs($reader)->post(route('articles.comments.store', $draft), [
            'content' => 'Попытка комментирования черновика',
        ])->assertNotFound();
        $this->actingAs($reader)->get(route('articles.comments.show', [$draft, $comment]))->assertNotFound();
        $this->actingAs($reader)->get(route('articles.comments.edit', [$draft, $comment]))->assertNotFound();
        $this->actingAs($reader)->put(route('articles.comments.update', [$draft, $comment]), [
            'content' => 'Изменённый комментарий',
        ])->assertNotFound();
        $this->actingAs($reader)->delete(route('articles.comments.destroy', [$draft, $comment]))
            ->assertNotFound();

        $this->assertSame(1, $draft->comments()->count());
        $this->assertSame('Комментарий к черновику', $comment->fresh()->content);
    }

    public function test_moderator_can_access_comments_of_draft_article(): void
    {
        $moderator = $this->moderator();
        $draft = Article::factory()->draft()->create(['title' => 'Черновик с комментарием']);
        $comment = Comment::factory()->approved()->for($draft)->create([
            'content' => 'Видимый модератору комментарий',
        ]);

        $this->actingAs($moderator)
            ->get(route('articles.comments.index', $draft))
            ->assertOk()
            ->assertSee('Видимый модератору комментарий');

        $this->actingAs($moderator)
            ->get(route('articles.comments.show', [$draft, $comment]))
            ->assertOk()
            ->assertSee('Видимый модератору комментарий');
    }

    public function test_api_index_and_show_hide_drafts_from_guests(): void
    {
        $published = Article::factory()->published()->create(['title' => 'Опубликованная в API']);
        $draft = Article::factory()->draft()->create(['title' => 'Черновик в API']);

        $this->getJson(route('api.articles.index'))
            ->assertOk()
            ->assertJsonPath('articles.total', 1)
            ->assertJsonFragment(['title' => $published->title])
            ->assertJsonMissing(['title' => $draft->title]);

        $this->getJson(route('api.articles.show', $draft))
            ->assertNotFound()
            ->assertJsonMissing(['title' => $draft->title]);
    }

    public function test_api_index_and_show_hide_drafts_from_reader_with_token(): void
    {
        $draft = Article::factory()->draft()->create(['title' => 'Скрытый API черновик']);
        $token = $this->reader()->createToken('auth_token')->plainTextToken;

        $this->withToken($token)->getJson(route('api.articles.index'))
            ->assertOk()
            ->assertJsonPath('articles.total', 0)
            ->assertJsonMissing(['title' => $draft->title]);

        $this->withToken($token)->getJson(route('api.articles.show', $draft))
            ->assertNotFound();
    }

    public function test_api_index_and_show_return_drafts_to_moderator_with_token(): void
    {
        $draft = Article::factory()->draft()->create(['title' => 'API черновик модератора']);
        $token = $this->moderator()->createToken('auth_token')->plainTextToken;

        $this->withToken($token)->getJson(route('api.articles.index'))
            ->assertOk()
            ->assertJsonPath('articles.total', 1)
            ->assertJsonFragment(['title' => $draft->title]);

        $this->withToken($token)->getJson(route('api.articles.show', $draft))
            ->assertOk()
            ->assertJsonPath('article.title', $draft->title);
    }

    public function test_publishing_a_draft_makes_it_visible_to_readers(): void
    {
        $draft = Article::factory()->draft()->create(['title' => 'Статья станет публичной']);

        $this->actingAs($this->moderator())
            ->put(route('articles.update', $draft), [
                'title' => $draft->title,
                'content' => $draft->content,
                'is_published' => '1',
            ])
            ->assertRedirect(route('articles.index'));

        $this->assertDatabaseHas('articles', ['id' => $draft->id, 'is_published' => true]);

        $this->actingAs($this->reader())
            ->get(route('articles.index'))
            ->assertOk()
            ->assertSee($draft->title);

        $this->actingAs($this->reader())
            ->get(route('articles.show', $draft->fresh()))
            ->assertOk();
    }

    public function test_creating_draft_does_not_broadcast_or_notify_users(): void
    {
        Queue::fake([VeryLongJob::class]);
        Event::fake([NewArticleEvent::class]);
        Notification::fake();

        $this->actingAs($this->moderator())
            ->post(route('articles.store'), [
                'title' => 'Тихий черновик',
                'content' => 'Не должен рассылаться пользователям',
            ])
            ->assertRedirect(route('articles.index'));

        $this->assertDatabaseHas('articles', ['title' => 'Тихий черновик', 'is_published' => false]);
        Queue::assertPushed(VeryLongJob::class);
        Event::assertNotDispatched(NewArticleEvent::class);
        Notification::assertNothingSent();
    }

    private function asGuest(): static
    {
        auth()->forgetGuards();
        $this->flushSession();

        return $this;
    }

    private function reader(): User
    {
        $role = Role::firstOrCreate(['name' => Role::READER]);

        return User::factory()->for($role, 'role')->create();
    }

    private function moderator(): User
    {
        $role = Role::firstOrCreate(['name' => Role::MODERATOR]);

        return User::factory()->for($role, 'role')->create();
    }
}
