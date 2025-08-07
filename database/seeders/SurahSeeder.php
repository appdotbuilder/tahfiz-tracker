<?php

namespace Database\Seeders;

use App\Models\Surah;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SurahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $surahs = [
            ['number' => 1, 'name_arabic' => 'الفاتحة', 'name_latin' => 'Al-Fatiha', 'name_english' => 'The Opening', 'total_verses' => 7, 'juz_start' => 1, 'juz_end' => 1],
            ['number' => 2, 'name_arabic' => 'البقرة', 'name_latin' => 'Al-Baqarah', 'name_english' => 'The Cow', 'total_verses' => 286, 'juz_start' => 1, 'juz_end' => 3],
            ['number' => 3, 'name_arabic' => 'آل عمران', 'name_latin' => 'Ali Imran', 'name_english' => 'The Family of Imran', 'total_verses' => 200, 'juz_start' => 3, 'juz_end' => 4],
            ['number' => 4, 'name_arabic' => 'النساء', 'name_latin' => 'An-Nisa', 'name_english' => 'The Women', 'total_verses' => 176, 'juz_start' => 4, 'juz_end' => 6],
            ['number' => 5, 'name_arabic' => 'المائدة', 'name_latin' => 'Al-Maidah', 'name_english' => 'The Table', 'total_verses' => 120, 'juz_start' => 6, 'juz_end' => 7],
            ['number' => 6, 'name_arabic' => 'الأنعام', 'name_latin' => 'Al-Anam', 'name_english' => 'The Cattle', 'total_verses' => 165, 'juz_start' => 7, 'juz_end' => 8],
            ['number' => 7, 'name_arabic' => 'الأعراف', 'name_latin' => 'Al-Araf', 'name_english' => 'The Heights', 'total_verses' => 206, 'juz_start' => 8, 'juz_end' => 9],
            ['number' => 8, 'name_arabic' => 'الأنفال', 'name_latin' => 'Al-Anfal', 'name_english' => 'The Spoils of War', 'total_verses' => 75, 'juz_start' => 9, 'juz_end' => 10],
            ['number' => 9, 'name_arabic' => 'التوبة', 'name_latin' => 'At-Taubah', 'name_english' => 'The Repentance', 'total_verses' => 129, 'juz_start' => 10, 'juz_end' => 11],
            ['number' => 10, 'name_arabic' => 'يونس', 'name_latin' => 'Yunus', 'name_english' => 'Jonah', 'total_verses' => 109, 'juz_start' => 11, 'juz_end' => 12],
            ['number' => 11, 'name_arabic' => 'هود', 'name_latin' => 'Hud', 'name_english' => 'Hud', 'total_verses' => 123, 'juz_start' => 11, 'juz_end' => 12],
            ['number' => 12, 'name_arabic' => 'يوسف', 'name_latin' => 'Yusuf', 'name_english' => 'Joseph', 'total_verses' => 111, 'juz_start' => 12, 'juz_end' => 13],
            ['number' => 13, 'name_arabic' => 'الرعد', 'name_latin' => 'Ar-Rad', 'name_english' => 'The Thunder', 'total_verses' => 43, 'juz_start' => 13, 'juz_end' => 13],
            ['number' => 14, 'name_arabic' => 'إبراهيم', 'name_latin' => 'Ibrahim', 'name_english' => 'Abraham', 'total_verses' => 52, 'juz_start' => 13, 'juz_end' => 13],
            ['number' => 15, 'name_arabic' => 'الحجر', 'name_latin' => 'Al-Hijr', 'name_english' => 'The Rocky Tract', 'total_verses' => 99, 'juz_start' => 13, 'juz_end' => 14],
            ['number' => 16, 'name_arabic' => 'النحل', 'name_latin' => 'An-Nahl', 'name_english' => 'The Bee', 'total_verses' => 128, 'juz_start' => 14, 'juz_end' => 14],
            ['number' => 17, 'name_arabic' => 'الإسراء', 'name_latin' => 'Al-Isra', 'name_english' => 'The Night Journey', 'total_verses' => 111, 'juz_start' => 15, 'juz_end' => 15],
            ['number' => 18, 'name_arabic' => 'الكهف', 'name_latin' => 'Al-Kahf', 'name_english' => 'The Cave', 'total_verses' => 110, 'juz_start' => 15, 'juz_end' => 16],
            ['number' => 19, 'name_arabic' => 'مريم', 'name_latin' => 'Maryam', 'name_english' => 'Mary', 'total_verses' => 98, 'juz_start' => 16, 'juz_end' => 16],
            ['number' => 20, 'name_arabic' => 'طه', 'name_latin' => 'Taha', 'name_english' => 'Taha', 'total_verses' => 135, 'juz_start' => 16, 'juz_end' => 16],
            // Adding more key surahs for demonstration
            ['number' => 36, 'name_arabic' => 'يس', 'name_latin' => 'Ya-Sin', 'name_english' => 'Ya-Sin', 'total_verses' => 83, 'juz_start' => 22, 'juz_end' => 23],
            ['number' => 55, 'name_arabic' => 'الرحمن', 'name_latin' => 'Ar-Rahman', 'name_english' => 'The Compassionate', 'total_verses' => 78, 'juz_start' => 27, 'juz_end' => 27],
            ['number' => 67, 'name_arabic' => 'الملك', 'name_latin' => 'Al-Mulk', 'name_english' => 'The Kingdom', 'total_verses' => 30, 'juz_start' => 29, 'juz_end' => 29],
            ['number' => 78, 'name_arabic' => 'النبأ', 'name_latin' => 'An-Naba', 'name_english' => 'The Great News', 'total_verses' => 40, 'juz_start' => 30, 'juz_end' => 30],
            ['number' => 112, 'name_arabic' => 'الإخلاص', 'name_latin' => 'Al-Ikhlas', 'name_english' => 'The Sincerity', 'total_verses' => 4, 'juz_start' => 30, 'juz_end' => 30],
            ['number' => 113, 'name_arabic' => 'الفلق', 'name_latin' => 'Al-Falaq', 'name_english' => 'The Dawn', 'total_verses' => 5, 'juz_start' => 30, 'juz_end' => 30],
            ['number' => 114, 'name_arabic' => 'الناس', 'name_latin' => 'An-Nas', 'name_english' => 'The People', 'total_verses' => 6, 'juz_start' => 30, 'juz_end' => 30],
        ];

        foreach ($surahs as $surah) {
            Surah::create($surah);
        }
    }
}