<?php

namespace Tests\Feature;

use App\Mail\ModeratorStats;
use App\Models\ArticleView;
use App\Models\Comment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SendArticleStatsToModeratorTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_command_sends_views_and_today_comments_stats_to_moderator(): void
    {
        $this->freezeTime();
        Mail::fake();

        $moderator = User::factory()
            ->for(Role::factory()->moderator(), 'role')
            ->create(['email' => 'moderator@example.com']);

        ArticleView::factory()->count(3)->create(['url' => 'http://localhost/articles/1']);
        ArticleView::factory()->create(['url' => 'http://localhost/articles/2']);

        Comment::factory()->count(2)->create(['created_at' => now()]);
        Comment::factory()->create(['created_at' => now()->subDay()]);

        $this->artisan('articles:send-stats')->assertSuccessful();

        Mail::assertSent(ModeratorStats::class, function (ModeratorStats $mail) use ($moderator): bool {
            $counts = $mail->viewsByUrl->pluck('views_count', 'url')->all();

            return $mail->hasTo($moderator->email)
                && $mail->todayCommentsCount === 2
                && $counts === [
                    'http://localhost/articles/1' => 3,
                    'http://localhost/articles/2' => 1,
                ];
        });
    }

    public function test_mailable_renders_views_and_comments_counts(): void
    {
        $view = new ArticleView(['url' => 'http://localhost/articles/5']);
        $view->setAttribute('views_count', 4);

        $views = collect([$view]);

        $mailable = new ModeratorStats($views, 7);

        $mailable->assertHasSubject('Статистика просмотров статей и комментариев за сегодня')
            ->assertSeeInHtml('http://localhost/articles/5')
            ->assertSeeInHtml('4')
            ->assertSeeInHtml('7');
    }
}
