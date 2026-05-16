@extends('teacher.layouts.app')

@section('title', 'Attendance Report')

@section('content')
<div class="container-fluid">
    <div class="student-detail-header">
        <div>
            <h4>Attendance Report</h4>
            <p class="breadcrum">Teacher / Attendance / Report</p>
        </div>
        @if($teacher->can_mark_attendance)
            <a href="{{ route('teacher.attendance.mark') }}" class="fee-btn">
                <i class="fa-solid fa-calendar-check"></i> Add / Update Attendance
            </a>
        @endif
    </div>

    <form method="GET" action="{{ route('teacher.attendance') }}" class="row g-2 align-items-end mb-3">
        <div class="col-md-2">
            <label class="form-label">Date</label>
            <input type="date" name="date" value="{{ request('date') }}" class="form-control">
        </div>
        <div class="col-md-2">
            <label class="form-label">Month</label>
            <input type="month" name="month" value="{{ request('month') }}" class="form-control">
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
                <option value="p" {{ request('status') == 'p' ? 'selected' : '' }}>Present</option>
                <option value="a" {{ request('status') == 'a' ? 'selected' : '' }}>Absent</option>
                <option value="l" {{ request('status') == 'l' ? 'selected' : '' }}>Leave</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Search</label>
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Name / admission">
        </div>
        <div class="col-md-2">
            <button class="fee-btn">Filter</button>
            <a href="{{ route('teacher.attendance') }}" class="login-detail-btn">Reset</a>
        </div>
    </form>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Student</th>
                        <th>Class / Course</th>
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
                            <td>
                                @if(($attendance->student->program_type ?? 'coaching') === 'computer')
                                    {{ $attendance->student->course_name ?? 'Computer Course' }}{{ $attendance->student->course_duration ? ' | '.$attendance->student->course_duration : '' }}
                                @else
                                    {{ $attendance->student->class->name ?? '-' }}
                                @endif
                            </td>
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
                        <tr><td colspan="4" class="text-center text-muted py-4">No attendance records found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $attendances->links() }}</div>
</div>
@endsection
