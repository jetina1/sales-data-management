<?php

namespace App\Providers;

use App\Models\DataEntryQueueItem;
use App\Services\AgentShortCodeService;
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
            $shortCodeQuotaWarning = null;

            if ($user?->can('distribute', DataEntryQueueItem::class)) {
                $unassignedQueueCount = app(DataEntryQueueService::class)->unassignedCount();
            }

            if ($user && ! $user->isFieldCollector()) {
                $shortCodeService = app(AgentShortCodeService::class);
                if ($shortCodeService->isLowQuota() && ! request()->routeIs('entry-queue.*')) {
                    $shortCodeQuotaWarning = $shortCodeService->lowQuotaWarningMessage();
                }
            }

            $view->with([
                'unassignedQueueCount' => $unassignedQueueCount,
                'shortCodeQuotaWarning' => $shortCodeQuotaWarning,
            ]);
        });
    }
}
