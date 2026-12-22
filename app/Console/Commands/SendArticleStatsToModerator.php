<?php

namespace App\Console\Commands;

use App\Mail\ModeratorStats;
use App\Models\ArticleView;
use App\Models\Comment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

#[Signature('articles:send-stats')]
#[Description('Отправить модератору количество просмотров статей и комментариев за сегодня')]
class SendArticleStatsToModerator extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $viewsByUrl = ArticleView::query()
            ->select('url', DB::raw('COUNT(*) as views_count'))
            ->groupBy('url')
            ->orderByDesc('views_count')
            ->get();

        $todayCommentsCount = Comment::query()
            ->whereDate('created_at', now()->toDateString())
            ->count();

        $moderatorEmails = User::query()
            ->whereHas('role', fn (Builder $query) => $query->where('name', Role::MODERATOR))
            ->pluck('email');

        if ($moderatorEmails->isEmpty()) {
            $moderatorEmails->push((string) config('mail.from.address'));
        }

        Mail::to($moderatorEmails)->send(new ModeratorStats($viewsByUrl, $todayCommentsCount));

        $this->info('Статистика отправлена модератору: '.$moderatorEmails->implode(', '));

        return self::SUCCESS;
    }
}
