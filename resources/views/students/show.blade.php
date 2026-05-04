@extends('layouts.app')
@section('title', 'Student Profile')
@section('page-title', 'Student Profile')

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('students.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="fas fa-arrow-left"></i>
    </a>
    <h5 class="mb-0 fw-bold">Student Profile</h5>
</div>

<div class="row g-3">
    {{-- Profile Card --}}
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body py-4">
                <div style="width:80px;height:80px;border-radius:50%;background:#dbeafe;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:1.8rem;font-weight:700;color:#1a2f4e;">
                    {{ strtoupper(substr($student->first_name,0,1)) }}{{ strtoupper(substr($student->last_name,0,1)) }}
                </div>
                <h5 class="fw-bold mb-1">{{ $student->full_name }}</h5>
                <span class="badge bg-primary mb-3">{{ $student->class }}</span>
                <table class="table table-sm text-start">
                    <tr><td class="text-muted">Admission No.</td><td><strong>{{ $student->admission_number }}</strong></td></tr>
                    <tr><td class="text-muted">Username</td><td><code>{{ $student->username }}</code></td></tr>
                    <tr><td class="text-muted">Email</td><td>{{ $student->email }}</td></tr>
                    <tr><td class="text-muted">Gender</td><td>{{ $student->gender ?? '—' }}</td></tr>
                    <tr><td class="text-muted">DOB</td><td>{{ $student->date_of_birth ?? '—' }}</td></tr>
                    <tr><td class="text-muted">Phone</td><td>{{ $student->phone ?? '—' }}</td></tr>
                    <tr><td class="text-muted">Parent</td><td>{{ $student->parent_name ?? '—' }}</td></tr>
                    <tr><td class="text-muted">Parent Ph.</td><td>{{ $student->parent_phone ?? '—' }}</td></tr>
                </table>
                <a href="{{ route('students.edit', $student) }}" class="btn btn-primary w-100">
                    <i class="fas fa-pen me-2"></i>Edit Student
                </a>
            </div>
        </div>
    </div>

    {{-- Marks by Term --}}
    <div class="col-md-8">
        @forelse($marksByTerm as $termLabel => $marks)
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between">
                <span><i class="fas fa-layer-group me-2 text-primary"></i>{{ $termLabel }}</span>
                <span class="badge bg-light text-dark">
                    Avg: {{ round($marks->avg('marks_obtained'), 1) }}%
                </span>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr><th>Subject</th><th>Marks</th><th>%</th><th>Grade</th><th>Remarks</th></tr>
                    </thead>
                    <tbody>
                        @foreach($marks as $mark)
                        <tr>
                            <td>{{ $mark->subject->name }}</td>
                            <td>{{ $mark->marks_obtained }}/{{ $mark->total_marks }}</td>
                            <td>{{ $mark->percentage }}%</td>
                            <td>
                                @php
                                    $colors = ['A'=>'success','B'=>'primary','C'=>'info','D'=>'warning','F'=>'danger'];
                                    $color = $colors[$mark->grade] ?? 'secondary';
                                @endphp
                                <span class="badge bg-{{ $color }}">{{ $mark->grade }}</span>
                            </td>
                            <td class="text-muted small">{{ $mark->remarks ?? '—' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @empty
        <div class="card">
            <div class="card-body text-center py-5 text-muted">
                <i class="fas fa-file-circle-xmark fa-2x mb-2 d-block opacity-25"></i>
                No marks entered yet for this student.
                <div class="mt-2">
                    <a href="{{ route('marks.create') }}" class="btn btn-sm btn-primary">Enter Marks</a>
                </div>
            </div>
        </div>
        @endforelse
    </div>
</div>
@endsection