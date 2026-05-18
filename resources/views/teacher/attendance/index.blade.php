@extends('teacher.layouts.app')

@section('title', 'Attendance Report')

@section('content')
<section class="teacher-attendance-page">
    <div class="teacher-attendance-hero">
        <div>
            <span class="teacher-kicker">Attendance Report</span>
            <h1>Day Wise Attendance</h1>
            <p>Search by student, class, date, month, or attendance status.</p>
        </div>
        @if($teacher->can_mark_attendance)
            <a href="{{ route('teacher.attendance.mark') }}" class="teacher-action primary">
                <i class="fa-solid fa-calendar-check"></i>
                <span>Add Today</span>
            </a>
        @endif
    </div>

    <form method="GET" action="{{ route('teacher.attendance') }}" class="teacher-filter-panel">
        <div class="teacher-filter-title">
            <div>
                <h2>Filters</h2>
                <p>Use date for one day or month for a wider report.</p>
            </div>
            <a href="{{ route('teacher.attendance') }}" class="teacher-action">
                <i class="fa-solid fa-rotate-left"></i>
                <span>Reset</span>
            </a>
        </div>

        <div class="teacher-filter-grid report">
            <label>
                <span>Date</span>
                <input type="date" name="date" value="{{ request('date') }}" class="form-control">
            </label>
            <label>
                <span>Month</span>
                <input type="month" name="month" value="{{ request('month') }}" class="form-control">
            </label>
            @if(($teacher->teacher_type ?? 'coaching') === 'coaching')
                <label>
                    <span>Assigned Class</span>
                    <select name="class_id" class="form-select">
                        <option value="">All Assigned Classes</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                        @endforeach
                    </select>
                </label>
            @endif
            <label>
                <span>Status</span>
                <select name="status" class="form-select">
                    <option value="">All</option>
                    <option value="p" {{ request('status') == 'p' ? 'selected' : '' }}>Present</option>
                    <option value="a" {{ request('status') == 'a' ? 'selected' : '' }}>Absent</option>
                    <option value="l" {{ request('status') == 'l' ? 'selected' : '' }}>Leave</option>
                </select>
            </label>
            <label>
                <span>Search</span>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Name / admission">
            </label>
            <div class="teacher-filter-actions">
                <button class="teacher-action primary" type="submit">
                    <i class="fa-solid fa-filter"></i>
                    <span>Filter</span>
                </button>
            </div>
        </div>
    </form>

    <div class="teacher-panel">
        <div class="teacher-panel-head">
            <div>
                <h2>Attendance Entries</h2>
                <p>{{ $attendances->total() }} records found</p>
            </div>
        </div>

        <div class="teacher-report-list">
            @forelse($attendances as $attendance)
                @php
                    $statusLabel = ['p' => 'Present', 'a' => 'Absent', 'l' => 'Leave'][$attendance->status] ?? 'Unknown';
                    $statusClass = ['p' => 'present', 'a' => 'absent', 'l' => 'leave'][$attendance->status] ?? '';
                @endphp
                <div class="teacher-report-item">
                    <div class="teacher-report-date">
                        <strong>{{ \Carbon\Carbon::parse($attendance->date)->format('d') }}</strong>
                        <span>{{ \Carbon\Carbon::parse($attendance->date)->format('M') }}</span>
                    </div>
                    <div class="teacher-report-main">
                        <strong>{{ $attendance->student->first_name ?? '' }} {{ $attendance->student->last_name ?? '' }}</strong>
                        <span>{{ $attendance->student->admission_number ?? '-' }}</span>
                        <em>
                            @if(($attendance->student->program_type ?? 'coaching') === 'computer')
                                {{ $attendance->student->course_name ?? 'Computer Course' }}{{ $attendance->student->course_duration ? ' | '.$attendance->student->course_duration : '' }}
                            @else
                                {{ $attendance->student->class->name ?? '-' }}
                            @endif
                        </em>
                    </div>
                    <span class="teacher-status-badge {{ $statusClass }}">{{ $statusLabel }}</span>
                </div>
            @empty
                <div class="teacher-empty">No attendance records found.</div>
            @endforelse
        </div>
    </div>

    <div class="teacher-pagination">{{ $attendances->links() }}</div>
</section>
@endsection
