@extends('layouts.app')
@section('title', 'Students')
@section('page-title', 'Students')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0 fw-bold">All Students</h5>
    <a href="{{ route('students.create') }}" class="btn btn-primary">
        <i class="fas fa-user-plus me-2"></i>Register Student
    </a>
</div>

{{-- Search / Filter --}}
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('students.index') }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small fw-semibold mb-1">Search</label>
                <input type="text" name="search" class="form-control"
                    placeholder="Name, admission no, email..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Filter by Class</label>
                <select name="class" class="form-select">
                    <option value="">All Classes</option>
                    @foreach($classes as $class)
                        <option value="{{ $class }}" {{ request('class') == $class ? 'selected' : '' }}>
                            {{ $class }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search me-1"></i>Search
                </button>
            </div>
            <div class="col-md-2">
                <a href="{{ route('students.index') }}" class="btn btn-outline-secondary w-100">Clear</a>
            </div>
        </form>
    </div>
</div>

{{-- Table --}}
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Admission No.</th>
                    <th>Full Name</th>
                    <th>Class</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $i => $student)
                <tr>
                    <td class="text-muted small">{{ $students->firstItem() + $i }}</td>
                    <td><span class="badge bg-light text-dark border">{{ $student->admission_number }}</span></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="avatar" style="width:34px;height:34px;border-radius:50%;background:#dbeafe;display:flex;align-items:center;justify-content:center;font-weight:700;color:#1a2f4e;font-size:0.8rem;">
                                {{ strtoupper(substr($student->first_name,0,1)) }}{{ strtoupper(substr($student->last_name,0,1)) }}
                            </div>
                            {{ $student->full_name }}
                        </div>
                    </td>
                    <td>{{ $student->class }}</td>
                    <td><code>{{ $student->username }}</code></td>
                    <td class="text-muted">{{ $student->email }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-outline-info" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="fas fa-pen"></i>
                            </a>
                            <form method="POST" action="{{ route('students.destroy', $student) }}"
                                  onsubmit="return confirm('Delete this student? This will also delete all their marks.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <i class="fas fa-users fa-2x mb-2 d-block opacity-25"></i>
                        No students found.
                        <a href="{{ route('students.create') }}">Register one now</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($students->hasPages())
    <div class="card-footer bg-white">
        {{ $students->links() }}
    </div>
    @endif
</div>
@endsection