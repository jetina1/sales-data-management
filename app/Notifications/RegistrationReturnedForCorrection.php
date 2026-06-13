<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class RegistrationReturnedForCorrection extends Notification
{
    use Queueable;

    public function __construct(
        public string $referenceCode,
        public string $organizationName,
        public int $registrationId,
        public string $reason,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'registration_returned',
            'message' => "Registration {$this->referenceCode} ({$this->organizationName}) needs correction: {$this->reason}",
            'registration_id' => $this->registrationId,
            'reference_code' => $this->referenceCode,
            'reason' => $this->reason,
            'url' => route('sales.register', ['correction' => $this->registrationId]),
        ];
    }
}
