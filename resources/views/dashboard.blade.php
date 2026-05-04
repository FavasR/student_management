@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
{{-- Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg,#1a2f4e,#2563eb);">
            <p>Total Students</p>
            <h3>{{ $stats['total_students'] }}</h3>
            <div class="icon"><i class="fas fa-user-graduate"></i></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg,#065f46,#059669);">
            <p>Subjects</p>
            <h3>{{ $stats['total_subjects'] }}</h3>
            <div class="icon"><i class="fas fa-book-open"></i></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg,#7c2d12,#dc2626);">
            <p>Terms</p>
            <h3>{{ $stats['total_terms'] }}</h3>
            <div class="icon"><i class="fas fa-layer-group"></i></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg,#4a1d96,#7c3aed);">
            <p>Marks Entered</p>
            <h3>{{ $stats['total_marks_entered'] }}</h3>
            <div class="icon"><i class="fas fa-pen-to-square"></i></div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Recent Students --}}
    <div class="col-md-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-users me-2 text-primary"></i>Recently Registered Students</span>
                <a href="{{ route('students.index') }}" class="btn btn-sm btn-outline-secondary">View All</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Admission No.</th>
                            <th>Class</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentStudents as $s)
                        <tr>
                            <td>{{ $s->full_name }}</td>
                            <td><span class="badge bg-light text-dark">{{ $s->admission_number }}</span></td>
                            <td>{{ $s->class }}</td>
                            <td>
                                <a href="{{ route('students.show', $s) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">No students yet</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="col-md-5">
        <div class="card">
            <div class="card-header"><i class="fas fa-bolt me-2 text-warning"></i>Quick Actions</div>
            <div class="card-body d-grid gap-2">
                <a href="{{ route('students.create') }}" class="btn btn-primary">
                    <i class="fas fa-user-plus me-2"></i>Register New Student
                </a>
                <a href="{{ route('marks.create') }}" class="btn btn-success">
                    <i class="fas fa-pen me-2"></i>Enter Marks
                </a>
                <a href="{{ route('marks.index') }}" class="btn btn-info text-white">
                    <i class="fas fa-file-lines me-2"></i>View Report Cards
                </a>
                <a href="{{ route('terms.create') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-plus me-2"></i>Add New Term
                </a>
            </div>
        </div>

        @if($currentYear)
        <div class="card mt-3">
            <div class="card-header"><i class="fas fa-calendar-check me-2 text-success"></i>Current Academic Year</div>
            <div class="card-body">
                <h5 class="fw-bold text-primary">{{ $currentYear->name }}</h5>
                @foreach($currentYear->terms as $term)
                <span class="badge {{ $term->is_current ? 'bg-success' : 'bg-secondary' }} me-1 mb-1">
                    {{ $term->name }} {{ $term->is_current ? '(Current)' : '' }}
                </span>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection