<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales_registrations', function (Blueprint $table) {
            $table->string('cbe_short_code', 50)->nullable()->after('agent_code');
        });
    }

    public function down(): void
    {
        Schema::table('sales_registrations', function (Blueprint $table) {
            $table->dropColumn('cbe_short_code');
        });
    }
};
