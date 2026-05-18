@extends('admin.layouts.app')

@section('title', 'Assigned Timetables')

@section('content')
<div class="container-fluid">
    <div class="section-heading">
        <h4>Assigned Timetables</h4>
        <div class="filter-btn">
            <a href="{{ route('timetables.create') }}" class="fee-btn text-decoration-none">
                Assign Timetable
            </a>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('timetables.index') }}" class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label class="form-label">Teacher</label>
                    <select name="teacher_id" class="form-select">
                        <option value="">All Teachers</option>
                        @foreach($teachers as $teacher)
                            <option value="{{ $teacher->id }}" {{ request('teacher_id') == $teacher->id ? 'selected' : '' }}>
                                {{ $teacher->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Day</label>
                    <select name="day" class="form-select">
                        <option value="">All Days</option>
                        @foreach($days as $day)
                            <option value="{{ $day }}" {{ request('day') == $day ? 'selected' : '' }}>{{ $day }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Time Slot</label>
                    <select name="time_slot_id" class="form-select">
                        <option value="">All Slots</option>
                        @foreach($timeSlots as $slot)
                            <option value="{{ $slot->id }}" {{ request('time_slot_id') == $slot->id ? 'selected' : '' }}>
                                {{ $slot->slot_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Student Type</label>
                    <select name="program_type" class="form-select">
                        <option value="">All Types</option>
                        <option value="coaching" {{ $programType === 'coaching' ? 'selected' : '' }}>Coaching</option>
                        <option value="computer" {{ $programType === 'computer' ? 'selected' : '' }}>Computer</option>
                    </select>
                </div>

                @if($programType === 'computer')
                    <div class="col-md-2">
                        <label class="form-label">Course</label>
                        <select name="course_name" class="form-select">
                            <option value="">All Courses</option>
                            @foreach($courses as $course)
                                <option value="{{ $course }}" {{ request('course_name') == $course ? 'selected' : '' }}>{{ $course }}</option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <div class="col-md-2">
                        <label class="form-label">Class</label>
                        <select name="class_id" class="form-select">
                            <option value="">All Classes</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="col-md-2">
                    <label class="form-label">Student Search</label>
                    <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Name / admission">
                </div>

                <div class="col-md-2">
                    <button class="fee-btn">Filter</button>
                    <a href="{{ route('timetables.index') }}" class="login-detail-btn">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Subject</th>
                        <th>Teacher</th>
                        <th>Day</th>
                        <th>Time Slot</th>
                        <th>Students</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($timetables as $timetable)
                        <tr>
                            <td><strong>{{ $timetable->subject }}</strong></td>
                            <td>{{ $timetable->teacher->name ?? ($timetable->teacher ?? '-') }}</td>
                            <td>{{ $timetable->day }}</td>
                            <td>
                                {{ $timetable->timeSlot->slot_name ?? '-' }}
                                @if($timetable->timeSlot)
                                    <div class="text-muted small">
                                        {{ \Carbon\Carbon::parse($timetable->timeSlot->start_time)->format('h:i A') }}
                                        -
                                        {{ \Carbon\Carbon::parse($timetable->timeSlot->end_time)->format('h:i A') }}
                                    </div>
                                @endif
                            </td>
                            <td>{{ $timetable->students_count }} students</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No assigned timetables found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $timetables->links() }}</div>
</div>
@endsection
