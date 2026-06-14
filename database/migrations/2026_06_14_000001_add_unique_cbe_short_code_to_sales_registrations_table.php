<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales_registrations', function (Blueprint $table) {
            $table->unique('cbe_short_code', 'sales_registrations_cbe_short_code_unique');
        });
    }

    public function down(): void
    {
        Schema::table('sales_registrations', function (Blueprint $table) {
            $table->dropUnique('sales_registrations_cbe_short_code_unique');
        });
    }
};
