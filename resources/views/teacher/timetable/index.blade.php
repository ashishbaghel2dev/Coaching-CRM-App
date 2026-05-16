@extends('teacher.layouts.app')

@section('title', 'My Timetable')

@section('content')
<style>
.slot-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 14px;
}
.slot-card {
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    background: #fff;
    padding: 16px;
    box-shadow: 0 8px 22px rgba(15, 23, 42, 0.06);
}
.slot-card-head {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    align-items: flex-start;
    margin-bottom: 12px;
}
.slot-time {
    font-weight: 700;
    color: #111827;
}
.slot-subject {
    font-size: 18px;
    font-weight: 700;
    margin: 8px 0;
}
.student-chip {
    display: inline-block;
    border: 1px solid #e5e7eb;
    border-radius: 999px;
    padding: 4px 8px;
    margin: 2px;
    background: #f8fafc;
    font-size: 12px;
}
</style>

<div class="container-fluid">
    <div class="student-detail-header">
        <div>
            <h4>My Timetable</h4>
            <p class="breadcrum">
                {{ $showAll ? 'All assigned slots' : 'Today: '.$selectedDate->format('d M Y').' ('.$selectedDay.')' }}
            </p>
        </div>
        <div class="header-btn-box">
            <a href="{{ route('teacher.attendance.mark') }}" class="fee-btn">Mark Attendance</a>
            @if($showAll)
                <a href="{{ route('teacher.timetable', ['date' => $selectedDate->toDateString()]) }}" class="login-detail-btn">Show Same Day</a>
            @else
                <a href="{{ route('teacher.timetable', ['show_all' => 1, 'date' => $selectedDate->toDateString()]) }}" class="login-detail-btn">Get Other Day Slots</a>
            @endif
        </div>
    </div>

    <form method="GET" action="{{ route('teacher.timetable') }}" class="row g-2 align-items-end mb-3">
        <input type="hidden" name="show_all" value="{{ $showAll ? 1 : 0 }}">
        <div class="col-md-3">
            <label class="form-label">Date</label>
            <input type="date" name="date" class="form-control" value="{{ $selectedDate->toDateString() }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">Filter By Slot</label>
            <select name="time_slot_id" class="form-select">
                <option value="">All Slots</option>
                @foreach($timeSlots as $slot)
                    <option value="{{ $slot->id }}" {{ request('time_slot_id') == $slot->id ? 'selected' : '' }}>
                        {{ $slot->slot_name }} ({{ $slot->start_time }} - {{ $slot->end_time }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <button class="fee-btn">Filter</button>
            <a href="{{ route('teacher.timetable') }}" class="login-detail-btn">Reset</a>
        </div>
    </form>

    <div class="slot-grid">
        @forelse($timetables as $item)
            <div class="slot-card">
                <div class="slot-card-head">
                    <div>
                        <span class="badge bg-primary">{{ $item->day }}</span>
                        <div class="slot-subject">{{ $item->subject }}</div>
                    </div>
                    <span class="badge bg-light text-dark border">{{ $item->students->count() }} students</span>
                </div>

                <div class="slot-time">
                    {{ $item->timeSlot->slot_name ?? '-' }}
                </div>
                <div class="text-muted small mb-3">
                    {{ $item->timeSlot ? $item->timeSlot->start_time.' - '.$item->timeSlot->end_time : '' }}
                </div>

                <div>
                    @forelse($item->students as $student)
                        <span class="student-chip">
                            {{ $student->first_name }} {{ $student->last_name }}
                        </span>
                    @empty
                        <span class="text-muted small">No students assigned</span>
                    @endforelse
                </div>
            </div>
        @empty
            <div class="card shadow-sm border-0">
                <div class="card-body text-muted">No slots assigned for selected filter.</div>
            </div>
        @endforelse
    </div>
</div>
@endsection
