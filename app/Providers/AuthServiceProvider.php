<?php

namespace App\Providers;

use App\Models\DataEntryQueueItem;
use App\Models\Document;
use App\Models\FieldRecord;
use App\Models\Merchant;
use App\Models\RegistrationOperator;
use App\Models\SalesRegistration;
use App\Models\Task;
use App\Models\User;
use App\Policies\DataEntryQueuePolicy;
use App\Policies\DocumentPolicy;
use App\Policies\FieldRecordPolicy;
use App\Policies\MerchantPolicy;
use App\Policies\RegistrationOperatorPolicy;
use App\Policies\SalesRegistrationPolicy;
use App\Policies\TaskPolicy;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        User::class => UserPolicy::class,
        FieldRecord::class => FieldRecordPolicy::class,
        Merchant::class => MerchantPolicy::class,
        Task::class => TaskPolicy::class,
        Document::class => DocumentPolicy::class,
        DataEntryQueueItem::class => DataEntryQueuePolicy::class,
        SalesRegistration::class => SalesRegistrationPolicy::class,
        RegistrationOperator::class => RegistrationOperatorPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        Gate::define('manage-geography', fn (User $user) => $user->isAdmin());
        Gate::define('view-audit-logs', fn (User $user) => $user->isAdmin());
        Gate::define('bulk-import', fn (User $user) => $user->isAdmin() || $user->isSupervisor());
        Gate::define('export-reports', fn (User $user) => $user->hasRole(
            \App\Enums\UserRole::Admin,
            \App\Enums\UserRole::Supervisor,
            \App\Enums\UserRole::Distributor,
            \App\Enums\UserRole::DataEntryOfficer,
        ));
        Gate::define('access-verification', fn (User $user) => $user->hasRole(
            \App\Enums\UserRole::Admin,
            \App\Enums\UserRole::Supervisor,
            \App\Enums\UserRole::Distributor,
            \App\Enums\UserRole::DataEntryOfficer,
        ));
    }
}
