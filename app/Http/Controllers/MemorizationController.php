<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMemorizationRequest;
use App\Models\Memorization;
use App\Models\Student;
use App\Models\Surah;
use Inertia\Inertia;
use Illuminate\Http\Request;

class MemorizationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Memorization::with([
            'student:id,name,nis,class',
            'surah:id,number,name_latin,name_arabic',
            'examiner:id,name'
        ]);

        // Filter by student if specified
        if ($request->student_id) {
            $query->where('student_id', $request->student_id);
        }

        // Filter by teacher's assigned students if user is a teacher
        if (auth()->user()->isTeacher()) {
            $studentIds = auth()->user()->assignedStudents->pluck('id');
            $query->whereIn('student_id', $studentIds);
        }

        $memorizations = $query->latest('submission_date')->paginate(15);
        
        $students = Student::select('id', 'name', 'nis')
            ->when(auth()->user()->isTeacher(), function ($query) {
                $query->where('assigned_teacher_id', auth()->id());
            })
            ->orderBy('name')
            ->get();
        
        return Inertia::render('memorizations/index', [
            'memorizations' => $memorizations,
            'students' => $students,
            'filters' => $request->only(['student_id'])
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $students = Student::select('id', 'name', 'nis', 'class')
            ->when(auth()->user()->isTeacher(), function ($query) {
                $query->where('assigned_teacher_id', auth()->id());
            })
            ->active()
            ->orderBy('name')
            ->get();

        $surahs = Surah::select('id', 'number', 'name_latin', 'name_arabic', 'total_verses', 'juz_start', 'juz_end')
            ->orderBy('number')
            ->get();

        return Inertia::render('memorizations/create', [
            'students' => $students,
            'surahs' => $surahs,
            'selectedStudentId' => $request->student_id
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMemorizationRequest $request)
    {
        $data = $request->validated();
        
        // Handle audio file upload
        if ($request->hasFile('audio_file')) {
            $audioPath = $request->file('audio_file')->store('memorizations/audio', 'public');
            $data['audio_file'] = $audioPath;
        }

        $memorization = Memorization::create($data);

        return redirect()->route('memorizations.show', $memorization)
            ->with('success', 'Data hafalan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Memorization $memorization)
    {
        $memorization->load([
            'student:id,name,nis,class',
            'surah:id,number,name_latin,name_arabic,total_verses',
            'examiner:id,name,phone'
        ]);
        
        return Inertia::render('memorizations/show', [
            'memorization' => $memorization
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Memorization $memorization)
    {
        $memorization->load(['student', 'surah']);
        
        $students = Student::select('id', 'name', 'nis', 'class')
            ->when(auth()->user()->isTeacher(), function ($query) {
                $query->where('assigned_teacher_id', auth()->id());
            })
            ->active()
            ->orderBy('name')
            ->get();

        $surahs = Surah::select('id', 'number', 'name_latin', 'name_arabic', 'total_verses', 'juz_start', 'juz_end')
            ->orderBy('number')
            ->get();

        return Inertia::render('memorizations/edit', [
            'memorization' => $memorization,
            'students' => $students,
            'surahs' => $surahs
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreMemorizationRequest $request, Memorization $memorization)
    {
        $data = $request->validated();
        
        // Handle audio file upload
        if ($request->hasFile('audio_file')) {
            // Delete old audio file if exists
            if ($memorization->audio_file) {
                \Storage::disk('public')->delete($memorization->audio_file);
            }
            
            $audioPath = $request->file('audio_file')->store('memorizations/audio', 'public');
            $data['audio_file'] = $audioPath;
        }

        $memorization->update($data);

        return redirect()->route('memorizations.show', $memorization)
            ->with('success', 'Data hafalan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Memorization $memorization)
    {
        // Delete audio file if exists
        if ($memorization->audio_file) {
            \Storage::disk('public')->delete($memorization->audio_file);
        }
        
        $memorization->delete();

        return redirect()->route('memorizations.index')
            ->with('success', 'Data hafalan berhasil dihapus.');
    }
}