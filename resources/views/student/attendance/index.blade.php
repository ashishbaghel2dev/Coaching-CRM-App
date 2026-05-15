@extends('student.layouts.app')

@section('title', 'My Attendance')
@section('page_title', 'My Attendance')
@section('page_subtitle', 'Review your attendance history')

@section('content')
<div class="portal-card">
    <form method="GET" action="{{ route('student.attendance') }}" class="row g-2 align-items-end mb-3">
        <div class="col-md-3">
            <label class="form-label">From</label>
            <input type="date" name="from" value="{{ request('from') }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label class="form-label">To</label>
            <input type="date" name="to" value="{{ request('to') }}" class="form-control">
        </div>
        <div class="col-md-4">
            <div class="student-action-row">
            <button class="btn btn-primary">Apply</button>
            <a href="{{ route('student.attendance') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $attendance)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($attendance->date)->format('d M Y') }}</td>
                        <td>
                            @if($attendance->status === 'p')
                                <span class="badge bg-success">Present</span>
                            @elseif($attendance->status === 'a')
                                <span class="badge bg-danger">Absent</span>
                            @else
                                <span class="badge bg-warning text-dark">Leave</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="2" class="text-center text-muted">No attendance records found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $attendances->links() }}
</div>
@endsection
