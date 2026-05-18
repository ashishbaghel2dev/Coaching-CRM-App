@extends('student.layouts.app')

@section('title', 'Student Dashboard')
@section('page_title', 'Dashboard')
@section('page_subtitle', $student->full_name.' | '.(($student->program_type ?? 'coaching') === 'computer' ? (($student->course_name ?? 'Computer Course').($student->course_duration ? ' | '.$student->course_duration : '')) : ($student->class->name ?? '-')))

@section('content')
@php
    $totalFees = (float) ($feeSummary->total_fees ?? 0);
    $paidFees = (float) ($feeSummary->paid_fees ?? 0);
    $pendingFees = (float) ($feeSummary->pending_fees ?? 0);
    $presentCount = $attendanceSummary['p'] ?? 0;
    $absentCount = $attendanceSummary['a'] ?? 0;
    $leaveCount = $attendanceSummary['l'] ?? 0;
    $isComputerStudent = ($student->program_type ?? 'coaching') === 'computer';
@endphp

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="portal-card">
            <div class="text-muted">Total Fees</div>
            <div class="metric-value">₹{{ number_format($totalFees, 0) }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="portal-card">
            <div class="text-muted">Paid</div>
            <div class="metric-value text-success">₹{{ number_format($paidFees, 0) }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="portal-card">
            <div class="text-muted">Pending</div>
            <div class="metric-value text-danger">₹{{ number_format($pendingFees, 0) }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="portal-card">
            <div class="text-muted">Attendance</div>
            <div class="metric-value">{{ $presentCount }}P / {{ $absentCount }}A / {{ $leaveCount }}L</div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-7">
        <div class="portal-card">
            <div class="student-section-head">
                <h5 class="mb-0">{{ $isComputerStudent ? 'Computer Course' : 'Coaching Class' }}</h5>
            </div>
            @if($isComputerStudent)
                <div class="row g-2">
                    <div class="col-sm-6">
                        <div class="text-muted">Course</div>
                        <strong>{{ $student->course_name ?? 'Computer Course' }}</strong>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted">Duration</div>
                        <strong>{{ $student->course_duration ?? '-' }}</strong>
                    </div>
                </div>
            @else
                <div class="row g-2">
                    <div class="col-sm-6">
                        <div class="text-muted">Class</div>
                        <strong>{{ $student->class->name ?? '-' }}</strong>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted">School</div>
                        <strong>{{ $student->school_name ?? '-' }}</strong>
                    </div>
                </div>
            @endif
        </div>
    </div>
    <div class="col-lg-5">
        <div class="portal-card">
            <div class="student-section-head">
                <h5 class="mb-0">Latest Notifications</h5>
            </div>
            @forelse($notifications as $notification)
                <a href="{{ $notification->action_url ?: '#' }}" class="d-flex gap-2 text-decoration-none text-dark border-bottom py-2">
                    <span class="notification-icon notification-{{ $notification->type }}">
                        <i class="fa-solid {{ $notification->type === 'fee' ? 'fa-indian-rupee-sign' : 'fa-calendar-check' }}"></i>
                    </span>
                    <span>
                        <strong class="d-block">{{ $notification->title }}</strong>
                        <small class="text-muted">{{ $notification->message }}</small>
                    </span>
                </a>
            @empty
                <p class="text-muted mb-0">No notifications yet.</p>
            @endforelse
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="portal-card">
            <div class="student-section-head">
                <h5 class="mb-0">Recent Fees</h5>
                <a href="{{ route('student.fees') }}" class="btn btn-sm btn-outline-primary">View all</a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Month</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentFees as $fee)
                            <tr>
                                <td>{{ $fee->fees_of_month ?? '-' }}</td>
                                <td>₹{{ number_format($fee->amount, 0) }}</td>
                                <td><span class="badge bg-{{ $fee->status === 'paid' ? 'success' : 'danger' }}">{{ ucfirst($fee->status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted">No fees found</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="portal-card">
            <div class="student-section-head">
                <h5 class="mb-0">{{ $isComputerStudent ? 'Course Timetable' : 'Timetable' }}</h5>
                <a href="{{ route('student.timetable') }}" class="btn btn-sm btn-outline-primary">Open</a>
            </div>
            @forelse($upcomingTimetables as $item)
                <div class="border-bottom py-2">
                    <strong>{{ $item->day }}</strong> - {{ $item->subject }}
                    <div class="text-muted small">{{ $item->timeSlot->slot_name ?? '' }} {{ $item->timeSlot ? '('.$item->timeSlot->start_time.' - '.$item->timeSlot->end_time.')' : '' }}</div>
                </div>
            @empty
                <p class="text-muted mb-0">No timetable assigned yet.</p>
            @endforelse
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-lg-7">
        <div class="portal-card">
            <div class="student-section-head">
                <h5 class="mb-0">Recent Attendance</h5>
                <a href="{{ route('student.attendance') }}" class="btn btn-sm btn-outline-primary">View all</a>
            </div>
            @forelse($recentAttendance as $attendance)
                <div class="d-flex justify-content-between border-bottom py-2">
                    <span>{{ \Carbon\Carbon::parse($attendance->date)->format('d M Y') }}</span>
                    @if($attendance->status === 'p')
                        <span class="badge bg-success">Present</span>
                    @elseif($attendance->status === 'a')
                        <span class="badge bg-danger">Absent</span>
                    @else
                        <span class="badge bg-warning text-dark">Leave</span>
                    @endif
                </div>
            @empty
                <p class="text-muted mb-0">No attendance marked yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
