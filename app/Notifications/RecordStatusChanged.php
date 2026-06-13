<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class RecordStatusChanged extends Notification
{
    use Queueable;

    public function __construct(
        public string $status,
        public string $recordName,
        public int $recordId,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'record_status',
            'message' => "Record \"{$this->recordName}\" has been {$this->status}.",
            'record_id' => $this->recordId,
            'status' => $this->status,
            'url' => route('records.show', $this->recordId),
        ];
    }
}
