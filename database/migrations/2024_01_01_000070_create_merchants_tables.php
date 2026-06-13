<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->foreignId('region_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('business_sectors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('merchants', function (Blueprint $table) {
            $table->id();
            $table->string('application_id')->unique();
            $table->string('registered_trade_name');
            $table->string('business_type');
            $table->foreignId('business_sector_id')->nullable()->constrained('business_sectors')->nullOnDelete();
            $table->string('trade_license_number');
            $table->date('trade_license_expiry');
            $table->string('tin_number');
            $table->string('msisdn');
            $table->string('alternative_phone')->nullable();
            $table->string('email')->nullable();
            $table->string('status')->default('draft');
            $table->foreignId('sales_rep_id')->constrained('users')->cascadeOnDelete();
            $table->string('merchant_id')->nullable()->unique();
            $table->string('registration_reference')->nullable()->unique();
            $table->boolean('ready_for_cbe_submission')->default(false);
            $table->timestamp('cbe_submission_at')->nullable();
            $table->json('verification_checklist')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['status', 'created_at']);
            $table->index(['tin_number', 'msisdn']);
        });

        Schema::create('merchant_addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merchant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('region_id')->constrained()->cascadeOnDelete();
            $table->foreignId('zone_id')->constrained()->cascadeOnDelete();
            $table->foreignId('district_id')->constrained()->cascadeOnDelete();
            $table->foreignId('kebele_id')->nullable()->constrained()->nullOnDelete();
            $table->string('house_number')->nullable();
            $table->string('landmark')->nullable();
            $table->timestamps();
        });

        Schema::create('merchant_bank_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merchant_id')->constrained()->cascadeOnDelete();
            $table->string('account_name');
            $table->string('account_number');
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('merchant_operators', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merchant_id')->constrained()->cascadeOnDelete();
            $table->string('full_name');
            $table->string('position');
            $table->string('national_id_type');
            $table->string('id_number');
            $table->date('date_of_birth');
            $table->string('mobile_number');
            $table->timestamps();
        });

        Schema::create('merchant_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merchant_id')->constrained()->cascadeOnDelete();
            $table->string('document_type');
            $table->string('file_name');
            $table->string('file_path');
            $table->string('mime_type');
            $table->unsignedBigInteger('file_size');
            $table->timestamps();
        });

        Schema::create('application_statuses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merchant_id')->constrained()->cascadeOnDelete();
            $table->string('status');
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('comment')->nullable();
            $table->string('action_taken');
            $table->timestamps();
        });

        Schema::create('application_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merchant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('comment');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('application_comments');
        Schema::dropIfExists('application_statuses');
        Schema::dropIfExists('merchant_documents');
        Schema::dropIfExists('merchant_operators');
        Schema::dropIfExists('merchant_bank_accounts');
        Schema::dropIfExists('merchant_addresses');
        Schema::dropIfExists('merchants');
        Schema::dropIfExists('business_sectors');
        Schema::dropIfExists('branches');
    }
};
