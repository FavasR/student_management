@extends('layouts.app')
@section('title','Terms') @section('page-title','Terms')
@section('content')
<div class="d-flex justify-content-between mb-4">
    <h5 class="fw-bold">Terms</h5>
    <a href="{{ route('terms.create') }}" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Add Term</a>
</div>
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Term</th><th>Academic Year</th><th>Start Date</th><th>End Date</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($terms as $term)
                <tr>
                    <td><strong>{{ $term->name }}</strong></td>
                    <td>{{ $term->academicYear->name }}</td>
                    <td>{{ $term->start_date ?? '—' }}</td>
                    <td>{{ $term->end_date ?? '—' }}</td>
                    <td>
                        @if($term->is_current)
                            <span class="badge bg-success">Current</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <form method="POST" action="{{ route('terms.destroy', $term) }}" style="display:inline" onsubmit="return confirm('Delete?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">No terms yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection