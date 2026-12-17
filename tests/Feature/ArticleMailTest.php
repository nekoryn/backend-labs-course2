<?php

namespace Tests\Feature;

use App\Mail\ArticleCreated;
use App\Models\Article;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ArticleMailTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_creating_an_article_sends_a_notification_to_all_moderators(): void
    {
        Mail::fake();

        $moderatorRole = Role::factory()->moderator()->create();
        $moderators = User::factory()->count(2)->for($moderatorRole, 'role')->create();
        $reader = User::factory()->for(Role::factory(), 'role')->create();

        $response = $this->actingAs($moderators->first())
            ->post(route('articles.store'), [
                'title' => 'Новая тестовая статья',
                'content' => 'Содержимое новой статьи',
                'is_published' => '1',
            ]);

        $response->assertRedirect(route('articles.index'));
        $article = Article::where('title', 'Новая тестовая статья')->firstOrFail();

        Mail::assertSentOnce(ArticleCreated::class);
        Mail::assertSent(ArticleCreated::class, function (ArticleCreated $mail) use ($article, $moderators, $reader): bool {
            return $mail->article->is($article)
                && $mail->hasTo($moderators[0]->email)
                && $mail->hasTo($moderators[1]->email)
                && ! $mail->hasTo($reader->email);
        });
    }

    public function test_notification_is_not_sent_when_article_validation_fails(): void
    {
        Mail::fake();

        $response = $this->actingAs($this->moderator())
            ->from(route('articles.create'))
            ->post(route('articles.store'), [
                'title' => 'Статья без содержимого',
            ]);

        $response->assertSessionHasErrors('content');
        $this->assertDatabaseCount('articles', 0);
        Mail::assertNothingSent();
    }

    public function test_reader_cannot_create_an_article_or_send_a_notification(): void
    {
        Mail::fake();

        $reader = User::factory()->for(Role::factory(), 'role')->create();

        $this->actingAs($reader)
            ->post(route('articles.store'), [
                'title' => 'Недоступная статья',
                'content' => 'Читатель не должен её создать',
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('articles', 0);
        Mail::assertNothingSent();
    }

    public function test_mailable_contains_article_data_and_a_link_to_it(): void
    {
        $article = Article::factory()->create([
            'title' => 'Заголовок для письма',
            'content' => 'Текст статьи в письме',
        ]);

        $mailable = new ArticleCreated($article);

        $mailable->assertHasSubject('Новая статья: Заголовок для письма')
            ->assertSeeInHtml('Заголовок для письма')
            ->assertSeeInHtml('Текст статьи в письме')
            ->assertSeeInHtml(route('articles.show', $article));
    }

    private function moderator(): User
    {
        return User::factory()->for(Role::factory()->moderator(), 'role')->create();
    }
}
