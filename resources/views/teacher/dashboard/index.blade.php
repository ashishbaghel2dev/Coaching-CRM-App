@extends('teacher.layouts.app')

@section('title', 'Teacher Dashboard')

@section('content')
<section class="dashboard-main">
    <div class="student-detail-header">
        <div>
            <h4>Teacher Dashboard</h4>
            <p class="breadcrum">Dashboard / Teacher / Overview</p>
        </div>
        <div class="header-btn-box">
            <a href="{{ route('teacher.attendance') }}" class="fee-btn">
                <i class="fa-solid fa-calendar-check"></i> Mark Attendance
            </a>
            @if($teacher->can_view_pending_fees)
                <a href="{{ route('teacher.students', ['fee_status' => 'pending']) }}" class="login-detail-btn">
                    <i class="fa-solid fa-indian-rupee-sign"></i> Pending Fees
                </a>
            @endif
        </div>
    </div>

    <div class="row g-3 mt-2">
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6>Total Students</h6>
                    <h4>{{ $totalStudents }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6>Active Students</h6>
                    <h4>{{ $activeStudents }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6>Marked Today</h6>
                    <h4>{{ $todayAttendance }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6>{{ $teacher->can_view_pending_fees ? 'Pending Fees' : 'Fee Access' }}</h6>
                    <h4>{{ $teacher->can_view_pending_fees ? '₹'.number_format($pendingFees, 0) : 'Restricted' }}</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mt-2">
        <div class="col-lg-7">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Recent Students</h5>
                        <a href="{{ route('teacher.students') }}" class="btn btn-sm btn-outline-primary">View all</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Class</th>
                                    @if($teacher->can_view_pending_fees)
                                        <th>Pending Fees</th>
                                    @else
                                        <th>Access</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentStudents as $student)
                                    <tr>
                                        <td>{{ $student->first_name }} {{ $student->last_name }}</td>
                                        <td>{{ $student->class->name ?? '-' }} {{ $student->section->name ?? '' }}</td>
                                        <td>
                                            @if($teacher->can_view_pending_fees)
                                                ₹{{ number_format($student->pending_fees_sum ?? 0, 0) }}
                                            @else
                                                Contact/fees restricted
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center text-muted">No students found</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="mb-3">Teacher Access</h5>
                    <div class="border-bottom py-2">
                        <strong>Allowed</strong>
                        <div class="text-muted small">Mark attendance and view pending fee amounts.</div>
                    </div>
                    <div class="border-bottom py-2">
                        <strong>Restricted</strong>
                        <div class="text-muted small">Student contact details, fee edits, invoices, and admin settings.</div>
                    </div>
                    <div class="py-2">
                        <strong>{{ $pendingFeeStudents }}</strong>
                        <div class="text-muted small">Students currently have pending fees.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
