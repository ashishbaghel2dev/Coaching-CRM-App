@extends('admin.layouts.app')

@section('title', 'Assign Timetable')

@section('content')

<div class="container">
    <h2>Assign Timetable</h2>

    @if(session('success'))
        <div style="color: green;">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('timetables.store') }}">
        @csrf

        <div class="row">
            <div class="col-md-4">
                <label>Subject</label>
                <input type="text" name="subject" class="form-control" required>
            </div>

            <div class="col-md-4">
                <label>Day</label>
                <select name="day" class="form-control" required>
                    @foreach($days as $day)
                        <option value="{{ $day }}">{{ $day }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label>Teacher</label>
                <select name="teacher_id" class="form-control">
                    <option value="">Select Teacher</option>
                    @foreach($teachers as $teacher)
                        <option value="{{ $teacher->id }}">{{ $teacher->name }} ({{ ucfirst($teacher->teacher_type ?? 'coaching') }})</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 mt-3">
                <label>Time Slot</label>
                <select name="time_slot_id" class="form-control" required>
                    @foreach($timeSlots as $slot)
                        <option value="{{ $slot->id }}">
                            {{ $slot->slot_name }} 
                            ({{ $slot->start_time }} - {{ $slot->end_time }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <br>

        <h4>Select Students</h4>

        <table border="1" width="100%" cellpadding="10">
            <tr>
                <th>Select</th>
                <th>Student Name</th>
            </tr>

            @foreach($students as $student)
            <tr>
                <td>
                    <input type="checkbox" name="students[]" value="{{ $student->id }}">
                </td>
                <td>{{ $student->first_name }} {{ $student->last_name }}</td>
            </tr>
            @endforeach
        </table>

        <br>

        <button type="submit" class="btn btn-primary">Assign Timetable</button>
    </form>
</div>

@endsection
