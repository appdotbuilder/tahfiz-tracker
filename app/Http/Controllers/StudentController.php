<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\Student;
use App\Models\User;
use Inertia\Inertia;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::with(['assignedTeacher:id,name', 'submissionSchedule'])
            ->latest()
            ->paginate(10);
        
        return Inertia::render('students/index', [
            'students' => $students
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $teachers = User::teachers()->active()->select('id', 'name')->get();
        
        return Inertia::render('students/create', [
            'teachers' => $teachers
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStudentRequest $request)
    {
        $student = Student::create($request->validated());

        return redirect()->route('students.show', $student)
            ->with('success', 'Data santri berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        $student->load([
            'assignedTeacher:id,name,phone',
            'submissionSchedule',
            'memorizations' => function ($query) {
                $query->with(['surah:id,number,name_latin,name_arabic', 'examiner:id,name'])
                      ->latest('submission_date');
            }
        ]);

        // Calculate statistics
        $stats = [
            'total_memorizations' => $student->memorizations->where('is_murojaah', false)->count(),
            'total_murojaah' => $student->memorizations->where('is_murojaah', true)->count(),
            'average_score' => $student->memorizations->avg('score') ?? 0,
            'completed_juz' => $student->memorizations->where('is_murojaah', false)->pluck('juz')->unique()->count(),
            'progress_percentage' => $student->getProgressPercentage(),
        ];
        
        return Inertia::render('students/show', [
            'student' => $student,
            'stats' => $stats
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        $teachers = User::teachers()->active()->select('id', 'name')->get();
        
        return Inertia::render('students/edit', [
            'student' => $student,
            'teachers' => $teachers
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStudentRequest $request, Student $student)
    {
        $student->update($request->validated());

        return redirect()->route('students.show', $student)
            ->with('success', 'Data santri berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Data santri berhasil dihapus.');
    }
}