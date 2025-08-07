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
        Schema::create('surahs', function (Blueprint $table) {
            $table->id();
            $table->integer('number')->unique()->comment('Surah number (1-114)');
            $table->string('name_arabic')->comment('Surah name in Arabic');
            $table->string('name_latin')->comment('Surah name in Latin');
            $table->string('name_english')->comment('Surah name in English');
            $table->integer('total_verses')->comment('Total number of verses in surah');
            $table->integer('juz_start')->comment('Starting Juz number');
            $table->integer('juz_end')->comment('Ending Juz number');
            $table->timestamps();
            
            // Indexes for performance
            $table->index('number');
            $table->index('juz_start');
            $table->index('juz_end');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surahs');
    }
};