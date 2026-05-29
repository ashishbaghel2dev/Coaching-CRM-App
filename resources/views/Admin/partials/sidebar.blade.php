@php
    $menuGroups = [
        [
            'label' => 'Main',
            'items' => [
                [
                    'title' => 'Dashboard',
                    'icon' => 'fa-solid fa-gauge-high',
                    'active' => request()->routeIs('dashboard') || request()->routeIs('admin.analysis.*') || request()->routeIs('notifications.*') || request()->routeIs('admin.guide.*'),
                    'links' => [
                        ['label' => 'Overview', 'route' => route('dashboard'), 'active' => request()->routeIs('dashboard')],
                        ['label' => 'Detailed Analysis', 'route' => route('admin.analysis.index'), 'active' => request()->routeIs('admin.analysis.*')],
                        ['label' => 'Student Queries', 'route' => route('student-queries.index'), 'active' => request()->routeIs('student-queries.*')],
                        ['label' => 'Notifications', 'route' => route('notifications.index'), 'active' => request()->routeIs('notifications.*')],
                        ['label' => 'Application Guide', 'route' => route('admin.guide.index'), 'active' => request()->routeIs('admin.guide.*')],
                    ],
                ],
            ],
        ],
        [
            'label' => 'Students',
            'items' => [
                [
                    'title' => 'Coaching',
                    'icon' => 'fa-solid fa-users',
                    'active' => request()->routeIs('students.*', 'classes.*') && request('program_type', 'coaching') !== 'computer',
                    'links' => [
                        ['label' => 'Coaching Students', 'route' => route('students.index', ['program_type' => 'coaching']), 'active' => request()->routeIs('students.index') && request('program_type', 'coaching') !== 'computer'],
                        ['label' => 'Sibling Student Details', 'route' => route('students.sibling-report'), 'active' => request()->routeIs('students.sibling-report')],
                        ['label' => 'Manage Classes', 'route' => route('classes.index'), 'active' => request()->routeIs('classes.*')],
                        ['label' => 'Add Student', 'route' => route('students.create'), 'active' => request()->routeIs('students.create')],
                        ['label' => 'Import Students', 'route' => route('students.import.form'), 'active' => request()->routeIs('students.import.*')],
                    ],
                ],
                [
                    'title' => 'Computer',
                    'icon' => 'fa-solid fa-computer',
                    'active' => request('program_type') === 'computer' || request()->routeIs('attendance.computer.*'),
                    'links' => [
                        ['label' => 'Computer Students', 'route' => route('students.index', ['program_type' => 'computer']), 'active' => request()->routeIs('students.index') && request('program_type') === 'computer'],
                        ['label' => 'Computer Attendance', 'route' => route('attendance.computer.index'), 'active' => request()->routeIs('attendance.computer.index')],
                        ['label' => 'Monthly Computer Attendance', 'route' => route('attendance.computer.monthly-report'), 'active' => request()->routeIs('attendance.computer.monthly-report')],
                        ['label' => 'Add Attendance', 'route' => route('attendance.computer.create'), 'active' => request()->routeIs('attendance.computer.create')],
                        ['label' => 'Computer Fees', 'route' => route('fees.index', ['program_type' => 'computer']), 'active' => request()->routeIs('fees.index') && request('program_type') === 'computer'],
                        ['label' => 'Bulk Fees', 'route' => route('fees.bulk.form', ['program_type' => 'computer']), 'active' => request()->routeIs('fees.bulk.*') && request('program_type') === 'computer'],
                        ['label' => 'Computer Bills', 'route' => route('invoices.students', ['program_type' => 'computer']), 'active' => request()->routeIs('invoices.students') && request('program_type') === 'computer'],
                        ['label' => 'Email Bills', 'route' => route('invoices.email-student-bills', ['program_type' => 'computer']), 'active' => request()->routeIs('invoices.email-student-bills*') && request('program_type') === 'computer'],
                    ],
                ],
            ],
        ],
        [
            'label' => 'Operations',
            'items' => [
                [
                    'title' => 'Teachers',
                    'icon' => 'fa-solid fa-chalkboard-user',
                    'active' => request()->routeIs('teachers.*'),
                    'links' => [
                        ['label' => 'All Teachers', 'route' => route('teachers.index'), 'active' => request()->routeIs('teachers.index')],
                        ['label' => 'Add Teacher', 'route' => route('teachers.create'), 'active' => request()->routeIs('teachers.create')],
                        ['label' => 'Teacher Trash', 'route' => route('teachers.trash.index'), 'active' => request()->routeIs('teachers.trash.*')],
                    ],
                ],
                [
                    'title' => 'Fees',
                    'icon' => 'fa-solid fa-indian-rupee-sign',
                    'active' => request()->routeIs('fees.*', 'invoices.*') && request('program_type', 'coaching') !== 'computer',
                    'links' => [
                        ['label' => 'Coaching Fees', 'route' => route('fees.index', ['program_type' => 'coaching']), 'active' => request()->routeIs('fees.index') && request('program_type', 'coaching') !== 'computer'],
                        ['label' => 'Generate Bulk Fees', 'route' => route('fees.bulk.form', ['program_type' => 'coaching']), 'active' => request()->routeIs('fees.bulk.*') && request('program_type', 'coaching') !== 'computer'],
                        ['label' => 'Coaching Invoices', 'route' => route('invoices.students', ['program_type' => 'coaching']), 'active' => request()->routeIs('invoices.students') && request('program_type', 'coaching') !== 'computer'],
                        ['label' => 'Email Student Bills', 'route' => route('invoices.email-student-bills', ['program_type' => 'coaching']), 'active' => request()->routeIs('invoices.email-student-bills*') && request('program_type', 'coaching') !== 'computer'],
                    ],
                ],
                [
                    'title' => 'Academics',
                    'icon' => 'fa-solid fa-calendar-check',
                    'active' => request()->routeIs('attendance.*', 'timetables.*', 'time-slots.*'),
                    'links' => [
                        ['label' => 'Attendance Report', 'route' => route('attendance.index'), 'active' => request()->routeIs('attendance.index')],
                        ['label' => 'Monthly Attendance', 'route' => route('attendance.monthly-report'), 'active' => request()->routeIs('attendance.monthly-report')],
                        ['label' => 'Add Attendance', 'route' => route('attendance.create'), 'active' => request()->routeIs('attendance.create')],
                        ['label' => 'Assigned Timetables', 'route' => route('timetables.index'), 'active' => request()->routeIs('timetables.index')],
                        ['label' => 'Create Timetable', 'route' => route('timetables.create'), 'active' => request()->routeIs('timetables.create')],
                        ['label' => 'Time Slots', 'route' => route('time-slots.create'), 'active' => request()->routeIs('time-slots.*')],
                    ],
                ],
            ],
        ],
        [
            'label' => 'System',
            'items' => [
                [
                    'title' => 'Settings',
                    'icon' => 'fa-solid fa-gear',
                    'active' => request()->routeIs('admin.profile.*', 'admin.profile-requests.*', 'admin.credentials.*', 'status.*', 'maintenance.*', 'mail-settings.*'),
                    'links' => [
                        ['label' => 'Admin Profile', 'route' => route('admin.profile.edit'), 'active' => request()->routeIs('admin.profile.*')],
                        ['label' => 'Account Credentials', 'route' => route('admin.credentials.index'), 'active' => request()->routeIs('admin.credentials.*')],
                        ['label' => 'Profile Requests', 'route' => route('admin.profile-requests.index'), 'active' => request()->routeIs('admin.profile-requests.*')],
                        ['label' => 'Status Management', 'route' => route('status.index'), 'active' => request()->routeIs('status.*')],
                        ['label' => 'SMTP Settings', 'route' => route('mail-settings.edit'), 'active' => request()->routeIs('mail-settings.*')],
                        ['label' => 'Maintenance', 'route' => route('maintenance.index'), 'active' => request()->routeIs('maintenance.*')],
                    ],
                ],
                [
                    'title' => 'Trash Data',
                    'icon' => 'fa-solid fa-file-circle-xmark',
                    'active' => request()->routeIs('students.trash.*', 'fees.trash.*', 'teachers.trash.*'),
                    'links' => [
                        ['label' => 'Student Trash', 'route' => route('students.trash.index'), 'active' => request()->routeIs('students.trash.*')],
                        ['label' => 'Fees Trash', 'route' => route('fees.trash.index'), 'active' => request()->routeIs('fees.trash.*')],
                        ['label' => 'Teacher Trash', 'route' => route('teachers.trash.index'), 'active' => request()->routeIs('teachers.trash.*')],
                    ],
                ],
            ],
        ],
    ];
@endphp

<aside class="sidebar">
    <div class="sidebar-brand">
        <img src="/logo.png" alt="Youth Group">
        <div>
            <strong>Youth Group</strong>
            <span>Admin Panel</span>
        </div>
    </div>

    <nav class="sidebar-nav" aria-label="Admin navigation">
        @foreach($menuGroups as $group)
            <div class="sidebar-section">{{ $group['label'] }}</div>

            @foreach($group['items'] as $item)
                <div class="accordion-item {{ $item['active'] ? 'active' : '' }}">
                    <button class="accordion-header" type="button">
                        <i class="{{ $item['icon'] }}"></i>
                        <span>{{ $item['title'] }}</span>
                        <i class="fa-solid fa-chevron-down arrow"></i>
                    </button>

                    <ul class="submenu">
                        @foreach($item['links'] as $link)
                            <li>
                                <a href="{{ $link['route'] }}" class="{{ $link['active'] ? 'active' : '' }}">
                                    {{ $link['label'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        @endforeach
    </nav>
</aside>
