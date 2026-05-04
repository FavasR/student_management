<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    // List all students
    public function index(Request $request)
    {
        $query = Student::query();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%$search%")
                  ->orWhere('last_name', 'like', "%$search%")
                  ->orWhere('admission_number', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%");
            });
        }

        // Filter by class
        if ($request->filled('class')) {
            $query->where('class', $request->class);
        }

        $students = $query->latest()->paginate(15)->withQueryString();
        $classes  = Student::distinct()->pluck('class');

        return view('students.index', compact('students', 'classes'));
    }

    // Show form to create a new student
    public function create()
    {
        return view('students.create');
    }

    // Save new student to database
    public function store(Request $request)
    {
        $request->validate([
            'admission_number' => 'required|string|unique:students,admission_number',
            'first_name'       => 'required|string|max:100',
            'last_name'        => 'required|string|max:100',
            'email'            => 'required|email|unique:students,email',
            'username'         => 'required|string|min:4|unique:students,username',
            'password'         => 'required|string|min:6|confirmed',
            'class'            => 'required|string|max:50',
            'gender'           => 'nullable|in:Male,Female,Other',
            'date_of_birth'    => 'nullable|date|before:today',
            'phone'            => 'nullable|string|max:20',
            'parent_name'      => 'nullable|string|max:100',
            'parent_phone'     => 'nullable|string|max:20',
        ]);

        Student::create([
            'admission_number' => $request->admission_number,
            'first_name'       => $request->first_name,
            'last_name'        => $request->last_name,
            'email'            => $request->email,
            'username'         => $request->username,
            'password'         => Hash::make($request->password),
            'class'            => $request->class,
            'gender'           => $request->gender,
            'date_of_birth'    => $request->date_of_birth,
            'phone'            => $request->phone,
            'parent_name'      => $request->parent_name,
            'parent_phone'     => $request->parent_phone,
        ]);

        return redirect()->route('students.index')
            ->with('success', 'Student registered successfully!');
    }

    // Show a single student profile
    public function show(Student $student)
    {
        $marks = $student->marks()
                         ->with(['subject', 'term.academicYear'])
                         ->orderBy('term_id')
                         ->get();

        // Group marks by term
        $marksByTerm = $marks->groupBy(fn($mark) => $mark->term->name . ' - ' . $mark->term->academicYear->name);

        return view('students.show', compact('student', 'marksByTerm'));
    }

    // Show form to edit a student
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    // Update student in database
    public function update(Request $request, Student $student)
    {
        $request->validate([
            'admission_number' => 'required|string|unique:students,admission_number,' . $student->id,
            'first_name'       => 'required|string|max:100',
            'last_name'        => 'required|string|max:100',
            'email'            => 'required|email|unique:students,email,' . $student->id,
            'username'         => 'required|string|min:4|unique:students,username,' . $student->id,
            'class'            => 'required|string|max:50',
            'gender'           => 'nullable|in:Male,Female,Other',
            'date_of_birth'    => 'nullable|date|before:today',
            'phone'            => 'nullable|string|max:20',
            'parent_name'      => 'nullable|string|max:100',
            'parent_phone'     => 'nullable|string|max:20',
        ]);

        $data = $request->except(['password', 'password_confirmation', '_token', '_method']);

        // Only update password if a new one was provided
        if ($request->filled('password')) {
            $request->validate([
                'password' => 'string|min:6|confirmed',
            ]);
            $data['password'] = Hash::make($request->password);
        }

        $student->update($data);

        return redirect()->route('students.index')
            ->with('success', 'Student updated successfully!');
    }

    // Delete a student
    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }
}