@extends('layouts.app')
@section('title', 'Enter Marks')
@section('page-title', 'Enter Marks')

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('marks.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="fas fa-arrow-left"></i>
    </a>
    <h5 class="mb-0 fw-bold">Enter Student Marks</h5>
</div>

<form method="POST" action="{{ route('marks.store') }}">
    @csrf
    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-filter me-2"></i>Select Student & Term</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Student <span class="text-danger">*</span></label>
                    <select name="student_id" class="form-select" required>
                        <option value="">-- Select Student --</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                {{ $student->full_name }} ({{ $student->admission_number }}) — {{ $student->class }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Academic Year <span class="text-danger">*</span></label>
                    <select class="form-select" id="yearSelect">
                        <option value="">-- Select Year --</option>
                        @foreach($academicYears as $year)
                            <option value="{{ $year->id }}">{{ $year->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Term <span class="text-danger">*</span></label>
                    <select name="term_id" class="form-select" id="termSelect" required>
                        <option value="">-- Select Term --</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><i class="fas fa-pen-to-square me-2"></i>Marks Entry</div>
        <div class="card-body p-0">
            <table class="table table-bordered mb-0">
                <thead class="table-dark">
                    <tr>
                        <th width="40%">Subject</th>
                        <th width="20%">Marks Obtained <small class="fw-normal">(out of 100)</small></th>
                        <th>Remarks <small class="fw-normal">(optional)</small></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($subjects as $i => $subject)
                    <tr>
                        <td class="align-middle">
                            <strong>{{ $subject->name }}</strong>
                            <span class="badge bg-light text-dark ms-2">{{ $subject->code }}</span>
                            <input type="hidden" name="marks[{{ $i }}][subject_id]" value="{{ $subject->id }}">
                        </td>
                        <td>
                            <input type="number"
                                name="marks[{{ $i }}][marks_obtained]"
                                class="form-control text-center"
                                min="0" max="100" step="0.5"
                                value="{{ old("marks.$i.marks_obtained") }}"
                                placeholder="0 – 100"
                                required>
                        </td>
                        <td>
                            <input type="text"
                                name="marks[{{ $i }}][remarks]"
                                class="form-control"
                                placeholder="e.g. Needs improvement"
                                value="{{ old("marks.$i.remarks") }}">
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white d-flex gap-2">
            <button type="submit" class="btn btn-primary px-5">
                <i class="fas fa-save me-2"></i>Save Marks
            </button>
            <a href="{{ route('marks.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
const termsData = @json($academicYears->keyBy('id')->map(fn($y) => $y->terms));

document.getElementById('yearSelect').addEventListener('change', function () {
    const termSelect = document.getElementById('termSelect');
    termSelect.innerHTML = '<option value="">-- Select Term --</option>';
    const terms = termsData[this.value] || [];
    terms.forEach(term => {
        const opt = document.createElement('option');
        opt.value = term.id;
        opt.textContent = term.name + (term.is_current ? ' (Current)' : '');
        termSelect.appendChild(opt);
    });
});
</script>
@endpush