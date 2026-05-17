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
    </style>
</head>
<body>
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

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
