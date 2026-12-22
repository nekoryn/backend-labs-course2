<?php

namespace Tests\Feature;

use App\Events\NewArticleEvent;
use App\Models\Article;
use App\Models\Role;
use App\Models\User;
use App\Notifications\NewArticleNotification;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class ArticleNotificationTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_creating_an_article_stores_database_notifications_for_other_users(): void
    {
        Queue::fake();
        Event::fake([NewArticleEvent::class]);

        $moderator = $this->moderator();
        $readerRole = Role::factory()->create();
        $reader = User::factory()->for($readerRole, 'role')->create();
        $otherUser = User::factory()->for($readerRole, 'role')->create();

        $this->actingAs($moderator)
            ->postJson(route('articles.store'), [
                'title' => 'Новая статья с уведомлением',
                'content' => 'Содержимое статьи',
                'is_published' => '1',
            ])
            ->assertOk()
            ->assertJson(['success' => 'Статья успешно создана!']);

        $article = Article::where('title', 'Новая статья с уведомлением')->firstOrFail();

        $this->assertSame(0, $moderator->unreadNotifications()->count());
        $this->assertSame(1, $reader->unreadNotifications()->count());
        $this->assertSame(1, $otherUser->unreadNotifications()->count());

        $notification = $reader->unreadNotifications()->firstOrFail();
        $this->assertSame(NewArticleNotification::class, $notification->type);
        $this->assertSame($article->id, $notification->data['article_id']);
        $this->assertSame('Новая статья с уведомлением', $notification->data['title']);
        $this->assertSame(route('articles.show', $article), $notification->data['url']);
    }

    public function test_notification_is_not_sent_when_article_creation_fails(): void
    {
        Notification::fake();
        Queue::fake();
        Event::fake([NewArticleEvent::class]);

        $reader = User::factory()->for(Role::factory(), 'role')->create();

        $this->actingAs($this->moderator())
            ->postJson(route('articles.store'), ['title' => 'Без содержимого'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('content');

        $this->actingAs($reader)
            ->post(route('articles.store'), [
                'title' => 'Недоступная статья',
                'content' => 'Нет прав',
            ])
            ->assertForbidden();

        Notification::assertNothingSent();
    }

    public function test_notification_link_returns_article_json_and_marks_notification_as_read(): void
    {
        $readerRole = Role::factory()->create();
        $reader = User::factory()->for($readerRole, 'role')->create();
        $otherReader = User::factory()->for($readerRole, 'role')->create();

        $article = Article::factory()->create(['title' => 'Статья из уведомления', 'is_published' => true]);
        $secondArticle = Article::factory()->create(['title' => 'Второе уведомление', 'is_published' => true]);

        $reader->notify(new NewArticleNotification($article));
        $reader->notify(new NewArticleNotification($secondArticle));

        $this->actingAs($reader)->getJson(route('articles.show', $article))
            ->assertOk()
            ->assertJsonPath('article.title', 'Статья из уведомления');

        $notification = $reader->unreadNotifications()
            ->where('data->article_id', $article->id)
            ->firstOrFail();

        $response = $this->actingAs($reader)->get(route('notifications.show', $notification->id));
        $response->assertRedirect(route('articles.show', $article));
        $this->assertNotNull($notification->fresh()->read_at);
        $this->assertSame(1, $reader->fresh()->unreadNotifications()->count());

        $this->actingAs($otherReader)
            ->get(route('notifications.show', $notification->id))
            ->assertNotFound();
    }

    public function test_guest_cannot_open_notification_link(): void
    {
        $this->get(route('notifications.show', 'missing-id'))
            ->assertRedirect(route('login'));
    }

    private function moderator(): User
    {
        return User::factory()->for(Role::factory()->moderator(), 'role')->create();
    }
}
