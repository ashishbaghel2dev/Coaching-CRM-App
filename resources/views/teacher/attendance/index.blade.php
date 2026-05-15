@extends('teacher.layouts.app')

@section('title', 'Teacher Attendance')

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
            <h4>Mark Attendance</h4>
            <p class="breadcrum">Teacher / Attendance</p>
        </div>
    </div>

    <form method="GET" action="{{ route('teacher.attendance') }}" class="row g-2 align-items-end mb-3">
        <div class="col-md-4">
            <label class="form-label">Search</label>
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Name / admission no">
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
            <button class="fee-btn">Apply</button>
            <a href="{{ route('teacher.attendance') }}" class="login-detail-btn">Reset</a>
        </div>
    </form>

    <form method="POST" action="{{ route('teacher.attendance.store') }}">
        @csrf
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <label class="form-label mb-0">Date</label>
                    <input type="date" name="date" value="{{ now()->toDateString() }}" class="form-control w-auto" required>
                    @if($teacher->can_mark_attendance)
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
                                <th>Class</th>
                                <th>Attendance</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($students as $student)
                                <tr>
                                    <td>{{ $student->first_name }} {{ $student->last_name }}</td>
                                    <td>{{ $student->class->name ?? '-' }} {{ $student->section->name ?? '' }}</td>
                                    <td>
                                        @if($teacher->can_mark_attendance)
                                        <input type="radio" name="attendance[{{ $student->id }}]" value="p" class="attendance-radio p" id="teacher-p{{ $student->id }}" checked>
                                        <label for="teacher-p{{ $student->id }}" class="attendance-btn p">P</label>
                                        <input type="radio" name="attendance[{{ $student->id }}]" value="a" class="attendance-radio a" id="teacher-a{{ $student->id }}">
                                        <label for="teacher-a{{ $student->id }}" class="attendance-btn a">A</label>
                                        <input type="radio" name="attendance[{{ $student->id }}]" value="l" class="attendance-radio l" id="teacher-l{{ $student->id }}">
                                        <label for="teacher-l{{ $student->id }}" class="attendance-btn l">L</label>
                                        @else
                                            <span class="text-muted">Attendance view only</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-4">No students found</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
