@extends('teacher.layouts.app')

@section('title', 'Mark Attendance')

@section('content')
<style>
.attendance-btn {
    display: inline-block;
    padding: 8px 18px;
    border-radius: 6px;
    border: 2px solid #ccc;
    cursor: pointer;
    font-weight: 600;
    margin-right: 5px;
    background: #fff;
}
.attendance-radio { display: none; }
.attendance-radio.p:checked + .attendance-btn.p { background: #28a745; color: #fff; border-color: #28a745; }
.attendance-radio.a:checked + .attendance-btn.a { background: #dc3545; color: #fff; border-color: #dc3545; }
.attendance-radio.l:checked + .attendance-btn.l { background: #ffc107; color: #000; border-color: #ffc107; }
</style>

<div class="container-fluid">
    <div class="student-detail-header">
        <div>
            <h4>Add / Update Attendance</h4>
            <p class="breadcrum">Teacher / Attendance / Add</p>
        </div>
        <a href="{{ route('teacher.attendance') }}" class="login-detail-btn">View Report</a>
    </div>

    <form method="GET" action="{{ route('teacher.attendance.mark') }}" class="row g-2 align-items-end mb-3">
        <div class="col-md-2">
            <label class="form-label">Date</label>
            <input type="date" name="date" value="{{ $date }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label class="form-label">Search</label>
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Name / admission no">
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
            <button class="fee-btn">Show Students</button>
            <a href="{{ route('teacher.attendance.mark') }}" class="login-detail-btn">Reset</a>
        </div>
    </form>

    <form method="POST" action="{{ route('teacher.attendance.store') }}">
        @csrf
        <input type="hidden" name="date" value="{{ $date }}">
        <input type="hidden" name="class_id" value="{{ request('class_id') }}">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    @if($teacher->can_mark_attendance)
                        <button type="button" class="btn btn-outline-success btn-sm mark-all" data-status="p">All Present</button>
                        <button type="button" class="btn btn-outline-danger btn-sm mark-all" data-status="a">All Absent</button>
                        <button type="button" class="btn btn-outline-warning btn-sm mark-all" data-status="l">All Leave</button>
                        <button class="fee-btn" {{ $students->isEmpty() ? 'disabled' : '' }}>Save Attendance</button>
                    @else
                        <span class="badge bg-warning text-dark">View only access</span>
                    @endif
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Student</th>
                                <th>Class / Course</th>
                                <th>Attendance</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($students as $student)
                                @php($selectedStatus = $attendanceRecords[$student->id] ?? null)
                                <tr class="attendance-row">
                                    <td>{{ $student->first_name }} {{ $student->last_name }}</td>
                                    <td>
                                        @if(($student->program_type ?? 'coaching') === 'computer')
                                            {{ $student->course_name ?? 'Computer Course' }}{{ $student->course_duration ? ' | '.$student->course_duration : '' }}
                                        @else
                                            {{ $student->class->name ?? '-' }}
                                        @endif
                                    </td>
                                    <td>
                                        @if($teacher->can_mark_attendance)
                                            <input type="radio" name="attendance[{{ $student->id }}]" value="p" class="attendance-radio p" id="teacher-p{{ $student->id }}" {{ $selectedStatus === 'p' ? 'checked' : '' }}>
                                            <label for="teacher-p{{ $student->id }}" class="attendance-btn p">P</label>
                                            <input type="radio" name="attendance[{{ $student->id }}]" value="a" class="attendance-radio a" id="teacher-a{{ $student->id }}" {{ $selectedStatus === 'a' ? 'checked' : '' }}>
                                            <label for="teacher-a{{ $student->id }}" class="attendance-btn a">A</label>
                                            <input type="radio" name="attendance[{{ $student->id }}]" value="l" class="attendance-radio l" id="teacher-l{{ $student->id }}" {{ $selectedStatus === 'l' ? 'checked' : '' }}>
                                            <label for="teacher-l{{ $student->id }}" class="attendance-btn l">L</label>
                                        @else
                                            <span class="text-muted">Attendance view only</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-4">No assigned students found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.querySelectorAll('.mark-all').forEach(function (button) {
    button.addEventListener('click', function () {
        document.querySelectorAll('.attendance-radio.' + button.dataset.status).forEach(function (radio) {
            radio.checked = true;
        });
    });
});

const teacherAttendanceForm = document.querySelector('form[action="{{ route('teacher.attendance.store') }}"]');
if (teacherAttendanceForm) {
    teacherAttendanceForm.addEventListener('submit', function (event) {
        const missing = Array.from(document.querySelectorAll('.attendance-row')).some(function (row) {
            return !row.querySelector('.attendance-radio:checked');
        });

        if (missing) {
            event.preventDefault();
            alert('Please mark P, A or L for every listed student.');
        }
    });
}
</script>
@endsection
