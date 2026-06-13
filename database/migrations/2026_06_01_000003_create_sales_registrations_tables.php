<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code')->unique();
            $table->string('type');
            $table->date('registration_date');
            $table->foreignId('sales_rep_id')->constrained('users')->cascadeOnDelete();
            $table->string('sales_name');
            $table->string('sales_phone_number');
            $table->string('organization_name');
            $table->string('phone_number');
            $table->string('parent_short_code')->nullable();
            $table->string('tin_number')->nullable();
            $table->string('owner_name')->nullable();
            $table->string('city')->nullable();
            $table->string('agent_code')->nullable();
            $table->string('agent_name')->nullable();
            $table->string('region')->nullable();
            $table->string('kebele')->nullable();
            $table->string('status')->default('submitted');
            $table->timestamps();

            $table->index(['type', 'sales_rep_id']);
            $table->index('created_at');
        });

        Schema::create('sales_registration_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sales_registration_id')->constrained()->cascadeOnDelete();
            $table->string('document_key');
            $table->string('file_name');
            $table->string('file_path');
            $table->string('mime_type');
            $table->unsignedBigInteger('file_size');
            $table->timestamps();

            $table->unique(['sales_registration_id', 'document_key']);
        });

        Schema::table('data_entry_queue', function (Blueprint $table) {
            $table->foreignId('sales_registration_id')->nullable()->after('merchant_id')
                ->constrained('sales_registrations')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('data_entry_queue', function (Blueprint $table) {
            $table->dropConstrainedForeignId('sales_registration_id');
        });

        Schema::dropIfExists('sales_registration_documents');
        Schema::dropIfExists('sales_registrations');
    }
};
