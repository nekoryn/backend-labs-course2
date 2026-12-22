<?php

namespace Tests\Feature;

use App\Events\NewArticleEvent;
use App\Models\Article;
use App\Models\Role;
use App\Models\User;
use Illuminate\Broadcasting\BroadcastEvent;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class NewArticleBroadcastTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_event_broadcasts_on_public_test_channel_with_article_data(): void
    {
        $article = Article::factory()->create([
            'title' => 'Срочная новость',
        ]);

        $event = new NewArticleEvent($article);

        $this->assertInstanceOf(ShouldBroadcast::class, $event);
        $channel = $event->broadcastOn();
        $this->assertInstanceOf(Channel::class, $channel);
        $this->assertSame('test', $channel->name);
        $this->assertSame([
            'article' => [
                'id' => $article->id,
                'title' => 'Срочная новость',
            ],
        ], $event->broadcastWith());
    }

    public function test_creating_an_article_dispatches_broadcast_event(): void
    {
        Event::fake([NewArticleEvent::class]);

        $response = $this->actingAs($this->moderator())
            ->postJson(route('articles.store'), [
                'title' => 'Статья с пуш-уведомлением',
                'content' => 'Содержимое статьи',
                'is_published' => '1',
            ]);

        $response->assertOk()->assertJson(['success' => 'Статья успешно создана!']);
        $article = Article::where('title', 'Статья с пуш-уведомлением')->firstOrFail();

        Event::assertDispatched(NewArticleEvent::class, fn (NewArticleEvent $event): bool => $event->article->is($article));
    }

    public function test_creating_an_article_queues_broadcast_job(): void
    {
        Queue::fake();

        $this->actingAs($this->moderator())
            ->postJson(route('articles.store'), [
                'title' => 'Постановка рассылки в очередь',
                'content' => 'Содержимое статьи',
            ])
            ->assertOk()
            ->assertJson(['success' => 'Статья успешно создана!']);

        Queue::assertPushed(BroadcastEvent::class);
    }

    public function test_event_is_not_dispatched_when_article_is_not_created(): void
    {
        Event::fake([NewArticleEvent::class]);

        $this->actingAs($this->moderator())
            ->postJson(route('articles.store'), [
                'title' => 'Без содержимого',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('content');

        $reader = User::factory()->for(Role::factory(), 'role')->create();
        $this->actingAs($reader)
            ->post(route('articles.store'), [
                'title' => 'Нет прав',
                'content' => 'Содержимое',
            ])
            ->assertForbidden();

        Event::assertNotDispatched(NewArticleEvent::class);
    }

    private function moderator(): User
    {
        return User::factory()->for(Role::factory()->moderator(), 'role')->create();
    }
}
