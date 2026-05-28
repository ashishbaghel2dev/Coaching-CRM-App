@extends('admin.layouts.app')

@section('title', 'Monthly Attendance Report')

@section('content')
<div class="section-heading">
    <h4>Monthly Attendance Report</h4>
    <div class="filter-btn">
        <a href="{{ route('attendance.create') }}" class="fee-btn text-decoration-none">
            <i class="fa-solid fa-plus"></i> Add / Update Attendance
        </a>
    </div>
</div>

<form method="GET" action="{{ route('attendance.monthly-report') }}" class="row g-2 align-items-end mb-3">
    <div class="col-md-2">
        <label class="form-label">Month</label>
        <input type="month" name="month" class="form-control" value="{{ $selectedMonth }}">
    </div>
    <div class="col-md-3">
        <label class="form-label">Class</label>
        <select name="class_id" class="form-select">
            <option value="">All Classes</option>
            @foreach($classes as $class)
                <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Student</label>
        <select name="student_id" class="form-select">
            <option value="">All Students</option>
            @foreach($filterStudents as $student)
                <option value="{{ $student->id }}" {{ request('student_id') == $student->id ? 'selected' : '' }}>
                    {{ $student->full_name }}{{ $student->admission_number ? ' | '.$student->admission_number : '' }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <button class="fee-btn">Filter</button>
        <a href="{{ route('attendance.monthly-report') }}" class="login-detail-btn">Reset</a>
        <a href="{{ route('attendance.index', request()->only(['month', 'class_id'])) }}" class="login-detail-btn">List View</a>
    </div>
</form>

<div class="d-flex flex-wrap gap-2 mb-3">
    <span class="badge bg-success">P = Present</span>
    <span class="badge bg-danger">A = Absent</span>
    <span class="badge bg-warning text-dark">L = Leave</span>
    <span class="badge bg-secondary">- = Not Marked</span>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-bordered table-sm align-middle mb-0 monthly-attendance-table">
            <thead class="table-light">
                <tr>
                    <th class="sticky-col text-center">Sr.</th>
                    <th class="sticky-col-2">Name</th>
                    <th>Class</th>
                    @foreach($days as $day)
                        <th class="text-center">
                            {{ $day->format('j M') }}
                            <div class="text-muted small">{{ $day->format('D') }}</div>
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                    <tr>
                        <td class="sticky-col text-center">{{ $loop->iteration }}</td>
                        <td class="sticky-col-2">
                            {{ $student->full_name }}
                            <div class="text-muted small">{{ $student->admission_number ?? '-' }}</div>
                        </td>
                        <td>{{ $student->class->name ?? '-' }}</td>
                        @foreach($days as $day)
                            @php
                                $status = optional(optional($attendanceRecords->get($student->id))->get($day->toDateString()))->status;
                            @endphp
                            <td class="text-center">
                                @if($status === 'p')
                                    <span class="badge bg-success">P</span>
                                @elseif($status === 'a')
                                    <span class="badge bg-danger">A</span>
                                @elseif($status === 'l')
                                    <span class="badge bg-warning text-dark">L</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $days->count() + 3 }}" class="text-center text-muted py-4">
                            No students found for selected filters
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
    .monthly-attendance-table th,
    .monthly-attendance-table td {
        white-space: nowrap;
    }

    .monthly-attendance-table .sticky-col,
    .monthly-attendance-table .sticky-col-2 {
        position: sticky;
        z-index: 2;
        background: #fff;
    }

    .monthly-attendance-table thead .sticky-col,
    .monthly-attendance-table thead .sticky-col-2 {
        background: var(--bs-table-bg);
        z-index: 3;
    }

    .monthly-attendance-table .sticky-col {
        left: 0;
        min-width: 54px;
    }

    .monthly-attendance-table .sticky-col-2 {
        left: 54px;
        min-width: 190px;
        box-shadow: 1px 0 0 #dee2e6;
    }
</style>
@endsection
