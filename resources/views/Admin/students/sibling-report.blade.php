@extends('admin.layouts.app')

@section('title', 'Sibling Student Details')

@section('content')
<div class="section-heading">
    <h4>Sibling Student Details</h4>
    <div class="filter-btn">
        <a href="{{ route('students.create') }}" class="fee-btn text-decoration-none" data-bs-toggle="tooltip" title="Add Student">
            <i class="fa-solid fa-user-plus"></i>
        </a>
    </div>
</div>

<form method="GET" action="{{ route('students.sibling-report') }}" class="row g-2 align-items-end mb-3">
    <div class="col-md-2">
        <label class="form-label">Program</label>
        <select name="program_type" class="form-select">
            <option value="">All Programs</option>
            <option value="coaching" {{ request('program_type') === 'coaching' ? 'selected' : '' }}>Coaching</option>
            <option value="computer" {{ request('program_type') === 'computer' ? 'selected' : '' }}>Computer</option>
        </select>
    </div>
    <div class="col-md-2">
        <label class="form-label">Class</label>
        <select name="class_id" class="form-select">
            <option value="">All Classes</option>
            @foreach($classes as $class)
                <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <label class="form-label">Course</label>
        <select name="course_name" class="form-select">
            <option value="">All Courses</option>
            @foreach($courses as $course)
                <option value="{{ $course }}" {{ request('course_name') == $course ? 'selected' : '' }}>{{ $course }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
            <option value="">All Status</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Search</label>
        <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Student / admission / parent / phone">
    </div>
    <div class="col-md-1">
        <button class="fee-btn w-100">Filter</button>
    </div>
    <div class="col-md-2">
        <a href="{{ route('students.sibling-report') }}" class="login-detail-btn d-inline-block text-decoration-none">Reset</a>
    </div>
</form>

<div class="row g-3 mb-3">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3">
            <span class="text-muted small">Sibling Families</span>
            <strong>{{ number_format($summary['families']) }}</strong>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3">
            <span class="text-muted small">Linked Students</span>
            <strong>{{ number_format($summary['students']) }}</strong>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3">
            <span class="text-muted small">Active Students</span>
            <strong>{{ number_format($summary['active_students']) }}</strong>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3">
            <span class="text-muted small">Pending Fees</span>
            <strong>₹{{ number_format($summary['fee_pending'], 0) }}</strong>
        </div>
    </div>
</div>

@forelse($siblingGroups as $family)
    <div class="card shadow-sm border-0 mb-3 sibling-family-card">
        <div class="card-header bg-white d-flex flex-wrap justify-content-between gap-2">
            <div>
                <strong>{{ $family['father_name'] }}</strong>
                <div class="text-muted small">
                    {{ $family['students_count'] }} students | {{ $family['programs'] ?: 'Program not assigned' }} | Father Phone: {{ $family['father_number'] }}
                </div>
                <div class="text-muted small">Mother: {{ $family['mother_name'] }}</div>
            </div>
            <div class="text-end">
                <span class="badge bg-success">{{ $family['active_students'] }} Active</span>
                <div class="text-muted small mt-1">Family ID: {{ $family['group_id'] }}</div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-sm align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Student</th>
                        <th>Program</th>
                        <th>Class / Course</th>
                        <th>Admission</th>
                        <th>Contact</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($family['students'] as $student)
                        <tr>
                            <td>
                                <strong>{{ $student->full_name }}</strong>
                                <div class="text-muted small">{{ $student->student_id ?? '-' }}</div>
                            </td>
                            <td class="text-capitalize">{{ $student->program_type ?? '-' }}</td>
                            <td>
                                @if(($student->program_type ?? 'coaching') === 'computer')
                                    {{ $student->course_name ?? '-' }}
                                    <div class="text-muted small">{{ $student->course_duration ?? '-' }}</div>
                                @else
                                    {{ $student->class->name ?? 'Not Assigned' }}
                                @endif
                            </td>
                            <td>{{ $student->admission_number ?? '-' }}</td>
                            <td>
                                {{ $student->contact_number ?? '-' }}
                                <div class="text-muted small">{{ $student->email ?? '-' }}</div>
                            </td>
                            <td>
                                <span class="badge bg-{{ $student->status === 'active' ? 'success' : 'danger' }}">
                                    {{ ucfirst($student->status ?? 'active') }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('students.show', $student->id) }}" class="login-detail-btn text-decoration-none">View</a>
                                <a href="{{ route('students.edit', $student->id) }}" class="login-detail-btn text-decoration-none">Edit</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="card-footer bg-white d-flex flex-wrap gap-3">
            <span>Total Fees: <strong>₹{{ number_format($family['fee_total'], 0) }}</strong></span>
            <span>Paid Fees: <strong>₹{{ number_format($family['fee_paid'], 0) }}</strong></span>
            <span>Pending Fees: <strong>₹{{ number_format($family['fee_pending'], 0) }}</strong></span>
        </div>
    </div>
@empty
    <div class="alert alert-warning text-center">No sibling groups found for selected filters</div>
@endforelse
@endsection
