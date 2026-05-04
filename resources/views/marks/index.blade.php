@extends('layouts.app')
@section('title', 'View Report Cards')
@section('page-title', 'Report Cards')

@section('content')
<h5 class="fw-bold mb-4">View Student Report Card</h5>

<div class="card">
    <div class="card-header"><i class="fas fa-search me-2"></i>Select Student & Term</div>
    <div class="card-body">
        <form method="GET" action="{{ route('marks.report') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Student</label>
                <select name="student_id" class="form-select" required>
                    <option value="">-- Select Student --</option>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}">
                            {{ $student->full_name }} ({{ $student->admission_number }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Academic Year</label>
                <select class="form-select" id="yearSelect2">
                    <option value="">-- Select Year --</option>
                    @foreach($academicYears as $year)
                        <option value="{{ $year->id }}">{{ $year->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Term</label>
                <select name="term_id" class="form-select" id="termSelect2" required>
                    <option value="">-- Select Term --</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-file-lines me-1"></i>View Report
                </button>
            </div>
        </form>
    </div>
</div>

<div class="mt-4 text-center text-muted">
    <i class="fas fa-file-circle-question fa-3x mb-3 d-block opacity-25"></i>
    Select a student and term above to view the report card.
</div>
@endsection

@push('scripts')
<script>
const termsData2 = @json($academicYears->keyBy('id')->map(fn($y) => $y->terms));

document.getElementById('yearSelect2').addEventListener('change', function () {
    const termSelect = document.getElementById('termSelect2');
    termSelect.innerHTML = '<option value="">-- Select Term --</option>';
    const terms = termsData2[this.value] || [];
    terms.forEach(term => {
        const opt = document.createElement('option');
        opt.value = term.id;
        opt.textContent = term.name;
        termSelect.appendChild(opt);
    });
});
</script>
@endpush