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
        Schema::create('submission_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->enum('frequency', ['daily', 'weekly'])->comment('Submission frequency');
            $table->string('days_of_week')->nullable()->comment('JSON array of days for weekly schedule');
            $table->time('time')->comment('Scheduled submission time');
            $table->integer('target_verses_per_session')->default(10)->comment('Target verses per session');
            $table->integer('total_target_juz')->default(30)->comment('Total target Juz to memorize');
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable()->comment('Schedule notes');
            $table->timestamps();
            
            // Indexes for performance
            $table->index('student_id');
            $table->index('frequency');
            $table->index('is_active');
            $table->index(['student_id', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submission_schedules');
    }
};