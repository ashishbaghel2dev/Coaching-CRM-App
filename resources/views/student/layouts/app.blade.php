<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Student Portal')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <style>
        body {
            background: rgba(245, 245, 245, 0.62);
            font-family: "Quicksand", sans-serif;
        }

        .student-shell {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .student-sidebar {
            background: #021a53;
            color: #e5e7eb;
            padding: 14px 14px 10px;
            position: sticky;
            top: 0;
            z-index: 101;
        }

        .student-brand {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 12px;
        }

        .student-brand-main {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .student-brand img {
            width: 42px;
            height: 42px;
            object-fit: contain;
            border-radius: 8px;
            background: #fff;
            padding: 3px;
        }

        .student-brand h5 {
            color: #fff;
            margin: 0;
            font-size: 16px;
        }

        .student-brand small {
            color: #c7d2fe;
            display: block;
            max-width: 170px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .student-logout-mobile {
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.35);
            border-radius: 7px;
            padding: 8px 10px;
            text-decoration: none;
        }

        .student-nav {
            display: grid;
            grid-auto-flow: column;
            grid-auto-columns: minmax(82px, 1fr);
            gap: 8px;
            overflow-x: auto;
            padding-bottom: 4px;
            scrollbar-width: none;
        }

        .student-nav::-webkit-scrollbar {
            display: none;
        }

        .student-nav a {
            color: #cbd5e1;
            background: rgba(255, 255, 255, 0.06);
            text-decoration: none;
            padding: 9px 8px;
            border-radius: 8px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 5px;
            font-size: 12px;
            min-height: 62px;
            text-align: center;
        }

        .student-nav a i {
            font-size: 17px;
        }

        .student-nav a.active,
        .student-nav a:hover {
            background: #ffffff;
            color: #000000;
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.35);
        }

        .student-main {
            padding: 14px;
            padding-bottom: 86px;
            min-width: 0;
        }

        .student-topbar {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 14px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 14px;
        }

        .student-topbar h4 {
            font-size: 20px;
            line-height: 1.2;
        }

        .student-topbar p {
            font-size: 13px;
        }

        .student-topbar .btn {
            display: none;
        }

        .student-topbar-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .portal-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 14px;
            box-shadow: 0 6px 18px rgba(2, 26, 83, 0.05);
        }

        .student-dashboard-hero {
            align-items: center;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            box-shadow: 0 8px 22px rgba(2, 26, 83, 0.06);
            display: flex;
            gap: 12px;
            justify-content: space-between;
            padding: 16px;
        }

        .student-dashboard-hero span {
            color: #2563eb;
            display: block;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .student-dashboard-hero h3 {
            color: #0f172a;
            font-size: 22px;
            font-weight: 800;
            margin: 3px 0;
        }

        .student-dashboard-hero p {
            color: #64748b;
            margin: 0;
        }

        .student-metric-card {
            align-items: center;
            display: flex;
            gap: 10px;
            min-height: 88px;
        }

        .student-metric-card > i {
            align-items: center;
            background: #eff6ff;
            border-radius: 8px;
            color: #2563eb;
            display: inline-flex;
            flex: 0 0 auto;
            height: 38px;
            justify-content: center;
            width: 38px;
        }

        .student-progress-card strong {
            color: #021a53;
            font-size: 18px;
        }

        .student-progress-track {
            background: #eef2f7;
            border-radius: 999px;
            height: 12px;
            margin-bottom: 8px;
            overflow: hidden;
        }

        .student-progress-track > div {
            background: #2563eb;
            border-radius: 999px;
            height: 100%;
        }

        .student-profile-grid {
            display: grid;
            gap: 14px;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .student-profile-grid label {
            min-width: 0;
        }

        .student-profile-grid label span {
            color: #334155;
            display: block;
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .student-profile-wide {
            grid-column: 1 / -1;
        }

        .student-save-bar {
            align-items: center;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            bottom: 14px;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.14);
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 14px;
            padding: 12px;
            position: sticky;
            z-index: 20;
        }

        .metric-value {
            font-size: 22px;
            font-weight: 700;
            color: #021a53;
            line-height: 1.2;
        }

        .student-main .table-responsive {
            border-radius: 8px;
        }

        .student-main table {
            min-width: 640px;
        }

        .student-main .form-control,
        .student-main .form-select,
        .student-main .btn {
            min-height: 40px;
        }

        .student-action-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }

        .student-action-row .btn {
            width: 100%;
        }

        .student-section-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 14px;
        }

        .student-section-head h5 {
            font-size: 17px;
        }

        .student-section-head .btn {
            white-space: nowrap;
        }

        @media (min-width: 900px) {
            .student-shell {
                display: grid;
                grid-template-columns: 250px 1fr;
            }

            .student-sidebar {
                min-height: 100vh;
                height: 100vh;
                padding: 25px 15px;
                display: flex;
                flex-direction: column;
            }

            .student-brand {
                display: block;
                text-align: center;
                margin-bottom: 20px;
            }

            .student-brand-main {
                display: block;
            }

            .student-brand img {
                width: 90px;
                height: auto;
                margin-bottom: 10px;
            }

            .student-brand h5 {
                font-size: 20px;
            }

            .student-brand small {
                max-width: 100%;
            }

            .student-logout-mobile {
                display: none;
            }

            .student-nav {
                display: block;
                overflow: visible;
            }

            .student-nav a {
                flex-direction: row;
                justify-content: flex-start;
                min-height: 0;
                padding: 12px 15px;
                margin-bottom: 6px;
                font-size: 15px;
                gap: 12px;
            }

            .student-main {
                padding: 24px;
                height: 100vh;
                overflow: auto;
            }

            .student-topbar {
                align-items: center;
                padding: 16px 18px;
                margin-bottom: 22px;
            }

            .student-topbar h4 {
                font-size: 24px;
            }

            .student-topbar p {
                font-size: 15px;
            }

            .student-topbar .btn {
                display: inline-flex;
            }

            .portal-card {
                padding: 18px;
            }

            .metric-value {
                font-size: 26px;
            }

            .student-action-row {
                display: flex;
                width: auto;
            }

            .student-action-row .btn {
                width: auto;
            }

            .student-section-head h5 {
                font-size: 20px;
            }
        }

        .student-mobile-nav {
            align-items: center;
            background: rgba(255, 255, 255, 0.96);
            border-top: 1px solid #e5e7eb;
            bottom: 0;
            box-shadow: 0 -10px 28px rgba(15, 23, 42, 0.12);
            display: grid;
            gap: 2px;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            left: 0;
            padding: 8px 8px max(8px, env(safe-area-inset-bottom));
            position: fixed;
            right: 0;
            z-index: 200;
        }

        .student-mobile-nav a {
            align-items: center;
            border-radius: 8px;
            color: #64748b;
            display: inline-flex;
            flex-direction: column;
            font-size: 10px;
            font-weight: 800;
            gap: 4px;
            justify-content: center;
            min-height: 52px;
            text-decoration: none;
        }

        .student-mobile-nav a i {
            font-size: 16px;
        }

        .student-mobile-nav a.active {
            background: #eff6ff;
            color: #2563eb;
        }

        @media (min-width: 900px) {
            .student-mobile-nav {
                display: none;
            }
        }

        @media (max-width: 640px) {
            .student-sidebar {
                padding-bottom: 10px;
            }

            .student-nav {
                display: none;
            }

            .student-topbar {
                padding: 12px;
            }

            .student-topbar h4 {
                font-size: 18px;
            }

            .student-topbar p {
                font-size: 12px;
            }

            .student-dashboard-hero {
                align-items: stretch;
                flex-direction: column;
                padding: 14px;
            }

            .student-dashboard-hero .btn {
                width: 100%;
            }

            .student-dashboard-hero h3 {
                font-size: 20px;
            }

            .student-metric-card {
                align-items: flex-start;
                gap: 8px;
                min-height: 92px;
                padding: 12px;
            }

            .student-metric-card > i {
                height: 32px;
                width: 32px;
            }

            .metric-value {
                font-size: 19px;
                overflow-wrap: anywhere;
            }

            .student-section-head {
                align-items: flex-start;
                flex-direction: column;
                gap: 8px;
            }

            .student-section-head .btn {
                width: 100%;
            }

            .student-profile-grid {
                grid-template-columns: 1fr;
            }

            .student-save-bar {
                bottom: 82px;
                flex-direction: column-reverse;
            }

            .student-save-bar .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    @include('shared.toasts')

    <div class="student-shell">
        @include('student.partials.sidebar')
        <main class="student-main">
            <div class="student-topbar">
                <div>
                    <h4 class="mb-0">@yield('page_title', 'Student Portal')</h4>
                    <p class="text-muted mb-0">@yield('page_subtitle', 'Your coaching records in one place')</p>
                </div>
                <ul class="navbar-nav student-topbar-actions">
                    @include('shared.notification-dropdown')
                    <li><a href="{{ route('logout') }}" class="btn btn-outline-danger btn-sm">Logout</a></li>
                </ul>
            </div>

            @yield('content')
        </main>
    </div>
    <nav class="student-mobile-nav" aria-label="Student quick navigation">
        <a href="{{ route('student.dashboard') }}" class="{{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-gauge-high"></i>
            <span>Home</span>
        </a>
        <a href="{{ route('student.fees') }}" class="{{ request()->routeIs('student.fees') ? 'active' : '' }}">
            <i class="fa-solid fa-file-invoice-dollar"></i>
            <span>Fees</span>
        </a>
        <a href="{{ route('student.attendance') }}" class="{{ request()->routeIs('student.attendance') ? 'active' : '' }}">
            <i class="fa-solid fa-calendar-check"></i>
            <span>Attend</span>
        </a>
        <a href="{{ route('student.timetable') }}" class="{{ request()->routeIs('student.timetable') ? 'active' : '' }}">
            <i class="fa-solid fa-table-list"></i>
            <span>Time</span>
        </a>
        <a href="{{ route('student.invoices') }}" class="{{ request()->routeIs('student.invoices') ? 'active' : '' }}">
            <i class="fa-solid fa-receipt"></i>
            <span>Bills</span>
        </a>
        <a href="{{ route('student.profile') }}" class="{{ request()->routeIs('student.profile*') ? 'active' : '' }}">
            <i class="fa-solid fa-user-pen"></i>
            <span>Profile</span>
        </a>
    </nav>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
