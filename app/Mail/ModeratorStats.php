<?php

namespace App\Mail;

use App\Models\ArticleView;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class ModeratorStats extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  Collection<int, ArticleView>  $viewsByUrl
     */
    public function __construct(
        public Collection $viewsByUrl,
        public int $todayCommentsCount,
    ) {}

    /**
     * Build the message.
     */
    public function build(): static
    {
        return $this->subject('Статистика просмотров статей и комментариев за сегодня')
            ->view('emails.moderator.stats');
    }
}
