@extends('layouts.app')
@section('title', 'Report Card')
@section('page-title', 'Report Card')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center gap-3">
        <a href="{{ route('marks.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h5 class="mb-0 fw-bold">Report Card</h5>
    </div>
    <button onclick="window.print()" class="btn btn-outline-primary">
        <i class="fas fa-print me-2"></i>Print Report
    </button>
</div>

<div class="card" id="report-card">
    <div class="card-body">
        {{-- Header --}}
        <div class="text-center border-bottom pb-4 mb-4">
            <h4 class="fw-bold" style="color:#1a2f4e;">🎓 School Management System</h4>
            <h5 class="text-muted">Student Report Card</h5>
            <p class="mb-0 fw-semibold text-primary">
                {{ $term->name }} — {{ $term->academicYear->name }}
            </p>
        </div>

        {{-- Student Info --}}
        <div class="row mb-4">
            <div class="col-md-6">
                <table class="table table-sm">
                    <tr><td class="text-muted" width="40%">Student Name</td><td><strong>{{ $student->full_name }}</strong></td></tr>
                    <tr><td class="text-muted">Admission No.</td><td>{{ $student->admission_number }}</td></tr>
                    <tr><td class="text-muted">Class</td><td>{{ $student->class }}</td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-sm">
                    <tr><td class="text-muted" width="40%">Term</td><td>{{ $term->name }}</td></tr>
                    <tr><td class="text-muted">Academic Year</td><td>{{ $term->academicYear->name }}</td></tr>
                    <tr><td class="text-muted">No. of Subjects</td><td>{{ $marks->count() }}</td></tr>
                </table>
            </div>
        </div>

        {{-- Marks Table --}}
        <table class="table table-bordered">
            <thead style="background:#1a2f4e; color:#fff;">
                <tr>
                    <th>#</th>
                    <th>Subject</th>
                    <th class="text-center">Marks Obtained</th>
                    <th class="text-center">Total Marks</th>
                    <th class="text-center">Percentage</th>
                    <th class="text-center">Grade</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                @foreach($marks as $i => $mark)
                @php
                    $colors = ['A'=>'success','B'=>'primary','C'=>'info','D'=>'warning','F'=>'danger'];
                    $color = $colors[$mark->grade] ?? 'secondary';
                @endphp
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td><strong>{{ $mark->subject->name }}</strong></td>
                    <td class="text-center">{{ $mark->marks_obtained }}</td>
                    <td class="text-center">{{ $mark->total_marks }}</td>
                    <td class="text-center">{{ $mark->percentage }}%</td>
                    <td class="text-center">
                        <span class="badge bg-{{ $color }}">{{ $mark->grade }}</span>
                    </td>
                    <td class="text-muted small">{{ $mark->remarks ?? '—' }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot class="table-light fw-bold">
                <tr>
                    <td colspan="2">TOTAL</td>
                    <td class="text-center">{{ $totalObtained }}</td>
                    <td class="text-center">{{ $totalPossible }}</td>
                    <td class="text-center">{{ $average }}%</td>
                    <td class="text-center">
                        @php $oc = $colors[$overallGrade] ?? 'secondary'; @endphp
                        <span class="badge bg-{{ $oc }} fs-6">{{ $overallGrade }}</span>
                    </td>
                    <td></td>
                </tr>
            </tfoot>
        </table>

        {{-- Summary Box --}}
        <div class="row mt-3">
            <div class="col-md-4">
                <div class="p-3 rounded text-center" style="background:#f0f9ff; border:1px solid #bae6fd;">
                    <div class="text-muted small">Total Marks Obtained</div>
                    <div class="fw-bold fs-4" style="color:#0369a1;">{{ $totalObtained }} / {{ $totalPossible }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 rounded text-center" style="background:#f0fdf4; border:1px solid #bbf7d0;">
                    <div class="text-muted small">Average Percentage</div>
                    <div class="fw-bold fs-4" style="color:#15803d;">{{ $average }}%</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 rounded text-center" style="background:#fefce8; border:1px solid #fde68a;">
                    <div class="text-muted small">Overall Grade</div>
                    <div class="fw-bold fs-4" style="color:#92400e;">{{ $overallGrade }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .sidebar, .topbar, .btn, .alert { display: none !important; }
    .main-wrapper { margin-left: 0 !important; }
    .page-content { padding: 0 !important; }
}
</style>
@endsection