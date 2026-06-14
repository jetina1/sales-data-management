<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ShortCodeQuotaLow extends Notification
{
    use Queueable;

    /** @param  array{min:int,max:int,total:int,used:int,available:int,low_quota:bool,threshold:int,range_label:string}  $quota */
    public function __construct(
        public int $available,
        public array $quota,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'short_code_quota_low',
            'message' => "Only {$this->available} CBE agent short codes remain ({$this->quota['range_label']}). Request a new short code quota from CBE.",
            'available' => $this->available,
            'quota' => $this->quota,
            'url' => route('entry-queue.distribute'),
        ];
    }
}
