<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ResetDatabaseKeepAdmins extends Command
{
    protected $signature = 'db:reset-keep-admins
                            {--super-admin= : Keep only this admin username (e.g. EYERUSALEMTA)}
                            {--force : Skip confirmation}';

    protected $description = 'Remove all application data while preserving admin account(s) and lookup tables';

    /** @var list<string> */
    private array $tablesToClear = [
        'registration_operators',
        'sales_registration_documents',
        'data_entry_queue',
        'application_comments',
        'application_statuses',
        'merchant_documents',
        'merchant_operators',
        'merchant_bank_accounts',
        'merchant_addresses',
        'merchants',
        'field_record_attachments',
        'field_records',
        'documents',
        'tasks',
        'audit_logs',
        'notifications',
        'import_batches',
        'personal_access_tokens',
        'sessions',
        'password_reset_tokens',
        'sales_registrations',
        'jobs',
        'job_batches',
        'failed_jobs',
        'cache',
        'cache_locks',
    ];

    public function handle(): int
    {
        $superAdmin = User::normalizeUsername($this->option('super-admin'));

        if (! $this->option('force') && ! $this->confirm(
            $superAdmin
                ? "This will delete all data and keep only admin \"{$superAdmin}\". Continue?"
                : 'This will delete all data except admin accounts and reference lookups. Continue?',
            true
        )) {
            $this->info('Cancelled.');

            return self::SUCCESS;
        }

        if ($superAdmin) {
            $admin = User::withTrashed()->where('username', $superAdmin)->first();

            if (! $admin) {
                $this->error("Super admin user \"{$superAdmin}\" not found. Run ProductionSeeder first or create the account.");

                return self::FAILURE;
            }

            if ($admin->trashed()) {
                $admin->restore();
            }

            if ($admin->role !== UserRole::Admin) {
                $admin->update(['role' => UserRole::Admin]);
            }
        } elseif (User::where('role', UserRole::Admin)->count() === 0) {
            $this->error('No admin accounts found. Aborting to avoid locking you out.');

            return self::FAILURE;
        }

        DB::transaction(function () use ($superAdmin) {
            Schema::disableForeignKeyConstraints();

            foreach ($this->tablesToClear as $table) {
                if (Schema::hasTable($table)) {
                    DB::table($table)->delete();
                }
            }

            if ($superAdmin) {
                User::withTrashed()->where('username', '!=', $superAdmin)->forceDelete();
            } else {
                User::where('role', '!=', UserRole::Admin->value)->forceDelete();
            }

            Schema::enableForeignKeyConstraints();
        });

        $keptCount = $superAdmin
            ? 1
            : User::where('role', UserRole::Admin)->count();

        $this->info("Database reset complete. {$keptCount} admin account(s) preserved.");

        return self::SUCCESS;
    }
}
