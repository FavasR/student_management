@extends('layouts.app')
@section('title','Add Term') @section('page-title','Add Term')
@section('content')
<div class="col-md-6">
    <div class="card">
        <div class="card-header">Add New Term</div>
        <div class="card-body">
            <form method="POST" action="{{ route('terms.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Academic Year *</label>
                    <select name="academic_year_id" class="form-select" required>
                        <option value="">-- Select Year --</option>
                        @foreach($academicYears as $year)
                            <option value="{{ $year->id }}">{{ $year->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Term Name *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="e.g. Term 1">
                </div>
                <div class="row g-3 mb-3">
                    <div class="col">
                        <label class="form-label fw-semibold">Start Date</label>
                        <input type="date" name="start_date" class="form-control" value="{{ old('start_date') }}">
                    </div>
                    <div class="col">
                        <label class="form-label fw-semibold">End Date</label>
                        <input type="date" name="end_date" class="form-control" value="{{ old('end_date') }}">
                    </div>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" name="is_current" value="1" class="form-check-input" id="isCurrent">
                    <label class="form-check-label" for="isCurrent">Set as Current Term</label>
                </div>
                <button type="submit" class="btn btn-primary">Save Term</button>
                <a href="{{ route('terms.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection