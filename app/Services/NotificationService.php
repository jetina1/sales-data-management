<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\RecordStatusChanged;
use App\Notifications\RegistrationReturnedForCorrection;
use App\Notifications\ShortCodeQuotaLow;
use App\Notifications\TaskAssigned;
use Illuminate\Notifications\Notification;

class NotificationService
{
    public function notifyUser(User $user, Notification $notification): void
    {
        $user->notify($notification);
    }

    public function notifyTaskAssigned(User $assignee, string $taskTitle, int $taskId): void
    {
        $assignee->notify(new TaskAssigned($taskTitle, $taskId));
    }

    public function notifyRecordStatus(User $collector, string $status, string $recordName, int $recordId): void
    {
        $collector->notify(new RecordStatusChanged($status, $recordName, $recordId));
    }

    public function notifyRegistrationReturned(
        User $salesRep,
        string $referenceCode,
        string $organizationName,
        int $registrationId,
        string $reason,
    ): void {
        $salesRep->notify(new RegistrationReturnedForCorrection(
            $referenceCode,
            $organizationName,
            $registrationId,
            $reason,
        ));
    }

    /** @param  array{min:int,max:int,total:int,used:int,available:int,low_quota:bool,threshold:int,range_label:string}  $quota */
    public function notifyShortCodeQuotaLow(User $admin, int $available, array $quota): void
    {
        $admin->notify(new ShortCodeQuotaLow($available, $quota));
    }
}
