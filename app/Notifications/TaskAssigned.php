<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TaskAssigned extends Notification
{
    use Queueable;

    public function __construct(
        public string $taskTitle,
        public int $taskId,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'task_assigned',
            'message' => "New task assigned: {$this->taskTitle}",
            'task_id' => $this->taskId,
            'url' => route('tasks.show', $this->taskId),
        ];
    }
}
