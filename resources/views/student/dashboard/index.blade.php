@extends('student.layouts.app')

@section('title', 'Student Dashboard')
@section('page_title', 'Dashboard')
@section('page_subtitle', $student->full_name.' | '.(($student->program_type ?? 'coaching') === 'computer' ? (($student->course_name ?? 'Computer Course').($student->course_duration ? ' | '.$student->course_duration : '')) : ($student->class->name ?? '-')))

@section('content')
@php
    $totalFees = $fees->sum('amount');
    $paidFees = $fees->where('status', 'paid')->sum('amount');
    $pendingFees = $fees->where('status', 'unpaid')->sum('amount');
    $presentCount = $attendanceSummary['p'] ?? 0;
    $absentCount = $attendanceSummary['a'] ?? 0;
    $leaveCount = $attendanceSummary['l'] ?? 0;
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
                <h5 class="mb-0">Timetable</h5>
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
@endsection
