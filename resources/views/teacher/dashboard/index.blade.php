@extends('teacher.layouts.app')

@section('title', 'Teacher Dashboard')

@section('content')
<section class="teacher-dashboard">
    <div class="teacher-hero">
        <div>
            <span class="teacher-kicker">Teacher Dashboard</span>
            <h1>Welcome, {{ $teacher->name }}</h1>
            <p>{{ now()->format('l, d M Y') }} attendance and assigned student work in one place.</p>
            <div class="teacher-mobile-pulse">
                <span>{{ $attendanceCompletionPercent }}% attendance done</span>
                <strong>{{ $pendingAttendanceToday }} pending</strong>
            </div>
        </div>
        <div class="teacher-actions">
            @if($teacher->can_mark_attendance)
                <a href="{{ route('teacher.attendance.mark') }}" class="teacher-action primary">
                    <i class="fa-solid fa-calendar-check"></i>
                    <span>Add Today</span>
                </a>
            @endif
            <a href="{{ route('teacher.attendance') }}" class="teacher-action">
                <i class="fa-solid fa-table-list"></i>
                <span>Report</span>
            </a>
            <a href="{{ route('teacher.timetable') }}" class="teacher-action">
                <i class="fa-solid fa-clock"></i>
                <span>Timetable</span>
            </a>
        </div>
    </div>

    <div class="teacher-stat-grid">
        <div class="teacher-stat-card">
            <i class="fa-solid fa-user-graduate"></i>
            <div>
                <span>Total Students</span>
                <strong>{{ $totalStudents }}</strong>
            </div>
        </div>
        <div class="teacher-stat-card">
            <i class="fa-solid fa-user-check"></i>
            <div>
                <span>Active Students</span>
                <strong>{{ $activeStudents }}</strong>
            </div>
        </div>
        <div class="teacher-stat-card">
            <i class="fa-solid fa-clipboard-check"></i>
            <div>
                <span>Marked Today</span>
                <strong>{{ $todayAttendance }}</strong>
            </div>
        </div>
        <div class="teacher-stat-card">
            <i class="fa-solid {{ $teacher->can_view_pending_fees ? 'fa-indian-rupee-sign' : 'fa-lock' }}"></i>
            <div>
                <span>{{ $teacher->can_view_pending_fees ? 'Pending Fees' : 'Fee Access' }}</span>
                <strong>{{ $teacher->can_view_pending_fees ? '₹'.number_format($pendingFees, 0) : 'Restricted' }}</strong>
            </div>
        </div>
    </div>

    <div class="teacher-progress-panel">
        <div>
            <span>Today Attendance</span>
            <strong>{{ $attendanceCompletionPercent }}% complete</strong>
        </div>
        <div class="teacher-progress-track" aria-label="Today attendance completion">
            <div style="width: {{ min(100, $attendanceCompletionPercent) }}%"></div>
        </div>
        <small>{{ $todayAttendance }} marked out of {{ $totalStudents }} assigned students. {{ $pendingAttendanceToday }} pending.</small>
    </div>

    <div class="teacher-grid">
        <div class="teacher-panel">
            <div class="teacher-panel-head">
                <div>
                    <h2>Notifications</h2>
                    <p>Latest teacher updates</p>
                </div>
                @if($teacher->can_mark_attendance)
                    <a href="{{ route('teacher.attendance.mark') }}" class="teacher-link">Open Attendance</a>
                @endif
            </div>

            <div class="teacher-feed">
                @forelse($notifications as $notification)
                    <div class="teacher-feed-item">
                        <span class="teacher-feed-icon {{ $notification['type'] ?? 'info' }}">
                            <i class="fa-solid fa-bell"></i>
                        </span>
                        <div>
                            <strong>{{ $notification['title'] }}</strong>
                            <p>{{ $notification['message'] }}</p>
                            <div class="teacher-feed-meta">
                                <small>{{ \Carbon\Carbon::parse($notification['created_at'])->diffForHumans() }}</small>
                                @if(!empty($notification['action_url']))
                                    <a href="{{ $notification['action_url'] }}">Open</a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="teacher-empty">No notifications right now.</div>
                @endforelse
            </div>
        </div>

        <div class="teacher-panel">
            <div class="teacher-panel-head">
                <div>
                    <h2>Recent Students</h2>
                    <p>Assigned students only</p>
                </div>
                <a href="{{ route('teacher.students') }}" class="teacher-link">View All</a>
            </div>

            <div class="teacher-student-list">
                @forelse($recentStudents as $student)
                    <div class="teacher-student-item">
                        <div>
                            <strong>{{ $student->first_name }} {{ $student->last_name }}</strong>
                            <span>
                                @if(($student->program_type ?? 'coaching') === 'computer')
                                    {{ $student->course_name ?? 'Computer Course' }}{{ $student->course_duration ? ' | '.$student->course_duration : '' }}
                                @else
                                    {{ $student->class->name ?? '-' }}
                                @endif
                            </span>
                        </div>
                        <em>
                            @if($teacher->can_view_pending_fees)
                                ₹{{ number_format($student->pending_fees_sum ?? 0, 0) }}
                            @else
                                Restricted
                            @endif
                        </em>
                    </div>
                @empty
                    <div class="teacher-empty">No assigned students found.</div>
                @endforelse
            </div>
        </div>

        <div class="teacher-panel teacher-access-panel">
            <div class="teacher-panel-head">
                <div>
                    <h2>Teacher Access</h2>
                    <p>Current account permissions</p>
                </div>
            </div>
            <div class="teacher-access-list">
                <div>
                    <i class="fa-solid fa-check"></i>
                    <span>Allowed</span>
                    <strong>Attendance and assigned student view</strong>
                </div>
                <div>
                    <i class="fa-solid fa-lock"></i>
                    <span>Restricted</span>
                    <strong>Admin settings, fee edits, invoices, and private contact data</strong>
                </div>
                <div>
                    <i class="fa-solid fa-indian-rupee-sign"></i>
                    <span>Pending Fees</span>
                    <strong>{{ $pendingFeeStudents }} students currently have pending fees</strong>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
