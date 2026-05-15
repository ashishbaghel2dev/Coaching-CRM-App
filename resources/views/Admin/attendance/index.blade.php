@extends('admin.layouts.app')

@section('title', 'Student Attendance')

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

/* Hide radio */
.attendance-radio {
    display: none;
}

/* Present */
.attendance-radio.p:checked + .attendance-btn.p {
    background: #28a745;
    color: #fff;
    border-color: #28a745;

}

/* Absent */
.attendance-radio.a:checked + .attendance-btn.a {
    background: #dc3545;
    color: #fff;
    border-color: #dc3545;

}

/* Leave */
.attendance-radio.l:checked + .attendance-btn.l {
    background: #ffc107;
    color: #000;
    border-color: #ffc107;

}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background: #f5f5f5;
}

td, th {
    padding: 12px;
    border: 1px solid #ddd;
}
</style>

<div class="section-heading">
    <h4>Attendance</h4>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<form method="GET" action="{{ route('attendance.index') }}" class="row g-2 align-items-end mb-3">
    <div class="col-md-4">
        <label class="form-label">Search</label>
        <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Name / admission no">
    </div>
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
    <div class="col-md-3">
        <button class="fee-btn">Apply</button>
        <a href="{{ route('attendance.index') }}" class="login-detail-btn">Reset</a>
    </div>
</form>

<form method="POST" action="{{ route('attendance.store') }}">
    @csrf

    <label>Date:</label>
    <input type="date" name="date" value="{{ request('date', now()->toDateString()) }}" required>

    <br><br>

    <table>
        <tr>
            <th>Student Name</th>
            <th>Class</th>
            <th>Attendance</th>
        </tr>

        @forelse($students as $student)
        <tr>
            <td>{{ $student->first_name }} {{ $student->last_name }}</td>
            <td>{{ $student->class->name ?? '-' }} {{ $student->section->name ?? '' }}</td>
            <td>

                <!-- Present -->
                <input type="radio"
                       name="attendance[{{ $student->id }}]"
                       value="p"
                       class="attendance-radio p"
                       id="p{{ $student->id }}"
                       checked>
                <label for="p{{ $student->id }}" class="attendance-btn p">P</label>

                <!-- Absent -->
                <input type="radio"
                       name="attendance[{{ $student->id }}]"
                       value="a"
                       class="attendance-radio a"
                       id="a{{ $student->id }}">
                <label for="a{{ $student->id }}" class="attendance-btn a">A</label>

                <!-- Leave -->
                <input type="radio"
                       name="attendance[{{ $student->id }}]"
                       value="l"
                       class="attendance-radio l"
                       id="l{{ $student->id }}">
                <label for="l{{ $student->id }}" class="attendance-btn l">L</label>

            </td>
        </tr>
        @empty
        <tr>
            <td colspan="3" class="text-center text-muted">No students found</td>
        </tr>
        @endforelse
    </table>

    <br>
    <button type="submit" class="fee-btn" {{ $students->isEmpty() ? 'disabled' : '' }}>Save Attendance</button>
</form>

@endsection
