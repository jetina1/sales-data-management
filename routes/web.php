<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\DataEntryQueueController;
use App\Http\Controllers\MerchantController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\FieldRecordController;
use App\Http\Controllers\GeographyController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegistrationOperatorController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SalesRegistrationController;
use App\Http\Controllers\SalesUserController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);
    Route::get('forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('entry-queue', [DataEntryQueueController::class, 'index'])->name('entry-queue.index');
    Route::get('entry-queue/submit', [DataEntryQueueController::class, 'submitForm'])->name('entry-queue.submit');
    Route::get('entry-queue/assign', [DataEntryQueueController::class, 'create'])->name('entry-queue.assign');
    Route::get('entry-queue/distribute', [DataEntryQueueController::class, 'distribute'])->name('entry-queue.distribute');
    Route::post('entry-queue/distribute', [DataEntryQueueController::class, 'runDistribute'])->name('entry-queue.distribute.run');
    Route::post('entry-queue/{entryQueue}/assign', [DataEntryQueueController::class, 'assign'])->name('entry-queue.assign.item');
    Route::post('entry-queue/{entryQueue}/unassign', [DataEntryQueueController::class, 'unassign'])->name('entry-queue.unassign');
    Route::post('entry-queue', [DataEntryQueueController::class, 'store'])->name('entry-queue.store');
    Route::post('entry-queue/{entryQueue}/status', [DataEntryQueueController::class, 'updateStatus'])->name('entry-queue.status');
    Route::get('entry-queue/{entryQueue}/form', [DataEntryQueueController::class, 'form'])->name('entry-queue.form');
    Route::get('entry-queue/invalid', [DataEntryQueueController::class, 'invalidItems'])->name('entry-queue.invalid');
    Route::post('entry-queue/{entryQueue}/notify-sales', [DataEntryQueueController::class, 'notifySales'])->name('entry-queue.notify-sales');
    Route::get('entry-queue/{entryQueue}/download', [DataEntryQueueController::class, 'download'])->name('entry-queue.download');

    Route::get('register', [SalesRegistrationController::class, 'create'])->name('sales.register');
    Route::post('register/agent/draft', [SalesRegistrationController::class, 'saveAgentDraft'])->name('sales.register.agent.draft');
    Route::post('register/merchant/draft', [SalesRegistrationController::class, 'saveMerchantDraft'])->name('sales.register.merchant.draft');
    Route::post('register/agent', [SalesRegistrationController::class, 'storeAgent'])->name('sales.register.agent');
    Route::post('register/merchant', [SalesRegistrationController::class, 'storeMerchant'])->name('sales.register.merchant');
    Route::get('registrations/drafts', [SalesRegistrationController::class, 'drafts'])->name('sales.registrations.drafts');
    Route::delete('registrations/{registration}', [SalesRegistrationController::class, 'destroy'])->name('sales.registrations.destroy');
    Route::get('registrations', [SalesRegistrationController::class, 'index'])->name('sales.registrations.index');
    Route::get('registrations/{registration}/edit', [SalesRegistrationController::class, 'edit'])->name('sales.registrations.edit');
    Route::put('registrations/{registration}', [SalesRegistrationController::class, 'update'])->name('sales.registrations.update');
    Route::get('registrations/{registration}', [SalesRegistrationController::class, 'show'])->name('sales.registrations.show');
    Route::post('registrations/{registration}/mark-invalid', [SalesRegistrationController::class, 'markInvalid'])->name('sales.registrations.mark-invalid');
    Route::post('registrations/{registration}/operators/{operator}/activate', [SalesRegistrationController::class, 'activateOperator'])->name('sales.registrations.operators.activate');
    Route::get('registrations/{registration}/documents/{document}', [SalesRegistrationController::class, 'downloadDocument'])->name('sales.registrations.document');

    Route::get('merchants', [MerchantController::class, 'index'])->name('merchants.index');
    Route::get('merchants/create', [MerchantController::class, 'create'])->name('merchants.create');
    Route::post('merchants', [MerchantController::class, 'store'])->name('merchants.store');
    Route::get('merchants/drafts', [MerchantController::class, 'drafts'])->name('merchants.drafts');
    Route::get('merchants/{merchant}/edit', [MerchantController::class, 'edit'])->name('merchants.edit');
    Route::put('merchants/{merchant}', [MerchantController::class, 'update'])->name('merchants.update');
    Route::get('merchants/review', [MerchantController::class, 'reviewQueue'])->name('merchants.review');
    Route::get('merchants/{merchant}', [MerchantController::class, 'show'])->name('merchants.show');
    Route::post('merchants/{merchant}/verify', [MerchantController::class, 'verify'])->name('merchants.verify');
    Route::delete('merchants/{merchant}', [MerchantController::class, 'destroy'])->name('merchants.destroy');

    Route::get('operators/preview', [RegistrationOperatorController::class, 'preview'])->name('operators.preview');
    Route::get('operators', [RegistrationOperatorController::class, 'index'])->name('operators.index');
    Route::get('operators/{registration}', [RegistrationOperatorController::class, 'show'])->name('operators.show');
    Route::post('operators/{registration}', [RegistrationOperatorController::class, 'store'])->name('operators.store');

    Route::get('profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('employees/sales/create', [SalesUserController::class, 'create'])->name('employees.sales.create');
    Route::post('employees/sales', [SalesUserController::class, 'store'])->name('employees.sales.store');
    Route::get('employees/{employee}/contract', [SalesUserController::class, 'downloadContract'])->name('employees.contract');

    Route::resource('employees', EmployeeController::class)->except(['create', 'store']);

    Route::get('records/verification', [FieldRecordController::class, 'verificationQueue'])
        ->name('records.verification');
    Route::post('records/{record}/verify', [FieldRecordController::class, 'verify'])
        ->name('records.verify');
    Route::resource('records', FieldRecordController::class);

    Route::resource('tasks', TaskController::class)->except(['edit', 'update']);
    Route::patch('tasks/{task}/status', [TaskController::class, 'updateStatus'])->name('tasks.status');

    Route::resource('documents', DocumentController::class)->only(['index', 'create', 'store', 'destroy']);
    Route::get('documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');

    Route::get('imports', [ImportController::class, 'index'])->name('imports.index');
    Route::post('imports', [ImportController::class, 'store'])->name('imports.store');

    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/export/{format}', [ReportController::class, 'export'])->name('reports.export');

    Route::get('search', [SearchController::class, 'index'])->name('search');

    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');

    Route::get('audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');

    // Blade-only cascades (session auth). Do not use /api/geography/* here — that breaks SPA Bearer tokens.
    Route::prefix('geography')->name('geography.')->group(function () {
        Route::get('regions/{regionId}/zones', [GeographyController::class, 'zones'])->name('zones');
        Route::get('zones/{zoneId}/districts', [GeographyController::class, 'districts'])->name('districts');
        Route::get('districts/{districtId}/kebeles', [GeographyController::class, 'kebeles'])->name('kebeles');
    });
});
