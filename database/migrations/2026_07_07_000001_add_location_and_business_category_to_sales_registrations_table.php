<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales_registrations', function (Blueprint $table) {
            if (! Schema::hasColumn('sales_registrations', 'business_category')) {
                $table->string('business_category')->nullable()->after('kebele');
            }

            if (! Schema::hasColumn('sales_registrations', 'latitude')) {
                $table->decimal('latitude', 10, 7)->nullable()->after('business_type');
            }

            if (! Schema::hasColumn('sales_registrations', 'longitude')) {
                $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            }
        });
    }

    public function down(): void
    {
        Schema::table('sales_registrations', function (Blueprint $table) {
            if (Schema::hasColumn('sales_registrations', 'business_category')) {
                $table->dropColumn('business_category');
            }

            if (Schema::hasColumn('sales_registrations', 'latitude')) {
                $table->dropColumn('latitude');
            }

            if (Schema::hasColumn('sales_registrations', 'longitude')) {
                $table->dropColumn('longitude');
            }
        });
    }
};
