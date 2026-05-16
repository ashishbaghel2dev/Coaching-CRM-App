<div class="sidebar">
    @php($teacherProfile = $teacher ?? auth()->user()->teacher)
    <div class="logo">
        <img src="/logo.png" alt="" class="img-fluid">
    </div>

    <div class="logo-text">
        <h3>Teacher Panel</h3>
    </div>

    <hr class="light-hr">

    <ul class="nav-links">
        <li class="accordion-item active">
            <button class="accordion-header">
                <i class="fa-solid fa-gauge-high"></i>
                <span>Dashboard</span>
                <i class="fa-solid fa-chevron-down arrow"></i>
            </button>
            <ul class="submenu">
                <li><a href="{{ route('teacher.dashboard') }}">Overview</a></li>
            </ul>
        </li>

        <li class="accordion-item">
            <button class="accordion-header">
                <i class="fa-solid fa-users"></i>
                <span>Students</span>
                <i class="fa-solid fa-chevron-down arrow"></i>
            </button>
            <ul class="submenu">
                <li><a href="{{ route('teacher.students') }}">Student Directory</a></li>
                <li><a href="{{ route('teacher.timetable') }}">My Timetable</a></li>
                <li><a href="{{ route('teacher.attendance') }}">Attendance Report</a></li>
                @if($teacherProfile?->can_mark_attendance)
                    <li><a href="{{ route('teacher.attendance.mark') }}">Add Attendance</a></li>
                @endif
            </ul>
        </li>

        @if($teacherProfile?->can_view_pending_fees)
        <li class="accordion-item">
            <button class="accordion-header">
                <i class="fa-solid fa-indian-rupee-sign"></i>
                <span>Fees</span>
                <i class="fa-solid fa-chevron-down arrow"></i>
            </button>
            <ul class="submenu">
                <li><a href="{{ route('teacher.students', ['fee_status' => 'pending']) }}">Pending Fees</a></li>
            </ul>
        </li>
        @endif
    </ul>
</div>
