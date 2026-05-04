@extends('layouts.app')
@section('title','Add Subject') @section('page-title','Add Subject')
@section('content')
<div class="col-md-5">
    <div class="card">
        <div class="card-header">Add New Subject</div>
        <div class="card-body">
            <form method="POST" action="{{ route('subjects.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Subject Name *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="e.g. Mathematics">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Subject Code *</label>
                    <input type="text" name="code" class="form-control" value="{{ old('code') }}" required placeholder="e.g. MATH101">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">For Class (optional)</label>
                    <input type="text" name="class" class="form-control" value="{{ old('class') }}" placeholder="Leave blank for all classes">
                </div>
                <button type="submit" class="btn btn-primary">Save Subject</button>
                <a href="{{ route('subjects.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection