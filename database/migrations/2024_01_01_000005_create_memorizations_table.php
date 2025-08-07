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
        Schema::create('memorizations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('surah_id')->constrained()->onDelete('cascade');
            $table->integer('juz')->comment('Juz number (1-30)');
            $table->integer('verse_start')->comment('Starting verse number');
            $table->integer('verse_end')->comment('Ending verse number');
            $table->date('submission_date')->comment('Date of memorization submission');
            $table->integer('score')->comment('Score (1-100)');
            $table->enum('grade', ['sangat_baik', 'cukup', 'perlu_perbaikan'])->comment('Score category');
            $table->foreignId('examiner_id')->constrained('users')->onDelete('cascade');
            $table->text('notes')->nullable()->comment('Teacher notes');
            $table->boolean('is_murojaah')->default(false)->comment('Is this a revision/murojaah');
            $table->string('audio_file')->nullable()->comment('Optional audio file path');
            $table->timestamps();
            
            // Indexes for performance
            $table->index('student_id');
            $table->index('surah_id');
            $table->index('juz');
            $table->index('submission_date');
            $table->index('score');
            $table->index('examiner_id');
            $table->index(['student_id', 'submission_date']);
            $table->index(['student_id', 'is_murojaah']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('memorizations');
    }
};