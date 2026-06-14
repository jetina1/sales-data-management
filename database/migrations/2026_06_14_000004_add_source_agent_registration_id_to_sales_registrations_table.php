<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales_registrations', function (Blueprint $table) {
            $table->foreignId('source_agent_registration_id')
                ->nullable()
                ->after('registration_scope')
                ->constrained('sales_registrations')
                ->nullOnDelete();

            $table->unique('source_agent_registration_id', 'sales_registrations_source_agent_unique');
        });
    }

    public function down(): void
    {
        Schema::table('sales_registrations', function (Blueprint $table) {
            $table->dropUnique('sales_registrations_source_agent_unique');
            $table->dropConstrainedForeignId('source_agent_registration_id');
        });
    }
};
