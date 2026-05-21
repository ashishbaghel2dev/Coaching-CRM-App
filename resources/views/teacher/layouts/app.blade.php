<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Teacher Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body class="font teacher-shell">
    @include('shared.toasts')

    <div class="content-wrapper" id="layout">
        @include('teacher.partials.sidebar')

        <div class="main">
            @include('admin.partials.navbar')
            <div class="teacher-page">
                @yield('content')
            </div>
        </div>
    </div>

    @php($mobileTeacherProfile = auth()->user()?->teacher)
    <nav class="teacher-mobile-nav" aria-label="Teacher quick navigation">
        <a href="{{ route('teacher.dashboard') }}" class="{{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-gauge-high"></i>
            <span>Home</span>
        </a>
        <a href="{{ route('teacher.students') }}" class="{{ request()->routeIs('teacher.students') ? 'active' : '' }}">
            <i class="fa-solid fa-user-graduate"></i>
            <span>Students</span>
        </a>
        @if($mobileTeacherProfile?->can_mark_attendance)
            <a href="{{ route('teacher.attendance.mark') }}" class="{{ request()->routeIs('teacher.attendance.mark') ? 'active' : '' }}">
                <i class="fa-solid fa-calendar-plus"></i>
                <span>Mark</span>
            </a>
        @endif
        <a href="{{ route('teacher.attendance') }}" class="{{ request()->routeIs('teacher.attendance') ? 'active' : '' }}">
            <i class="fa-solid fa-table-list"></i>
            <span>Report</span>
        </a>
        <a href="{{ route('teacher.timetable') }}" class="{{ request()->routeIs('teacher.timetable') ? 'active' : '' }}">
            <i class="fa-solid fa-clock"></i>
            <span>Time</span>
        </a>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
                new bootstrap.Tooltip(el);
            });
        });

        const toggleBtn = document.getElementById('toggleBtn');
        const layout = document.getElementById('layout');
        if (toggleBtn && layout) {
            toggleBtn.addEventListener('click', () => layout.classList.toggle('full-main'));
        }

        document.querySelectorAll('.accordion-header').forEach(button => {
            button.addEventListener('click', () => {
                const item = button.parentElement;
                document.querySelectorAll('.accordion-item').forEach(i => {
                    if (i !== item) i.classList.remove('active');
                });
                item.classList.toggle('active');
            });
        });
    </script>
</body>
</html>
