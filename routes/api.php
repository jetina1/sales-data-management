<?php

use App\Http\Controllers\Api\AuditLogController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DataEntryQueueController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\DocumentController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\FieldRecordController;
use App\Http\Controllers\Api\GeographyController;
use App\Http\Controllers\Api\ImportController;
use App\Http\Controllers\Api\MerchantController;
use App\Http\Controllers\Api\MerchantLookupController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\SearchController;
use App\Http\Controllers\Api\TaskController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum', 'active'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);

    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/search', [SearchController::class, 'index']);

    Route::apiResource('employees', EmployeeController::class)->except(['store'])->names('api.employees');

    Route::get('/records/verification', [FieldRecordController::class, 'verificationQueue']);
    Route::post('/records/{record}/claim-review', [FieldRecordController::class, 'claimReview']);
    Route::post('/records/{record}/release-review', [FieldRecordController::class, 'releaseReview']);
    Route::post('/records/{record}/verify', [FieldRecordController::class, 'verify']);
    Route::apiResource('records', FieldRecordController::class)->names('api.records');

    Route::get('/tasks/assignees', [TaskController::class, 'assignees']);
    Route::patch('/tasks/{task}/status', [TaskController::class, 'updateStatus']);
    Route::apiResource('tasks', TaskController::class)->except(['update'])->names('api.tasks');

    Route::get('/entry-queue', [DataEntryQueueController::class, 'index']);
    Route::get('/entry-queue/board', [DataEntryQueueController::class, 'board']);
    Route::get('/entry-queue/stats', [DataEntryQueueController::class, 'stats']);
    Route::get('/entry-queue/tracking', [DataEntryQueueController::class, 'tracking']);
    Route::get('/entry-queue/pending', [DataEntryQueueController::class, 'pending']);
    Route::get('/entry-queue/assignees', [DataEntryQueueController::class, 'assignees']);
    Route::post('/entry-queue/distribute', [DataEntryQueueController::class, 'distribute']);
    Route::post('/entry-queue', [DataEntryQueueController::class, 'store']);
    Route::post('/entry-queue/{entryQueue}/assign', [DataEntryQueueController::class, 'assign']);
    Route::post('/entry-queue/{entryQueue}/status', [DataEntryQueueController::class, 'updateStatus']);
    Route::post('/entry-queue/{entryQueue}/notify-sales', [DataEntryQueueController::class, 'notifySales']);
    Route::get('/entry-queue/{entryQueue}/form', [DataEntryQueueController::class, 'form']);
    Route::get('/entry-queue/{entryQueue}/download', [DataEntryQueueController::class, 'download']);
    Route::delete('/entry-queue/{entryQueue}', [DataEntryQueueController::class, 'destroy']);

    Route::get('/documents', [DocumentController::class, 'index']);
    Route::post('/documents', [DocumentController::class, 'store']);
    Route::get('/documents/{document}/download', [DocumentController::class, 'download']);
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy']);

    Route::get('/imports', [ImportController::class, 'index']);
    Route::post('/imports', [ImportController::class, 'store']);

    Route::get('/reports/export/{format}', [ReportController::class, 'export']);
    Route::get('/reports/preview', [ReportController::class, 'preview']);

    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount']);
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead']);

    Route::get('/audit-logs', [AuditLogController::class, 'index']);

    Route::get('/geography/regions', [GeographyController::class, 'regions']);
    Route::get('/geography/regions/{region}/zones', [GeographyController::class, 'zones']);
    Route::get('/geography/zones/{zone}/districts', [GeographyController::class, 'districts']);
    Route::get('/geography/districts/{district}/kebeles', [GeographyController::class, 'kebeles']);

    Route::get('/merchants/options', [MerchantController::class, 'options']);
    Route::get('/merchants/drafts', [MerchantController::class, 'drafts']);
    Route::get('/merchants/review-queue', [MerchantController::class, 'reviewQueue']);
    Route::post('/merchants/{merchant}/claim-review', [MerchantController::class, 'claimReview']);
    Route::post('/merchants/{merchant}/release-review', [MerchantController::class, 'releaseReview']);
    Route::post('/merchants/{merchant}/submit', [MerchantController::class, 'submit']);
    Route::post('/merchants/{merchant}/verify', [MerchantController::class, 'verify']);
    Route::apiResource('merchants', MerchantController::class)->names('api.merchants');

    Route::get('/lookup/branches', [MerchantLookupController::class, 'branches']);
    Route::get('/lookup/sectors', [MerchantLookupController::class, 'sectors']);
});
