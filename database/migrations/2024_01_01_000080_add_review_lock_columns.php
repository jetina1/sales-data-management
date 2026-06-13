<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('field_records', function (Blueprint $table) {
            $table->foreignId('reviewer_id')->nullable()->after('verification_comment')->constrained('users')->nullOnDelete();
            $table->timestamp('review_claimed_at')->nullable()->after('reviewer_id');
        });

        Schema::table('merchants', function (Blueprint $table) {
            $table->foreignId('reviewer_id')->nullable()->after('verification_checklist')->constrained('users')->nullOnDelete();
            $table->timestamp('review_claimed_at')->nullable()->after('reviewer_id');
        });
    }

    public function down(): void
    {
        Schema::table('field_records', function (Blueprint $table) {
            $table->dropConstrainedForeignId('reviewer_id');
            $table->dropColumn('review_claimed_at');
        });

        Schema::table('merchants', function (Blueprint $table) {
            $table->dropConstrainedForeignId('reviewer_id');
            $table->dropColumn('review_claimed_at');
        });
    }
};
