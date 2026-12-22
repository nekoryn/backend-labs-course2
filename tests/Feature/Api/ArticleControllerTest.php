<?php

namespace Tests\Feature\Api;

use App\Events\NewArticleEvent;
use App\Jobs\VeryLongJob;
use App\Models\Article;
use App\Models\Role;
use App\Models\User;
use App\Notifications\NewArticleNotification;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class ArticleControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_index_returns_paginated_articles_without_authentication(): void
    {
        Article::factory()->count(2)->create(['title' => 'Публичная статья']);

        $this->getJson(route('api.articles.index'))
            ->assertOk()
            ->assertJsonPath('articles.total', 2)
            ->assertJsonPath('articles.data.0.title', 'Публичная статья');
    }

    public function test_show_returns_article_json(): void
    {
        $article = Article::factory()->create([
            'title' => 'Заголовок API статьи',
            'content' => 'Текст API статьи',
        ]);

        $this->getJson(route('api.articles.show', $article))
            ->assertOk()
            ->assertJsonPath('article.id', $article->id)
            ->assertJsonPath('article.title', 'Заголовок API статьи')
            ->assertJsonPath('article.content', 'Текст API статьи');
    }

    public function test_protected_article_routes_return_401_without_token(): void
    {
        $article = Article::factory()->create();

        $this->postJson(route('api.articles.store'), [])->assertUnauthorized();
        $this->getJson(route('api.articles.create'))->assertUnauthorized();
        $this->getJson(route('api.articles.edit', $article))->assertUnauthorized();
        $this->putJson(route('api.articles.update', $article), [])->assertUnauthorized();
        $this->deleteJson(route('api.articles.destroy', $article))->assertUnauthorized();
    }

    public function test_create_and_store_return_403_for_reader(): void
    {
        $reader = User::factory()->for(Role::factory(), 'role')->create();
        $token = $reader->createToken('auth_token')->plainTextToken;

        $this->withToken($token)->getJson(route('api.articles.create'))->assertForbidden();
        $this->withToken($token)->postJson(route('api.articles.store'), [
            'title' => 'Статья читателя',
            'content' => 'Недопустимый контент',
        ])->assertForbidden()->assertJson(['message' => 'Создавать статьи может только модератор.']);

        $this->assertDatabaseMissing('articles', ['title' => 'Статья читателя']);
    }

    public function test_moderator_can_store_article_with_side_effects(): void
    {
        $moderator = User::factory()->for(Role::factory()->moderator(), 'role')->create();
        $reader = User::factory()->for(Role::factory(), 'role')->create();
        $token = $moderator->createToken('auth_token')->plainTextToken;

        Queue::fake([VeryLongJob::class]);
        Event::fake([NewArticleEvent::class]);
        Notification::fake();

        $response = $this->withToken($token)->postJson(route('api.articles.store'), [
            'title' => 'Новая API статья',
            'content' => 'Содержимое новой API статьи',
            'is_published' => true,
        ]);

        $response->assertOk()->assertJson(['success' => 'Статья успешно создана!']);
        $this->assertDatabaseHas('articles', ['title' => 'Новая API статья', 'is_published' => true]);

        $article = Article::where('title', 'Новая API статья')->firstOrFail();
        Queue::assertPushed(VeryLongJob::class, fn (VeryLongJob $job): bool => $job->article->is($article));
        Event::assertDispatched(NewArticleEvent::class, fn (NewArticleEvent $event): bool => $event->article->is($article));
        Notification::assertSentTo($reader, NewArticleNotification::class);
    }

    public function test_store_returns_422_without_side_effects_on_invalid_payload(): void
    {
        $moderator = User::factory()->for(Role::factory()->moderator(), 'role')->create();
        $token = $moderator->createToken('auth_token')->plainTextToken;

        Queue::fake([VeryLongJob::class]);
        Event::fake([NewArticleEvent::class]);
        Notification::fake();

        $this->withToken($token)->postJson(route('api.articles.store'), ['title' => 'Без текста'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('content');

        $this->assertDatabaseCount('articles', 0);
        Queue::assertNothingPushed();
        Event::assertNotDispatched(NewArticleEvent::class);
        Notification::assertNothingSent();
    }

    public function test_moderator_can_edit_and_update_article(): void
    {
        $moderator = User::factory()->for(Role::factory()->moderator(), 'role')->create();
        $article = Article::factory()->create(['title' => 'Старый заголовок']);
        $token = $moderator->createToken('auth_token')->plainTextToken;

        $this->withToken($token)->getJson(route('api.articles.edit', $article))
            ->assertOk()
            ->assertJsonPath('article.title', 'Старый заголовок');

        $this->withToken($token)->putJson(route('api.articles.update', $article), [
            'title' => 'Обновлённый заголовок',
            'content' => 'Обновлённый текст',
        ])
            ->assertOk()
            ->assertJson(['success' => 'Статья успешно обновлена!']);

        $this->assertDatabaseHas('articles', [
            'id' => $article->id,
            'title' => 'Обновлённый заголовок',
            'content' => 'Обновлённый текст',
        ]);
    }

    public function test_moderator_can_destroy_article(): void
    {
        $moderator = User::factory()->for(Role::factory()->moderator(), 'role')->create();
        $article = Article::factory()->create();
        $token = $moderator->createToken('auth_token')->plainTextToken;

        $this->withToken($token)->deleteJson(route('api.articles.destroy', $article))
            ->assertOk()
            ->assertJson(['success' => 'Статья успешно удалена!']);

        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
    }
}
