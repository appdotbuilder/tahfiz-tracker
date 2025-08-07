<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Memorization;
use App\Models\User;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index()
    {
        $user = auth()->user();
        
        $stats = [];
        $recentActivity = [];
        $studentsProgress = [];
        $childrenProgress = [];
        $monthlyProgress = [];
        $student = null;
        $message = null;
        
        if ($user->isAdmin()) {
            $stats = [
                'total_students' => Student::active()->count(),
                'total_teachers' => User::teachers()->active()->count(),
                'total_memorizations' => Memorization::count(),
                'total_murojaah' => Memorization::murojaah()->count(),
                'average_score' => round(Memorization::avg('score'), 1),
            ];

            $recentActivity = Memorization::with([
                'student:id,name,nis',
                'surah:id,number,name_latin',
                'examiner:id,name'
            ])
                ->latest('submission_date')
                ->take(10)
                ->get();

            $monthlyProgress = Memorization::select(
                DB::raw('DATE_FORMAT(submission_date, "%Y-%m") as month'),
                DB::raw('COUNT(*) as total'),
                DB::raw('AVG(score) as avg_score')
            )
                ->where('submission_date', '>=', now()->subMonths(6))
                ->groupBy('month')
                ->orderBy('month')
                ->get();
                
        } elseif ($user->isTeacher()) {
            $teacherId = auth()->id();
            
            $stats = [
                'assigned_students' => Student::where('assigned_teacher_id', $teacherId)->active()->count(),
                'total_memorizations' => Memorization::where('examiner_id', $teacherId)->count(),
                'pending_evaluations' => 0,
                'average_score' => round(Memorization::where('examiner_id', $teacherId)->avg('score'), 1),
            ];

            $recentActivity = Memorization::with([
                'student:id,name,nis',
                'surah:id,number,name_latin'
            ])
                ->where('examiner_id', $teacherId)
                ->latest('submission_date')
                ->take(10)
                ->get();

            $studentsProgress = Student::with(['memorizations'])
                ->where('assigned_teacher_id', $teacherId)
                ->active()
                ->get()
                ->map(function ($student) {
                    return [
                        'id' => $student->id,
                        'name' => $student->name,
                        'nis' => $student->nis,
                        'class' => $student->class,
                        'progress_percentage' => $student->getProgressPercentage(),
                        'total_memorizations' => $student->memorizations->where('is_murojaah', false)->count(),
                        'average_score' => $student->getAverageScore(),
                    ];
                });
                
        } elseif ($user->isStudent()) {
            $student = Student::where('name', auth()->user()->name)->first();
            
            if (!$student) {
                $message = 'Data santri tidak ditemukan. Silakan hubungi administrator.';
            } else {
                $stats = [
                    'total_memorizations' => $student->memorizations->where('is_murojaah', false)->count(),
                    'total_murojaah' => $student->memorizations->where('is_murojaah', true)->count(),
                    'average_score' => $student->getAverageScore(),
                    'progress_percentage' => $student->getProgressPercentage(),
                ];

                $recentActivity = $student->memorizations()
                    ->with(['surah:id,number,name_latin', 'examiner:id,name'])
                    ->latest('submission_date')
                    ->take(10)
                    ->get();

                $student->load('submissionSchedule');
            }
            
        } elseif ($user->isGuardian()) {
            $children = Student::where('guardian_name', 'like', '%' . auth()->user()->name . '%')
                ->orWhere('guardian_phone', auth()->user()->phone)
                ->active()
                ->with(['memorizations', 'assignedTeacher:id,name,phone'])
                ->get();

            $childrenProgress = $children->map(function ($child) {
                return [
                    'id' => $child->id,
                    'name' => $child->name,
                    'nis' => $child->nis,
                    'class' => $child->class,
                    'assigned_teacher' => $child->assignedTeacher,
                    'progress_percentage' => $child->getProgressPercentage(),
                    'total_memorizations' => $child->memorizations->where('is_murojaah', false)->count(),
                    'average_score' => $child->getAverageScore(),
                    'recent_memorizations' => $child->memorizations()
                        ->with(['surah:id,number,name_latin'])
                        ->latest('submission_date')
                        ->take(5)
                        ->get()
                ];
            });

            $stats = [
                'total_children' => $children->count(),
                'total_memorizations' => $children->sum(function ($child) {
                    return $child->memorizations->where('is_murojaah', false)->count();
                }),
                'average_progress' => $children->avg(function ($child) {
                    return $child->getProgressPercentage();
                }),
            ];
        }

        return Inertia::render('dashboard', [
            'stats' => $stats,
            'recentActivity' => $recentActivity,
            'studentsProgress' => $studentsProgress,
            'childrenProgress' => $childrenProgress,
            'monthlyProgress' => $monthlyProgress,
            'student' => $student,
            'message' => $message
        ]);
    }
}