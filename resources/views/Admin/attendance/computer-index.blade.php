@extends('admin.layouts.app')

@section('title', 'Computer Attendance')

@section('content')
<div class="section-heading">
    <h4>Computer Attendance Report</h4>
    <div class="filter-btn">
        <a href="{{ route('attendance.computer.create') }}" class="fee-btn text-decoration-none">
            <i class="fa-solid fa-plus"></i> Add / Update Computer Attendance
        </a>
    </div>
</div>

<form method="GET" action="{{ route('attendance.computer.index') }}" class="row g-2 align-items-end mb-3">
    <div class="col-md-2">
        <label class="form-label">Date</label>
        <input type="date" name="date" class="form-control" value="{{ request('date') }}">
    </div>
    <div class="col-md-2">
        <label class="form-label">Month</label>
        <input type="month" name="month" class="form-control" value="{{ request('month') }}">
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
            <option value="">All</option>
            <option value="p" {{ request('status') == 'p' ? 'selected' : '' }}>Present</option>
            <option value="a" {{ request('status') == 'a' ? 'selected' : '' }}>Absent</option>
            <option value="l" {{ request('status') == 'l' ? 'selected' : '' }}>Leave</option>
        </select>
    </div>
    <div class="col-md-2">
        <label class="form-label">Search</label>
        <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Name / admission">
    </div>
    <div class="col-md-3">
        <button class="fee-btn">Filter</button>
        <a href="{{ route('attendance.computer.index') }}" class="login-detail-btn">Reset</a>
    </div>
</form>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Student</th>
                    <th>Course</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $attendance)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($attendance->date)->format('d M Y') }}</td>
                        <td>
                            {{ $attendance->student->first_name ?? '' }} {{ $attendance->student->last_name ?? '' }}
                            <div class="text-muted small">{{ $attendance->student->admission_number ?? '-' }}</div>
                        </td>
                        <td>{{ $attendance->student->course_name ?? 'Computer Course' }}{{ $attendance->student->course_duration ? ' | '.$attendance->student->course_duration : '' }}</td>
                        <td>
                            @if($attendance->status === 'p')
                                <span class="badge bg-success">Present</span>
                            @elseif($attendance->status === 'a')
                                <span class="badge bg-danger">Absent</span>
                            @else
                                <span class="badge bg-warning text-dark">Leave</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">No computer attendance records found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $attendances->links() }}</div>
@endsection
