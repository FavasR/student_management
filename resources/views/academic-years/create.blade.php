@extends('layouts.app')
@section('title','Add Academic Year') @section('page-title','Add Academic Year')
@section('content')
<div class="col-md-5">
    <div class="card">
        <div class="card-header">Add Academic Year</div>
        <div class="card-body">
            <form method="POST" action="{{ route('academic-years.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Year Name *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="e.g. 2024-2025">
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" name="is_current" value="1" class="form-check-input" id="isCurrent">
                    <label class="form-check-label" for="isCurrent">Set as Current Academic Year</label>
                </div>
                <button type="submit" class="btn btn-primary">Save</button>
                <a href="{{ route('academic-years.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection