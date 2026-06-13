<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registration_operators', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sales_registration_id')->constrained()->cascadeOnDelete();
            $table->string('operator_code')->unique();
            $table->string('username')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('phone_number');
            $table->unsignedTinyInteger('age');
            $table->string('sex');
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->index('sales_registration_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registration_operators');
    }
};
