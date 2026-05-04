<?php

namespace App\Http\Controllers;

use App\Models\Mark;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Term;
use App\Models\AcademicYear;
use Illuminate\Http\Request;

class MarkController extends Controller
{
    // List page: choose student + term to view report
    public function index()
    {
        $students      = Student::orderBy('first_name')->get();
        $academicYears = AcademicYear::with('terms')->get();
        return view('marks.index', compact('students', 'academicYears'));
    }

    // Form to enter marks
    public function create()
    {
        $students      = Student::orderBy('first_name')->get();
        $subjects      = Subject::orderBy('name')->get();
        $academicYears = AcademicYear::with('terms')->get();
        return view('marks.create', compact('students', 'subjects', 'academicYears'));
    }

    // Save marks
    public function store(Request $request)
    {
        $request->validate([
            'student_id'                  => 'required|exists:students,id',
            'term_id'                     => 'required|exists:terms,id',
            'marks'                       => 'required|array|min:1',
            'marks.*.subject_id'          => 'required|exists:subjects,id',
            'marks.*.marks_obtained'      => 'required|numeric|min:0|max:100',
            'marks.*.remarks'             => 'nullable|string|max:255',
        ]);

        foreach ($request->marks as $markEntry) {
            $grade = $this->calculateGrade($markEntry['marks_obtained']);

            Mark::updateOrCreate(
                [
                    'student_id' => $request->student_id,
                    'subject_id' => $markEntry['subject_id'],
                    'term_id'    => $request->term_id,
                ],
                [
                    'marks_obtained' => $markEntry['marks_obtained'],
                    'total_marks'    => 100,
                    'grade'          => $grade,
                    'remarks'        => $markEntry['remarks'] ?? null,
                ]
            );
        }

        return redirect()->route('marks.index')
            ->with('success', 'Marks saved successfully!');
    }

    // View report card for a student in a term
    public function report(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'term_id'    => 'required|exists:terms,id',
        ]);

        $student = Student::findOrFail($request->student_id);
        $term    = Term::with('academicYear')->findOrFail($request->term_id);

        $marks = Mark::where('student_id', $request->student_id)
                     ->where('term_id', $request->term_id)
                     ->with('subject')
                     ->get();

        $totalObtained = $marks->sum('marks_obtained');
        $totalPossible = $marks->count() * 100;
        $average       = $marks->count() ? round($totalObtained / $marks->count(), 1) : 0;
        $overallGrade  = $this->calculateGrade($average);

        return view('marks.report', compact(
            'student', 'term', 'marks',
            'totalObtained', 'totalPossible', 'average', 'overallGrade'
        ));
    }

    // Grade calculation helper
    private function calculateGrade(float $marks): string
    {
        if ($marks >= 80) return 'A';
        if ($marks >= 70) return 'B';
        if ($marks >= 60) return 'C';
        if ($marks >= 50) return 'D';
        return 'F';
    }
}