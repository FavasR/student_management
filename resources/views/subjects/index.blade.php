@extends('layouts.app')
@section('title','Subjects') @section('page-title','Subjects')
@section('content')
<div class="d-flex justify-content-between mb-4">
    <h5 class="fw-bold">Subjects</h5>
    <a href="{{ route('subjects.create') }}" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Add Subject</a>
</div>
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>#</th><th>Name</th><th>Code</th><th>Class</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($subjects as $i => $subject)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td><strong>{{ $subject->name }}</strong></td>
                    <td><code>{{ $subject->code }}</code></td>
                    <td>{{ $subject->class ?? 'All' }}</td>
                    <td>
                        <a href="{{ route('subjects.edit', $subject) }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-pen"></i>
                        </a>
                        <form method="POST" action="{{ route('subjects.destroy', $subject) }}" style="display:inline" onsubmit="return confirm('Delete this subject?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-4 text-muted">No subjects yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection