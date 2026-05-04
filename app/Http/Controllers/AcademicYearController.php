<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use Illuminate\Http\Request;

class AcademicYearController extends Controller
{
    public function index()
    {
        $years = AcademicYear::withCount('terms')->latest()->get();
        return view('academic-years.index', compact('years'));
    }

    public function create()
    {
        return view('academic-years.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|unique:academic_years,name',
            'is_current' => 'nullable|boolean',
        ]);

        // If this is being set as current, unset others
        if ($request->boolean('is_current')) {
            AcademicYear::where('is_current', true)->update(['is_current' => false]);
        }

        AcademicYear::create([
            'name'       => $request->name,
            'is_current' => $request->boolean('is_current'),
        ]);

        return redirect()->route('academic-years.index')
            ->with('success', 'Academic year created!');
    }

    public function destroy(AcademicYear $academicYear)
    {
        $academicYear->delete();
        return redirect()->route('academic-years.index')
            ->with('success', 'Academic year deleted!');
    }
}