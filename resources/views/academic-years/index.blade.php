@extends('layouts.app')
@section('title','Academic Years') @section('page-title','Academic Years')
@section('content')
<div class="d-flex justify-content-between mb-4">
    <h5 class="fw-bold">Academic Years</h5>
    <a href="{{ route('academic-years.create') }}" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Add Year</a>
</div>
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Year</th><th>Terms</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($years as $year)
                <tr>
                    <td><strong>{{ $year->name }}</strong></td>
                    <td>{{ $year->terms_count }} term(s)</td>
                    <td>
                        @if($year->is_current)
                            <span class="badge bg-success">Current</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <form method="POST" action="{{ route('academic-years.destroy', $year) }}" style="display:inline" onsubmit="return confirm('Delete?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center py-4 text-muted">No academic years added yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection