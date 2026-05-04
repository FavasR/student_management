<?php

namespace App\Http\Controllers;

use App\Models\Term;
use App\Models\AcademicYear;
use Illuminate\Http\Request;

class TermController extends Controller
{
    public function index()
    {
        $terms = Term::with('academicYear')->latest()->get();
        return view('terms.index', compact('terms'));
    }

    public function create()
    {
        $academicYears = AcademicYear::all();
        return view('terms.create', compact('academicYears'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'name'             => 'required|string|max:50',
            'start_date'       => 'nullable|date',
            'end_date'         => 'nullable|date|after_or_equal:start_date',
            'is_current'       => 'nullable|boolean',
        ]);

        if ($request->boolean('is_current')) {
            Term::where('is_current', true)->update(['is_current' => false]);
        }

        Term::create([
            'academic_year_id' => $request->academic_year_id,
            'name'             => $request->name,
            'start_date'       => $request->start_date,
            'end_date'         => $request->end_date,
            'is_current'       => $request->boolean('is_current'),
        ]);

        return redirect()->route('terms.index')
            ->with('success', 'Term created successfully!');
    }

    public function destroy(Term $term)
    {
        $term->delete();
        return redirect()->route('terms.index')
            ->with('success', 'Term deleted!');
    }
}