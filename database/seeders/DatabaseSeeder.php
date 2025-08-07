<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Student;
use App\Models\Memorization;
use App\Models\SubmissionSchedule;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed Surahs first
        $this->call(SurahSeeder::class);

        // Create admin user
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@tahfiz.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Create teachers
        $teacher1 = User::create([
            'name' => 'Ustadz Ahmad',
            'email' => 'ahmad@tahfiz.com',
            'password' => Hash::make('password'),
            'role' => 'teacher',
            'phone' => '+62812345671',
            'bio' => 'Guru Tahfiz dengan pengalaman 10 tahun',
            'is_active' => true,
        ]);

        $teacher2 = User::create([
            'name' => 'Ustadzah Fatimah',
            'email' => 'fatimah@tahfiz.com',
            'password' => Hash::make('password'),
            'role' => 'teacher',
            'phone' => '+62812345672',
            'bio' => 'Spesialis mengajar santri putri',
            'is_active' => true,
        ]);

        // Create guardian
        $guardian = User::create([
            'name' => 'Bapak Abdullah',
            'email' => 'guardian@tahfiz.com',
            'password' => Hash::make('password'),
            'role' => 'guardian',
            'phone' => '+62812345673',
            'is_active' => true,
        ]);

        // Create student user
        $studentUser = User::create([
            'name' => 'Muhammad Ali',
            'email' => 'ali@tahfiz.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'is_active' => true,
        ]);

        // Create students
        $student1 = Student::create([
            'name' => 'Muhammad Ali',
            'nis' => 'TH2024001',
            'enrollment_date' => '2024-01-15',
            'class' => 'Kelas 1A',
            'guardian_name' => 'Bapak Abdullah',
            'guardian_phone' => '+62812345673',
            'assigned_teacher_id' => $teacher1->id,
            'status' => 'active',
        ]);

        $student2 = Student::create([
            'name' => 'Fatimah Azzahra',
            'nis' => 'TH2024002',
            'enrollment_date' => '2024-01-20',
            'class' => 'Kelas 1B',
            'guardian_name' => 'Ibu Khadijah',
            'guardian_phone' => '+62812345674',
            'assigned_teacher_id' => $teacher2->id,
            'status' => 'active',
        ]);

        // Create submission schedules
        SubmissionSchedule::create([
            'student_id' => $student1->id,
            'frequency' => 'daily',
            'time' => '08:00:00',
            'target_verses_per_session' => 5,
            'total_target_juz' => 30,
            'is_active' => true,
            'notes' => 'Setoran setiap pagi setelah shalat subuh',
        ]);

        SubmissionSchedule::create([
            'student_id' => $student2->id,
            'frequency' => 'weekly',
            'days_of_week' => json_encode([1, 3, 5]), // Monday, Wednesday, Friday
            'time' => '14:00:00',
            'target_verses_per_session' => 10,
            'total_target_juz' => 15,
            'is_active' => true,
            'notes' => 'Setoran setiap Senin, Rabu, Jumat',
        ]);

        // Create some memorization records
        Memorization::create([
            'student_id' => $student1->id,
            'surah_id' => 1, // Al-Fatiha
            'juz' => 1,
            'verse_start' => 1,
            'verse_end' => 7,
            'submission_date' => '2024-01-16',
            'score' => 95,
            'grade' => 'sangat_baik',
            'examiner_id' => $teacher1->id,
            'notes' => 'Hafalan sangat baik, bacaan tajwid sempurna',
            'is_murojaah' => false,
        ]);

        Memorization::create([
            'student_id' => $student1->id,
            'surah_id' => 2, // Al-Baqarah
            'juz' => 1,
            'verse_start' => 1,
            'verse_end' => 20,
            'submission_date' => '2024-01-18',
            'score' => 88,
            'grade' => 'cukup',
            'examiner_id' => $teacher1->id,
            'notes' => 'Hafalan baik, perlu perbaikan pada beberapa ayat',
            'is_murojaah' => false,
        ]);

        // Create murojaah record
        Memorization::create([
            'student_id' => $student1->id,
            'surah_id' => 1, // Al-Fatiha
            'juz' => 1,
            'verse_start' => 1,
            'verse_end' => 7,
            'submission_date' => '2024-01-20',
            'score' => 98,
            'grade' => 'sangat_baik',
            'examiner_id' => $teacher1->id,
            'notes' => 'Murojaah sangat baik, bacaan lancar',
            'is_murojaah' => true,
        ]);

        // Create records for student 2
        Memorization::create([
            'student_id' => $student2->id,
            'surah_id' => 114, // An-Nas
            'juz' => 30,
            'verse_start' => 1,
            'verse_end' => 6,
            'submission_date' => '2024-01-22',
            'score' => 92,
            'grade' => 'sangat_baik',
            'examiner_id' => $teacher2->id,
            'notes' => 'Hafalan sempurna untuk surah pendek',
            'is_murojaah' => false,
        ]);
    }
}