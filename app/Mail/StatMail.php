<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class StatMail extends Mailable
{
    use Queueable, SerializesModels;

    public $articleCount;
    public $commentCount;

    public function __construct(int $articleCount, int $commentCount)
    {
        $this->articleCount = $articleCount;
        $this->commentCount = $commentCount;
    }

    public function build()
    {
        return $this->from(config('mail.from.address'), config('mail.from.name'))
            ->subject('Статистика использования сайта за день')
            ->view('mail.stat', [
                'articleCount' => $this->articleCount,
                'commentCount' => $this->commentCount,
            ]);
    }
}
