<?php

namespace App\Console\Commands;

use App\Mail\StatMail;
use App\Models\Comment;
use App\Models\Path;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendStatCommand extends Command
{
    protected $signature = 'stat:send';

    protected $description = 'Отправка модераторам статистики просмотров статей и новых комментариев за день';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $articleCount = Path::whereDate('created_at', Carbon::today())->count();
        $commentCount = Comment::whereDate('created_at', Carbon::today())->count();

        $moderators = User::whereHas('role', function ($query) {
            $query->where('name', 'moderator');
        })->pluck('email')->toArray();

        $recipients = !empty($moderators) ? $moderators : [config('mail.from.address')];

        Mail::to($recipients)->send(new StatMail($articleCount, $commentCount));

        $this->info("Статистика отправлена. Просмотров статей: {$articleCount}, новых комментариев: {$commentCount}.");

        return 0;
    }
}
