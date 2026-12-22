<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Comment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class CommentModerationTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_moderator_sees_only_pending_comments_with_article_and_author(): void
    {
        $article = Article::factory()->create(['title' => 'Статья на проверке']);
        $author = User::factory()->create(['name' => 'Автор нового комментария']);

        Comment::factory()->pending()->for($article)->for($author, 'author')->create([
            'content' => 'Ожидающий комментарий',
        ]);
        Comment::factory()->approved()->for($article)->create([
            'content' => 'Уже опубликованный комментарий',
        ]);

        $response = $this->actingAs($this->moderator())
            ->get(route('comments.moderation.index'));

        $response->assertOk()
            ->assertSee('Ожидающий комментарий')
            ->assertSee('Статья на проверке')
            ->assertSee('Автор нового комментария')
            ->assertSee('Принять')
            ->assertSee('Отклонить')
            ->assertDontSee('Уже опубликованный комментарий');
    }

    public function test_guest_is_redirected_from_moderation_routes(): void
    {
        $comment = Comment::factory()->pending()->create();

        $this->get(route('comments.moderation.index'))->assertRedirect(route('login'));
        $this->patch(route('comments.moderation.approve', $comment))->assertRedirect(route('login'));
        $this->delete(route('comments.moderation.reject', $comment))->assertRedirect(route('login'));

        $this->assertDatabaseHas('comments', [
            'id' => $comment->id,
            'is_approved' => false,
        ]);
    }

    public function test_reader_cannot_access_or_modify_moderation_queue(): void
    {
        $reader = $this->reader();
        $comment = Comment::factory()->pending()->create();

        $this->actingAs($reader)->get(route('comments.moderation.index'))->assertForbidden();
        $this->actingAs($reader)->patch(route('comments.moderation.approve', $comment))->assertForbidden();
        $this->actingAs($reader)->delete(route('comments.moderation.reject', $comment))->assertForbidden();

        $this->assertDatabaseHas('comments', [
            'id' => $comment->id,
            'is_approved' => false,
        ]);
    }

    public function test_moderator_can_approve_a_comment_and_make_it_public(): void
    {
        $comment = Comment::factory()->pending()->create([
            'content' => 'Комментарий после одобрения',
        ]);

        $response = $this->actingAs($this->moderator())
            ->patch(route('comments.moderation.approve', $comment));

        $response->assertRedirect(route('comments.moderation.index'))
            ->assertSessionHas('success', 'Комментарий одобрен и опубликован.');
        $this->assertDatabaseHas('comments', [
            'id' => $comment->id,
            'is_approved' => true,
        ]);

        $this->get(route('articles.comments.index', $comment->article))
            ->assertOk()
            ->assertSee('Комментарий после одобрения');
        $this->get(route('articles.comments.show', [$comment->article, $comment]))
            ->assertOk()
            ->assertSee('Комментарий после одобрения');
    }

    public function test_moderator_can_reject_a_pending_comment(): void
    {
        $comment = Comment::factory()->pending()->create();

        $response = $this->actingAs($this->moderator())
            ->delete(route('comments.moderation.reject', $comment));

        $response->assertRedirect(route('comments.moderation.index'))
            ->assertSessionHas('success', 'Комментарий отклонён и удалён.');
        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }

    public function test_new_comment_is_pending_and_hidden_from_public_pages(): void
    {
        $reader = $this->reader();
        $article = Article::factory()->create();

        $response = $this->actingAs($reader)
            ->post(route('articles.comments.store', $article), [
                'content' => 'Ещё не проверенный комментарий',
            ]);

        $response->assertRedirect(route('articles.comments.index', $article))
            ->assertSessionHas('success', 'Комментарий отправлен и ожидает модерации.');
        $comment = Comment::where('content', 'Ещё не проверенный комментарий')->firstOrFail();

        $this->get(route('articles.comments.index', $article))
            ->assertOk()
            ->assertDontSee('Ещё не проверенный комментарий');
        $this->get(route('articles.comments.show', [$article, $comment]))
            ->assertNotFound();

        $this->actingAs($this->moderator())
            ->get(route('comments.moderation.index'))
            ->assertOk()
            ->assertSee('Ещё не проверенный комментарий');
    }

    public function test_moderation_url_is_not_included_in_public_article_index(): void
    {
        $moderationUrl = route('comments.moderation.index');

        $this->getJson(route('articles.index'))
            ->assertOk()
            ->assertJsonMissing(['url' => $moderationUrl]);

        $this->actingAs($this->reader())
            ->getJson(route('articles.index'))
            ->assertOk()
            ->assertJsonMissing(['url' => $moderationUrl]);

        $this->actingAs($this->moderator())
            ->get($moderationUrl)
            ->assertOk();
    }

    private function reader(): User
    {
        return User::factory()->for(Role::factory(), 'role')->create();
    }

    private function moderator(): User
    {
        return User::factory()->for(Role::factory()->moderator(), 'role')->create();
    }
}
