<?php

namespace App\Mail;

use App\Models\Article;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ArticleCreated extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(public Article $article) {}

    /**
     * Build the message.
     */
    public function build(): static
    {
        return $this->subject('Новая статья: '.$this->article->title)
            ->view('emails.articles.created');
    }
}
