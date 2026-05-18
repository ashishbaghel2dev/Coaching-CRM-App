@php
    $teacherProfile = $teacher ?? auth()->user()->teacher;
    $attendanceOpen = request()->routeIs('teacher.attendance', 'teacher.attendance.mark');
@endphp

<aside class="sidebar teacher-sidebar">
    <div class="sidebar-brand teacher-brand">
        <img src="/logo.png" alt="Youth Group">
        <div>
            <strong>Teacher Panel</strong>
            <span>{{ $teacherProfile?->name ?? auth()->user()->name ?? 'Teacher' }}</span>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="sidebar-section">Work</div>
        <ul class="nav-links">
            <li class="accordion-item {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}">
                <button class="accordion-header" type="button">
                    <i class="fa-solid fa-gauge-high"></i>
                    <span>Dashboard</span>
                    <i class="fa-solid fa-chevron-down arrow"></i>
                </button>
                <ul class="submenu">
                    <li><a href="{{ route('teacher.dashboard') }}" class="{{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}">Overview</a></li>
                </ul>
            </li>

            <li class="accordion-item {{ request()->routeIs('teacher.students', 'teacher.timetable') ? 'active' : '' }}">
                <button class="accordion-header" type="button">
                    <i class="fa-solid fa-user-graduate"></i>
                    <span>Students</span>
                    <i class="fa-solid fa-chevron-down arrow"></i>
                </button>
                <ul class="submenu">
                    <li><a href="{{ route('teacher.students') }}" class="{{ request()->routeIs('teacher.students') ? 'active' : '' }}">Student Directory</a></li>
                    <li><a href="{{ route('teacher.timetable') }}" class="{{ request()->routeIs('teacher.timetable') ? 'active' : '' }}">My Timetable</a></li>
                </ul>
            </li>

            <li class="accordion-item {{ $attendanceOpen ? 'active' : '' }}">
                <button class="accordion-header" type="button">
                    <i class="fa-solid fa-calendar-check"></i>
                    <span>Attendance</span>
                    <i class="fa-solid fa-chevron-down arrow"></i>
                </button>
                <ul class="submenu">
                    @if($teacherProfile?->can_mark_attendance)
                        <li><a href="{{ route('teacher.attendance.mark') }}" class="{{ request()->routeIs('teacher.attendance.mark') ? 'active' : '' }}">Add Today</a></li>
                    @endif
                    <li><a href="{{ route('teacher.attendance') }}" class="{{ request()->routeIs('teacher.attendance') ? 'active' : '' }}">Report</a></li>
                </ul>
            </li>
        </ul>

        @if($teacherProfile?->can_view_pending_fees)
            <div class="sidebar-section">Fees</div>
            <ul class="nav-links">
                <li class="accordion-item {{ request('fee_status') === 'pending' ? 'active' : '' }}">
                    <button class="accordion-header" type="button">
                        <i class="fa-solid fa-indian-rupee-sign"></i>
                        <span>Fees</span>
                        <i class="fa-solid fa-chevron-down arrow"></i>
                    </button>
                    <ul class="submenu">
                        <li><a href="{{ route('teacher.students', ['fee_status' => 'pending']) }}" class="{{ request('fee_status') === 'pending' ? 'active' : '' }}">Pending Fees</a></li>
                    </ul>
                </li>
            </ul>
        @endif
    </nav>
</aside>
