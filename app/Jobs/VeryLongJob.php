<?php

namespace App\Jobs;

use App\Mail\ArticleCreated;
use App\Models\Article;
use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class VeryLongJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public Article $article) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $moderators = User::whereRelation('role', 'name', Role::MODERATOR)->get();

        if ($moderators->isNotEmpty()) {
            Mail::to($moderators)->send(new ArticleCreated($this->article));
        }
    }
}
