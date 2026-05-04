<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Subject;
use App\Models\Term;
use App\Models\Mark;
use App\Models\AcademicYear;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_students'      => Student::count(),
            'total_subjects'      => Subject::count(),
            'total_terms'         => Term::count(),
            'total_marks_entered' => Mark::count(),
        ];

        $recentStudents = Student::latest()->take(5)->get();

        $currentYear = AcademicYear::where('is_current', true)->with('terms')->first();

        return view('dashboard', compact('stats', 'recentStudents', 'currentYear'));
    }
}