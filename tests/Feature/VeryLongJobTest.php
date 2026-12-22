<?php

namespace Tests\Feature;

use App\Jobs\VeryLongJob;
use App\Mail\ArticleCreated;
use App\Models\Article;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class VeryLongJobTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_job_sends_the_article_notification_to_all_moderators(): void
    {
        Mail::fake();

        $moderatorRole = Role::factory()->moderator()->create();
        $moderators = User::factory()->count(2)->for($moderatorRole, 'role')->create();
        $reader = User::factory()->for(Role::factory(), 'role')->create();
        $article = Article::factory()->create();

        (new VeryLongJob($article))->handle();

        Mail::assertSentOnce(ArticleCreated::class);
        Mail::assertSent(ArticleCreated::class, function (ArticleCreated $mail) use ($article, $moderators, $reader): bool {
            return $mail->article->is($article)
                && $mail->hasTo($moderators[0]->email)
                && $mail->hasTo($moderators[1]->email)
                && ! $mail->hasTo($reader->email);
        });
    }

    public function test_job_does_not_send_mail_when_there_are_no_moderators(): void
    {
        Mail::fake();

        User::factory()->for(Role::factory(), 'role')->create();
        $article = Article::factory()->create();

        (new VeryLongJob($article))->handle();

        Mail::assertNothingSent();
    }

    public function test_database_queue_stores_and_processes_the_new_article_job(): void
    {
        Mail::fake();
        config()->set('queue.default', 'database');

        $moderatorRole = Role::factory()->moderator()->create();
        $moderator = User::factory()->for($moderatorRole, 'role')->create();

        $this->actingAs($moderator)
            ->postJson(route('articles.store'), [
                'title' => 'Статья для очереди',
                'content' => 'Письмо должно отправиться через worker',
            ])
            ->assertOk()
            ->assertJson(['success' => 'Статья успешно создана!']);

        $queuedJobs = DB::table('jobs')->get()
            ->map(fn ($job): array => json_decode($job->payload, true, flags: JSON_THROW_ON_ERROR));
        $this->assertTrue($queuedJobs->contains('displayName', VeryLongJob::class));
        Mail::assertNothingSent();

        $exitCode = Artisan::call('queue:work', [
            'connection' => 'database',
            '--stop-when-empty' => true,
            '--sleep' => 0,
        ]);

        $this->assertSame(0, $exitCode, Artisan::output());
        $this->assertDatabaseCount('jobs', 0);
        Mail::assertSentOnce(ArticleCreated::class);
        Mail::assertSent(ArticleCreated::class, $moderator->email);
    }
}
