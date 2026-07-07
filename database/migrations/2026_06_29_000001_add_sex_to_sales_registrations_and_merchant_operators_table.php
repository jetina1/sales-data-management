<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales_registrations', function (Blueprint $table) {
            if (! Schema::hasColumn('sales_registrations', 'sex')) {
                $table->string('sex')->nullable()->after('owner_name');
            }
        });

        Schema::table('merchant_operators', function (Blueprint $table) {
            if (! Schema::hasColumn('merchant_operators', 'sex')) {
                $table->string('sex')->nullable()->after('national_id_type');
            }
        });
    }

    public function down(): void
    {
        Schema::table('sales_registrations', function (Blueprint $table) {
            if (Schema::hasColumn('sales_registrations', 'sex')) {
                $table->dropColumn('sex');
            }
        });

        Schema::table('merchant_operators', function (Blueprint $table) {
            if (Schema::hasColumn('merchant_operators', 'sex')) {
                $table->dropColumn('sex');
            }
        });
    }
};
