@extends('admin.layouts.app')

@section('title', 'Add Computer Attendance')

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
    transition: 0.3s;
    background: #fff;
}
.attendance-radio { display: none; }
.attendance-radio.p:checked + .attendance-btn.p { background: #28a745; color: #fff; border-color: #28a745; }
.attendance-radio.a:checked + .attendance-btn.a { background: #dc3545; color: #fff; border-color: #dc3545; }
.attendance-radio.l:checked + .attendance-btn.l { background: #ffc107; color: #000; border-color: #ffc107; }
</style>

<div class="section-heading">
    <h4>Add / Update Computer Attendance</h4>
    <div class="filter-btn">
        <a href="{{ route('attendance.computer.index') }}" class="login-detail-btn text-decoration-none">View Report</a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<form method="GET" action="{{ route('attendance.computer.create') }}" class="row g-2 align-items-end mb-3">
    <div class="col-md-2">
        <label class="form-label">Date</label>
        <input type="date" name="date" class="form-control" value="{{ $date }}">
    </div>
    <div class="col-md-2">
        <label class="form-label">Course</label>
        <select name="course_name" class="form-select">
            <option value="">Select Course</option>
            @foreach($courses as $course)
                <option value="{{ $course }}" {{ request('course_name') == $course ? 'selected' : '' }}>{{ $course }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <label class="form-label">Time Slot</label>
        <select name="time_slot_id" class="form-select">
            <option value="">No slot filter</option>
            @foreach($timeSlots as $slot)
                <option value="{{ $slot->id }}" {{ request('time_slot_id') == $slot->id ? 'selected' : '' }}>
                    {{ $slot->slot_name }} ({{ $slot->start_time }} - {{ $slot->end_time }})
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <label class="form-label">Search</label>
        <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Name / admission">
    </div>
    <div class="col-md-2">
        <button class="fee-btn">Show Students</button>
        <a href="{{ route('attendance.computer.create') }}" class="login-detail-btn">Reset</a>
    </div>
</form>

<form method="POST" action="{{ route('attendance.computer.store') }}">
    @csrf
    <input type="hidden" name="date" value="{{ $date }}">
    <input type="hidden" name="course_name" value="{{ request('course_name') }}">
    <input type="hidden" name="time_slot_id" value="{{ request('time_slot_id') }}">

    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
        <button type="button" class="btn btn-outline-success btn-sm mark-all" data-status="p">All Present</button>
        <button type="button" class="btn btn-outline-danger btn-sm mark-all" data-status="a">All Absent</button>
        <button type="button" class="btn btn-outline-warning btn-sm mark-all" data-status="l">All Leave</button>
        <button type="submit" class="fee-btn ms-auto" {{ $students->isEmpty() ? 'disabled' : '' }}>Save Attendance</button>
    </div>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Student Name</th>
                        <th>Course</th>
                        <th>Attendance</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                        @php($selectedStatus = $attendanceRecords[$student->id] ?? null)
                        <tr class="attendance-row">
                            <td>{{ $student->first_name }} {{ $student->last_name }}</td>
                            <td>{{ $student->course_name ?? 'Computer Course' }}{{ $student->course_duration ? ' | '.$student->course_duration : '' }}</td>
                            <td>
                                <input type="radio" name="attendance[{{ $student->id }}]" value="p" class="attendance-radio p" id="cp{{ $student->id }}" {{ $selectedStatus === 'p' ? 'checked' : '' }}>
                                <label for="cp{{ $student->id }}" class="attendance-btn p">P</label>
                                <input type="radio" name="attendance[{{ $student->id }}]" value="a" class="attendance-radio a" id="ca{{ $student->id }}" {{ $selectedStatus === 'a' ? 'checked' : '' }}>
                                <label for="ca{{ $student->id }}" class="attendance-btn a">A</label>
                                <input type="radio" name="attendance[{{ $student->id }}]" value="l" class="attendance-radio l" id="cl{{ $student->id }}" {{ $selectedStatus === 'l' ? 'checked' : '' }}>
                                <label for="cl{{ $student->id }}" class="attendance-btn l">L</label>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted py-4">Select course or time slot to load computer students.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</form>

<script>
document.querySelectorAll('.mark-all').forEach(function (button) {
    button.addEventListener('click', function () {
        document.querySelectorAll('.attendance-radio.' + button.dataset.status).forEach(function (radio) {
            radio.checked = true;
        });
    });
});

document.querySelector('form[action="{{ route('attendance.computer.store') }}"]').addEventListener('submit', function (event) {
    const missing = Array.from(document.querySelectorAll('.attendance-row')).some(function (row) {
        return !row.querySelector('.attendance-radio:checked');
    });

    if (missing) {
        event.preventDefault();
        alert('Please mark P, A or L for every listed student.');
    }
});
</script>
@endsection
