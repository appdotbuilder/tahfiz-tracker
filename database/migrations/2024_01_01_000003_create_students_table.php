<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Student full name');
            $table->string('nis')->unique()->comment('Student ID Number (Nomor Induk Santri)');
            $table->date('enrollment_date')->comment('Date when student enrolled');
            $table->string('class')->comment('Student class/grade');
            $table->string('guardian_name')->comment('Guardian/parent name');
            $table->string('guardian_phone')->nullable()->comment('Guardian phone number');
            $table->text('notes')->nullable()->comment('Additional notes about student');
            $table->enum('status', ['active', 'inactive', 'graduated'])->default('active');
            $table->foreignId('assigned_teacher_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            
            // Indexes for performance
            $table->index('nis');
            $table->index('name');
            $table->index('status');
            $table->index('assigned_teacher_id');
            $table->index(['status', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};