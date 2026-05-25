@extends('admin.layouts.app')

@section('title', 'Assign Timetable')

@section('content')
<div class="container-fluid">
    <div class="section-heading">
        <h4>Assign Timetable</h4>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm border-0 mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('timetables.create') }}" class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label class="form-label">Student Type</label>
                    <select name="program_type" class="form-select" onchange="this.form.submit()" {{ $selectedTeacher ? 'disabled' : '' }}>
                        <option value="coaching" {{ $programType === 'coaching' ? 'selected' : '' }}>Coaching</option>
                        <option value="computer" {{ $programType === 'computer' ? 'selected' : '' }}>Computer</option>
                    </select>
                    @if($selectedTeacher)
                        <input type="hidden" name="program_type" value="{{ $programType }}">
                    @endif
                </div>

                <div class="col-md-3">
                    <label class="form-label">Teacher</label>
                    <select name="teacher_id" class="form-select" onchange="sessionStorage.removeItem('selected_timetable_students'); this.form.submit()">
                        <option value="">Select Teacher</option>
                        @foreach($teachers as $teacher)
                            <option value="{{ $teacher->id }}" {{ request('teacher_id') == $teacher->id ? 'selected' : '' }}>
                                {{ $teacher->name }} ({{ ucfirst($teacher->teacher_type ?? 'coaching') }})
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">Students are limited to this teacher's assigned scope.</small>
                </div>

                @if($programType === 'coaching')
                    <div class="col-md-3">
                        <label class="form-label">Class</label>
                        <select name="class_id" class="form-select">
                            <option value="">All Classes</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                                    {{ $class->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <div class="col-md-3">
                        <label class="form-label">Course</label>
                        <select name="course_name" class="form-select">
                            <option value="">All Courses</option>
                            @foreach($courses as $course)
                                <option value="{{ $course }}" {{ request('course_name') == $course ? 'selected' : '' }}>
                                    {{ $course }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="col-md-4">
                    <label class="form-label">Search Student</label>
                    <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Name / admission / student id / phone">
                </div>

                <div class="col-md-3">
                    <button class="fee-btn">Filter</button>
                    <a href="{{ route('timetables.create') }}" class="login-detail-btn" onclick="sessionStorage.removeItem('selected_timetable_students')">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <form method="POST" action="{{ route('timetables.store') }}" id="timetableForm">
        @csrf

        <div id="selectedStudentInputs"></div>

        <div class="card shadow-sm border-0 mb-3">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Subject</label>
                        <input type="text" name="subject" class="form-control" value="{{ old('subject') }}" placeholder="Maths" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Day</label>
                        <select name="day" class="form-select" required>
                            <option value="">Select Day</option>
                            @foreach($days as $day)
                                <option value="{{ $day }}" {{ old('day') == $day ? 'selected' : '' }}>{{ $day }}</option>
                            @endforeach
                        </select>
                    </div>

                    <input type="hidden" name="teacher_id" value="{{ old('teacher_id', request('teacher_id')) }}">

                    <div class="col-md-3">
                        <label class="form-label">Time Slot</label>
                        <select name="time_slot_id" class="form-select" required>
                            <option value="">Select Slot</option>
                            @foreach($timeSlots as $slot)
                                <option value="{{ $slot->id }}" {{ old('time_slot_id') == $slot->id ? 'selected' : '' }}>
                                    {{ $slot->slot_name }} ({{ \Carbon\Carbon::parse($slot->start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($slot->end_time)->format('h:i A') }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h5 class="mb-0">Select Students</h5>
                    <small class="text-muted">
                        Showing {{ $students->firstItem() ?? 0 }}-{{ $students->lastItem() ?? 0 }} of {{ $students->total() }} students
                        @if($selectedTeacher)
                            for {{ $selectedTeacher->name }}
                        @endif
                    </small>
                </div>
                <div class="d-flex gap-2 align-items-center">
                    <span class="text-muted small"><span id="selectedCount">0</span> selected</span>
                    <button type="button" class="login-detail-btn" id="clearSelected">Clear</button>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 80px;">Select</th>
                            <th>Student</th>
                            <th>Admission No</th>
                            <th>{{ $programType === 'computer' ? 'Course' : 'Class' }}</th>
                            <th>Phone</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                            <tr>
                                <td>
                                    <input type="checkbox" class="form-check-input student-select" value="{{ $student->id }}">
                                </td>
                                <td>{{ $student->first_name }} {{ $student->last_name }}</td>
                                <td>{{ $student->admission_number }}</td>
                                <td>
                                    @if($programType === 'computer')
                                        {{ $student->course_name ?? '-' }}{{ $student->course_duration ? ' | '.$student->course_duration : '' }}
                                    @else
                                        {{ $student->class->name ?? '-' }}
                                    @endif
                                </td>
                                <td>{{ $student->contact_number ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No students found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <div>{{ $students->links() }}</div>
            <button type="submit" class="fee-btn">Assign Timetable</button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const storageKey = 'selected_timetable_students';
    const selected = new Set(JSON.parse(sessionStorage.getItem(storageKey) || '[]'));
    const selectedInputs = document.getElementById('selectedStudentInputs');
    const selectedCount = document.getElementById('selectedCount');
    const clearButton = document.getElementById('clearSelected');

    function syncSelection() {
        document.querySelectorAll('.student-select').forEach(function (checkbox) {
            checkbox.checked = selected.has(checkbox.value);
        });

        selectedInputs.innerHTML = '';
        selected.forEach(function (studentId) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'students[]';
            input.value = studentId;
            selectedInputs.appendChild(input);
        });

        selectedCount.textContent = selected.size;
        sessionStorage.setItem(storageKey, JSON.stringify(Array.from(selected)));
    }

    document.querySelectorAll('.student-select').forEach(function (checkbox) {
        checkbox.addEventListener('change', function () {
            if (checkbox.checked) {
                selected.add(checkbox.value);
            } else {
                selected.delete(checkbox.value);
            }
            syncSelection();
        });
    });

    clearButton.addEventListener('click', function () {
        selected.clear();
        syncSelection();
    });

    document.getElementById('timetableForm').addEventListener('submit', function () {
        if (selected.size > 0) {
            sessionStorage.removeItem(storageKey);
        }
    });

    syncSelection();
});
</script>
@endsection
