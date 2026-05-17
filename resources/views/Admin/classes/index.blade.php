@extends('admin.layouts.app')

@section('title', 'Manage Classes')

@section('content')
<div class="section-heading">
    <div>
        <h4>Manage Classes</h4>
        <p class="mb-0 text-muted">Add classes used in student, teacher, fees, and attendance flows.</p>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="dashboard-card mb-3">
    <form method="POST" action="{{ route('classes.store') }}" class="row g-2 align-items-end">
        @csrf
        <div class="col-md-3">
            <label class="form-label">Class Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Class 10 / Basic Batch" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">Code</label>
            <input type="text" name="code" class="form-control" value="{{ old('code') }}" placeholder="C10 / BB01">
        </div>
        <div class="col-md-3">
            <label class="form-label">Academic Year</label>
            <input type="text" name="academic_year" class="form-control" value="{{ old('academic_year', date('Y').'-'.(date('Y') + 1)) }}" required>
        </div>
        <div class="col-md-2">
            <label class="form-check">
                <input type="checkbox" name="is_active" value="1" class="form-check-input" checked>
                <span class="form-check-label">Active</span>
            </label>
        </div>
        <div class="col-md-1">
            <button class="fee-btn w-100">Add</button>
        </div>
    </form>
</div>

<div class="dashboard-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Class</th>
                    <th>Code</th>
                    <th>Academic Year</th>
                    <th>Students</th>
                    <th>Status</th>
                    <th>Update</th>
                </tr>
            </thead>
            <tbody>
                @forelse($classes as $class)
                    <tr>
                        <form method="POST" action="{{ route('classes.update', $class) }}">
                            @csrf
                            @method('PUT')
                            <td><input type="text" name="name" class="form-control form-control-sm" value="{{ $class->name }}" required></td>
                            <td><input type="text" name="code" class="form-control form-control-sm" value="{{ $class->code }}"></td>
                            <td><input type="text" name="academic_year" class="form-control form-control-sm" value="{{ $class->academic_year }}" required></td>
                            <td>{{ $class->students_count }}</td>
                            <td>
                                <label class="form-check mb-0">
                                    <input type="checkbox" name="is_active" value="1" class="form-check-input" {{ $class->is_active ? 'checked' : '' }}>
                                    <span class="form-check-label">{{ $class->is_active ? 'Active' : 'Inactive' }}</span>
                                </label>
                            </td>
                            <td><button class="fee-btn">Save</button></td>
                        </form>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No classes added yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $classes->links() }}</div>
@endsection
