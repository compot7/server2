<?php

namespace App\Jobs;

use App\Mail\ArticleMail;
use App\Models\Article;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class VeryLongJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $article;

    public function __construct(Article $article)
    {
        $this->article = $article;
    }

    public function handle()
    {
        $moderators = User::whereHas('role', function ($query) {
            $query->where('name', 'moderator');
        })->pluck('email')->toArray();

        $recipients = !empty($moderators) ? $moderators : [config('mail.from.address')];

        Mail::to($recipients)->send(new ArticleMail($this->article));
    }
}
