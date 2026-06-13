<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data_entry_queue', function (Blueprint $table) {
            $table->foreignId('collector_id')
                ->nullable()
                ->after('created_by')
                ->constrained('users')
                ->nullOnDelete();

            $table->index(['collector_id', 'assigned_to', 'status']);
        });

        DB::table('data_entry_queue')
            ->whereNotNull('created_by')
            ->whereIn('created_by', function ($query) {
                $query->select('id')
                    ->from('users')
                    ->where('role', 'field_collector');
            })
            ->update([
                'collector_id' => DB::raw('created_by'),
            ]);
    }

    public function down(): void
    {
        Schema::table('data_entry_queue', function (Blueprint $table) {
            $table->dropForeign(['collector_id']);
            $table->dropColumn('collector_id');
        });
    }
};
