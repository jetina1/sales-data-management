<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data_entry_queue', function (Blueprint $table) {
            $table->text('invalid_reason')->nullable()->after('notes');
            $table->timestamp('invalidated_at')->nullable()->after('invalid_reason');
            $table->foreignId('invalidated_by')->nullable()->after('invalidated_at')->constrained('users')->nullOnDelete();
            $table->timestamp('sales_notified_at')->nullable()->after('invalidated_by');
        });

        Schema::table('sales_registrations', function (Blueprint $table) {
            $table->text('return_reason')->nullable()->after('status');
            $table->timestamp('returned_at')->nullable()->after('return_reason');
        });
    }

    public function down(): void
    {
        Schema::table('data_entry_queue', function (Blueprint $table) {
            $table->dropConstrainedForeignId('invalidated_by');
            $table->dropColumn(['invalid_reason', 'invalidated_at', 'sales_notified_at']);
        });

        Schema::table('sales_registrations', function (Blueprint $table) {
            $table->dropColumn(['return_reason', 'returned_at']);
        });
    }
};
