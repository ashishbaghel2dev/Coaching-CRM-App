@extends('teacher.layouts.app')

@section('title', $isToday ? 'Add Today Attendance' : 'Add Attendance')

@section('content')
<section class="teacher-attendance-page">
    <div class="teacher-attendance-hero">
        <div>
            <span class="teacher-kicker">{{ $isToday ? 'Today Attendance' : 'Day Wise Attendance' }}</span>
            <h1>{{ $isToday ? 'Add Today Attendance' : 'Add Attendance for '.$selectedDay }}</h1>
            <p>{{ \Carbon\Carbon::parse($date)->format('d M Y') }} · {{ $selectedDay }}</p>
        </div>
        <div class="teacher-attendance-date">
            <strong>{{ \Carbon\Carbon::parse($date)->format('d') }}</strong>
            <span>{{ \Carbon\Carbon::parse($date)->format('M Y') }}</span>
        </div>
    </div>

    <div class="teacher-attendance-summary">
        <div><span>Students</span><strong>{{ $attendanceSummary['total'] }}</strong></div>
        <div><span>Marked</span><strong>{{ $attendanceSummary['marked'] }}</strong></div>
        <div><span>Pending</span><strong>{{ $attendanceSummary['pending'] }}</strong></div>
        <div><span>Present</span><strong>{{ $attendanceSummary['present'] }}</strong></div>
        <div><span>Absent</span><strong>{{ $attendanceSummary['absent'] }}</strong></div>
        <div><span>Leave</span><strong>{{ $attendanceSummary['leave'] }}</strong></div>
    </div>

    <form method="GET" action="{{ route('teacher.attendance.mark') }}" class="teacher-filter-panel">
        <div class="teacher-filter-title">
            <div>
                <h2>{{ $isToday ? 'Today list' : $selectedDay.' list' }}</h2>
                <p>Search, filter class, or choose another date.</p>
            </div>
            @unless($isToday)
                <a href="{{ route('teacher.attendance.mark') }}" class="teacher-action">
                    <i class="fa-solid fa-calendar-day"></i>
                    <span>Back to Today</span>
                </a>
            @endunless
        </div>

        <div class="teacher-filter-grid">
            <label>
                <span>Attendance Date</span>
                <input type="date" name="date" value="{{ $date }}" class="form-control">
            </label>
            <label>
                <span>Search Student</span>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Name / admission no">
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
            <div class="teacher-filter-actions">
                <button class="teacher-action primary" type="submit">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <span>Show Students</span>
                </button>
                <a href="{{ route('teacher.attendance.mark') }}" class="teacher-action">
                    <i class="fa-solid fa-rotate-left"></i>
                    <span>Reset</span>
                </a>
            </div>
        </div>
    </form>

    <form method="POST" action="{{ route('teacher.attendance.store') }}" class="teacher-attendance-form">
        @csrf
        <input type="hidden" name="date" value="{{ $date }}">
        <input type="hidden" name="class_id" value="{{ request('class_id') }}">

        <div class="teacher-panel">
            <div class="teacher-panel-head teacher-attendance-tools">
                <div>
                    <h2>{{ $isToday ? 'Mark Today' : 'Mark '.$selectedDay }}</h2>
                    <p>{{ $students->count() }} assigned students visible</p>
                </div>
                @if($teacher->can_mark_attendance)
                    <div class="teacher-tool-buttons">
                        <button type="button" class="teacher-mini-btn success mark-all" data-status="p">All P</button>
                        <button type="button" class="teacher-mini-btn danger mark-all" data-status="a">All A</button>
                        <button type="button" class="teacher-mini-btn warning mark-all" data-status="l">All L</button>
                    </div>
                @endif
            </div>

            <div class="teacher-attendance-list">
                @forelse($students as $student)
                    @php($selectedStatus = $attendanceRecords[$student->id] ?? 'p')
                    <div class="teacher-attendance-row">
                        <div class="teacher-student-main">
                            <strong>{{ $student->first_name }} {{ $student->last_name }}</strong>
                            <span>{{ $student->admission_number ?? $student->student_id ?? 'No admission no' }}</span>
                            <em>
                                @if(($student->program_type ?? 'coaching') === 'computer')
                                    {{ $student->course_name ?? 'Computer Course' }}{{ $student->course_duration ? ' | '.$student->course_duration : '' }}
                                @else
                                    {{ $student->class->name ?? '-' }}
                                @endif
                            </em>
                        </div>

                        <div class="teacher-status-group" role="group" aria-label="Attendance for {{ $student->first_name }} {{ $student->last_name }}">
                            @if($teacher->can_mark_attendance)
                                <input type="radio" name="attendance[{{ $student->id }}]" value="p" class="attendance-radio p" id="teacher-p{{ $student->id }}" {{ $selectedStatus === 'p' ? 'checked' : '' }}>
                                <label for="teacher-p{{ $student->id }}" class="attendance-btn p">P</label>
                                <input type="radio" name="attendance[{{ $student->id }}]" value="a" class="attendance-radio a" id="teacher-a{{ $student->id }}" {{ $selectedStatus === 'a' ? 'checked' : '' }}>
                                <label for="teacher-a{{ $student->id }}" class="attendance-btn a">A</label>
                                <input type="radio" name="attendance[{{ $student->id }}]" value="l" class="attendance-radio l" id="teacher-l{{ $student->id }}" {{ $selectedStatus === 'l' ? 'checked' : '' }}>
                                <label for="teacher-l{{ $student->id }}" class="attendance-btn l">L</label>
                            @else
                                <span class="teacher-empty compact">View only</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="teacher-empty">No assigned students found.</div>
                @endforelse
            </div>
        </div>

        @if($teacher->can_mark_attendance)
            <div class="teacher-save-bar">
                <div>
                    <strong>{{ $isToday ? 'Save today attendance' : 'Save '.$selectedDay.' attendance' }}</strong>
                    <span>{{ \Carbon\Carbon::parse($date)->format('d M Y') }}</span>
                </div>
                <button class="teacher-save-btn" {{ $students->isEmpty() ? 'disabled' : '' }}>
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Save Attendance</span>
                </button>
            </div>
        @endif
    </form>
</section>

<script>
document.querySelectorAll('.mark-all').forEach(function (button) {
    button.addEventListener('click', function () {
        document.querySelectorAll('.attendance-radio.' + button.dataset.status).forEach(function (radio) {
            radio.checked = true;
        });
    });
});
</script>
@endsection
