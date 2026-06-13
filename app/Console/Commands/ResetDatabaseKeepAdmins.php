<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ResetDatabaseKeepAdmins extends Command
{
    protected $signature = 'db:reset-keep-admins';

    protected $description = 'Remove all application data while preserving admin accounts and lookup tables';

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
        if (! $this->confirm('This will delete all data except admin accounts and reference lookups. Continue?', true)) {
            $this->info('Cancelled.');

            return self::SUCCESS;
        }

        $adminCount = User::where('role', UserRole::Admin)->count();

        if ($adminCount === 0) {
            $this->error('No admin accounts found. Aborting to avoid locking you out.');

            return self::FAILURE;
        }

        DB::transaction(function () {
            Schema::disableForeignKeyConstraints();

            foreach ($this->tablesToClear as $table) {
                if (Schema::hasTable($table)) {
                    DB::table($table)->delete();
                }
            }

            User::where('role', '!=', UserRole::Admin->value)->forceDelete();

            Schema::enableForeignKeyConstraints();
        });

        $this->info("Database reset complete. {$adminCount} admin account(s) preserved.");

        return self::SUCCESS;
    }
}
