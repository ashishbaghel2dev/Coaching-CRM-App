@extends('teacher.layouts.app')

@section('title', 'Teacher Students')

@section('content')
<div class="container-fluid">
    <div class="section-heading">
        <h4>Student Directory</h4>
        <div class="filter-btn">
            <a href="{{ route('teacher.attendance.mark') }}" class="fee-btn text-decoration-none">
                <i class="fa-solid fa-calendar-check"></i> Attendance
            </a>
        </div>
    </div>

    <form method="GET" action="{{ route('teacher.students') }}" class="row g-2 align-items-end mb-3">
        <div class="col-md-4">
            <label class="form-label">Search</label>
            <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Name / admission no / student id">
        </div>
        @if(($teacher->teacher_type ?? 'coaching') === 'coaching')
            <div class="col-md-3">
                <label class="form-label">Assigned Class</label>
                <select name="class_id" class="form-select">
                    <option value="">All Assigned Classes</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
        @endif
        <div class="col-md-2">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="">All</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        @if($teacher->can_view_pending_fees)
            <div class="col-md-2">
                <label class="form-label">Fees</label>
                <select name="fee_status" class="form-select">
                    <option value="">All</option>
                    <option value="pending" {{ request('fee_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                </select>
            </div>
        @endif
        <div class="col-md-1">
            <button class="fee-btn">Apply</button>
            <a href="{{ route('teacher.students') }}" class="login-detail-btn">Reset</a>
        </div>
    </form>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Student</th>
                        <th>Admission No</th>
                        <th>Class / Course</th>
                        @if($teacher->can_view_pending_fees)
                            <th>Pending Fees</th>
                        @endif
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                        <tr>
                            <td>
                                <div class="avatar-header">
                                    <div class="avatar">
                                        <img src="{{ $student->image ? asset($student->image) : asset('images/user.png') }}" alt="Student Avatar" class="profile-img">
                                    </div>
                                    <div>
                                        <div class="fw-semibold">{{ $student->first_name }} {{ $student->last_name }}</div>
                                        <small class="text-muted">{{ $student->student_id }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $student->admission_number }}</td>
                            <td>
                                @if(($student->program_type ?? 'coaching') === 'computer')
                                    {{ $student->course_name ?? 'Computer Course' }}{{ $student->course_duration ? ' | '.$student->course_duration : '' }}
                                @else
                                    {{ $student->class->name ?? '-' }}
                                @endif
                            </td>
                            @if($teacher->can_view_pending_fees)
                                <td>₹{{ number_format($student->pending_fees_sum ?? 0, 0) }}</td>
                            @endif
                            <td><span class="badge bg-{{ $student->status === 'active' ? 'success' : 'danger' }}">{{ ucfirst($student->status) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">No students found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $students->links() }}</div>
</div>
@endsection
