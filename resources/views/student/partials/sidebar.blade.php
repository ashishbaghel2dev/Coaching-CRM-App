<aside class="student-sidebar">
    <div class="student-brand">
        <div class="student-brand-main">
            <img src="/logo.png" alt="Youth Group">
            <div>
                <h5>Student Portal</h5>
                <small>{{ auth()->user()->name }}</small>
            </div>
        </div>
        <a href="{{ route('logout') }}" class="student-logout-mobile" aria-label="Logout">
            <i class="fa-solid fa-right-from-bracket"></i>
        </a>
    </div>

    <nav class="student-nav">
        <a href="{{ route('student.dashboard') }}" class="{{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-gauge-high"></i> <span>Dashboard</span>
        </a>
        <a href="{{ route('student.fees') }}" class="{{ request()->routeIs('student.fees') ? 'active' : '' }}">
            <i class="fa-solid fa-file-invoice-dollar"></i> <span>Fees</span>
        </a>
        <a href="{{ route('student.attendance') }}" class="{{ request()->routeIs('student.attendance') ? 'active' : '' }}">
            <i class="fa-solid fa-calendar-check"></i> <span>Attendance</span>
        </a>
        <a href="{{ route('student.timetable') }}" class="{{ request()->routeIs('student.timetable') ? 'active' : '' }}">
            <i class="fa-solid fa-table-list"></i> <span>Timetable</span>
        </a>
        <a href="{{ route('student.invoices') }}" class="{{ request()->routeIs('student.invoices') ? 'active' : '' }}">
            <i class="fa-solid fa-receipt"></i> <span>Invoices</span>
        </a>
        <a href="{{ route('student.profile') }}" class="{{ request()->routeIs('student.profile*') ? 'active' : '' }}">
            <i class="fa-solid fa-user-pen"></i> <span>Profile</span>
        </a>
    </nav>
</aside>
