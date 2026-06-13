<?php

namespace App\Providers;

use App\Models\DataEntryQueueItem;
use App\Services\DataEntryQueueService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        View::composer('layouts.app', function ($view) {
            $user = Auth::user();
            $unassignedQueueCount = 0;

            if ($user?->can('distribute', DataEntryQueueItem::class)) {
                $unassignedQueueCount = app(DataEntryQueueService::class)->unassignedCount();
            }

            $view->with('unassignedQueueCount', $unassignedQueueCount);
        });
    }
}
