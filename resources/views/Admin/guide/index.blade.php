@extends('admin.layouts.app')

@section('title', 'Application Guide')

@section('content')
@php
    $modules = [
        [
            'title' => 'Dashboard & Analysis',
            'icon' => 'fa-solid fa-chart-line',
            'who' => 'Admin',
            'purpose' => 'Institute ka overall health check karne ke liye: students, teachers, fees, attendance, pending work aur notifications.',
            'features' => [
                'Student count, active students, coaching/computer split',
                'Fee collected, pending, partial paid overview',
                'Today attendance summary',
                'Recent fees, recent students, and system notifications',
                'Detailed analysis for class/course/teacher/fees breakdown',
            ],
            'workflow' => [
                'Login ke baad Dashboard open karein.',
                'Top cards me students, teachers, fees aur attendance ka overview check karein.',
                'Pending attendance notification aaye to attendance page open karein.',
                'Detailed Analysis page se class/course wise report verify karein.',
            ],
            'tips' => [
                'Fee numbers partial payment ke remaining balance ke hisab se check karein.',
                'Agar dashboard old data dikha raha ho to Settings > Maintenance > Clear All Cache use karein.',
            ],
        ],
        [
            'title' => 'Student Management',
            'icon' => 'fa-solid fa-user-graduate',
            'who' => 'Admin',
            'purpose' => 'Coaching aur computer-class students ka complete profile, login, class/course, image, import/export aur trash manage karna.',
            'features' => [
                'Add coaching or computer student',
                'Auto-suggest Student ID and Admission Number',
                'Student image upload and preview',
                'Sibling/family billing group',
                'CSV/XLSX import and CSV export',
                'Soft delete, restore, permanent delete',
            ],
            'workflow' => [
                'Students > Add Student open karein.',
                'Student Type select karein: Coaching ya Computer Classes.',
                'Suggested Student ID aur Admission No verify karein. Zarurat ho to manually edit kar sakte hain.',
                'Personal, parent, contact, class/course aur login details fill karein.',
                'Student image upload karein. Preview sahi dikh raha hai ya nahi check karein.',
                'Create Student click karein, phir student list me record verify karein.',
            ],
            'tips' => [
                'Computer student ke liye class field automatically not applicable hoti hai.',
                'Coaching student ke liye computer course/duration not applicable hota hai.',
                'Username student aur user table dono me unique hona chahiye.',
                'Import ke baad random records open karke class/course mapping verify karein.',
            ],
        ],
        [
            'title' => 'Teacher Management',
            'icon' => 'fa-solid fa-chalkboard-user',
            'who' => 'Admin',
            'purpose' => 'Teachers ka profile, login, assigned class/student access, salary aur attendance permissions manage karna.',
            'features' => [
                'Add/edit teacher profile',
                'Last employee ID reference on add form',
                'Coaching teacher class access',
                'Computer teacher individual student access',
                'Attendance view/mark permission',
                'Pending fee visibility permission',
                'Salary payment history',
            ],
            'workflow' => [
                'Teachers > Add Teacher open karein.',
                'Employee Code fill karein. Last Employee ID reference se next code decide karein.',
                'Teacher Type select karein.',
                'Coaching teacher ke liye class access select karein.',
                'Computer teacher ke liye individual students select karein.',
                'Attendance and pending fees permissions set karein.',
                'Teacher login se verify karein ki sirf assigned students/classes hi dikh rahe hain.',
            ],
            'tips' => [
                'Experience Years me 09 jaise values valid hain.',
                'Teacher access wrong set hoga to attendance/timetable me students missing ya extra dikh sakte hain.',
                'Inactive teacher login blocked behavior verify karein.',
            ],
        ],
        [
            'title' => 'Fees & Partial Payments',
            'icon' => 'fa-solid fa-indian-rupee-sign',
            'who' => 'Admin',
            'purpose' => 'Student fees create, update, partial payment, remaining balance, paid date, mode aur payment history track karna.',
            'features' => [
                'Single student fee add/update',
                'Bulk fee assignment',
                'Paid, unpaid, partial paid status',
                'Student paid amount and remaining balance',
                'Payment mode, reference, paid date',
                'Payment history for additional payments',
            ],
            'workflow' => [
                'Student profile ya fees list se Add Fees/Edit Fees open karein.',
                'Amount, discount, month, fees group/type fill karein.',
                'Agar student ne partial amount diya hai to Student Paid me amount fill karein.',
                'Example: amount 1000, paid 400. System balance 600 aur status Partial Paid karega.',
                'Payment type, reference aur paid date fill karein.',
                'Save ke baad fee list aur student portal dono me paid/balance verify karein.',
            ],
            'tips' => [
                'Paid status choose karke paid amount blank chhodne par full net amount paid maana jayega.',
                'Unpaid status par paid amount, payment date aur payment mode reset ho sakte hain.',
                'Partial records pending bill me remaining balance ke saath include hote hain.',
            ],
        ],
        [
            'title' => 'Bills, PDF & Email',
            'icon' => 'fa-solid fa-file-pdf',
            'who' => 'Admin and Student',
            'purpose' => 'Pending/partial fee bills ko PDF preview, download, bulk ZIP aur HTML email ke through share karna.',
            'features' => [
                'Single bill preview/download',
                'Student portal bill preview/download',
                'Bulk selected bills as ZIP',
                'No permanent PDF storage for new bulk downloads',
                'Email selected student bills in HTML',
                'Bill template includes institute address, email, and mobile',
            ],
            'workflow' => [
                'Fees > Coaching Invoices ya Computer Bills open karein.',
                'Students with pending/partial fees list me dikhenge.',
                'Single button se individual bill preview karein.',
                'Multiple students select karke Generate Selected Bills click karein.',
                'Preview page par list verify karein, phir Download All Bills ZIP click karein.',
                'Email Student Bills page par students select karke Send Bill Email click karein.',
            ],
            'tips' => [
                'Email send karne ke liye MAIL_MAILER=smtp aur SMTP settings correct honi chahiye.',
                'Old stored PDFs remove karne ke liye Maintenance page use karein.',
                'Student portal me bill only current pending/partial balance ka hota hai.',
            ],
        ],
        [
            'title' => 'Attendance',
            'icon' => 'fa-solid fa-calendar-check',
            'who' => 'Admin and Teacher',
            'purpose' => 'Student attendance mark aur review karna. Teacher ko restricted access milta hai.',
            'features' => [
                'Admin day-wise attendance',
                'Computer attendance section',
                'Teacher attendance dashboard',
                'Teacher current-day only attendance marking',
                'Present, Absent, Leave status',
                'Student attendance view',
            ],
            'workflow' => [
                'Admin: Attendance > Add Attendance open karein.',
                'Class/date select karke students ka status mark karein.',
                'Teacher: Teacher portal > Attendance > Add Today open karein.',
                'Teacher only current date attendance save kar sakta hai.',
                'Attendance report me date/month/status filter se records verify karein.',
            ],
            'tips' => [
                'Teacher previous/future date update nahi kar sakta.',
                'Teacher ko sirf assigned class/student hi dikhne chahiye.',
                'Same date attendance dobara save karne par status update hona chahiye duplicate create nahi.',
            ],
        ],
        [
            'title' => 'Timetable',
            'icon' => 'fa-solid fa-table-list',
            'who' => 'Admin, Teacher, Student',
            'purpose' => 'Subject, teacher, time slot aur students ko schedule me assign karna.',
            'features' => [
                'Time slot management',
                'Teacher based student filtering',
                'Subject/day/slot assignment',
                'Teacher timetable view',
                'Student simplified timetable view',
            ],
            'workflow' => [
                'Time Slots page se timing create karein.',
                'Timetable > Create Timetable open karein.',
                'Teacher select karein. Students list selected teacher ke access ke hisab se filter hogi.',
                'Subject, day, slot select karein aur students assign karein.',
                'Teacher aur student portal me timetable verify karein.',
            ],
            'tips' => [
                'Agar student list empty hai to teacher access settings check karein.',
                'Student timetable me only subject, teacher, timing aur classmates dikhte hain.',
            ],
        ],
        [
            'title' => 'Student Portal',
            'icon' => 'fa-solid fa-user',
            'who' => 'Student',
            'purpose' => 'Student ko apna dashboard, fees, bill, attendance, timetable aur profile request status dekhne ke liye.',
            'features' => [
                'Student dashboard',
                'Fee records and pending balance',
                'Bill preview/download',
                'Attendance history',
                'Timetable view',
                'Profile update request',
                'Restricted fields read-only',
            ],
            'workflow' => [
                'Student login karein.',
                'Dashboard par paid, pending aur attendance summary check karein.',
                'Fees page par paid/partial/unpaid details dekhein.',
                'View Bill se PDF preview/download karein.',
                'Profile page se allowed changes request karein.',
            ],
            'tips' => [
                'Email, mobile, father number, class, course, duration jaise fields read-only hain.',
                'Profile update request pending hone par status red text me dikhega.',
            ],
        ],
        [
            'title' => 'Maintenance & Settings',
            'icon' => 'fa-solid fa-screwdriver-wrench',
            'who' => 'Admin',
            'purpose' => 'System cleanup, cache clear, profile requests, credentials, status aur old bill file cleanup manage karna.',
            'features' => [
                'Clear all Laravel cache',
                'Clear config/view/route cache separately',
                'Delete stored bill PDFs/ZIPs',
                'Delete temporary bill files',
                'Manage profile requests',
                'Manage account credentials and statuses',
            ],
            'workflow' => [
                'Settings > Maintenance open karein.',
                '.env change ke baad Clear All Cache ya Clear Config click karein.',
                'Old bill files count and size check karein.',
                'Delete Stored Bills ya Delete Temp Bills use karein.',
                'Profile Requests page me student requests approve/reject karein.',
            ],
            'tips' => [
                'Maintenance delete buttons database records delete nahi karte, sirf PDF/ZIP bill files delete karte hain.',
                'SMTP settings change karne ke baad Clear Config zaroor karein.',
            ],
        ],
    ];
@endphp

<style>
    .guide-hero {
        border: 1px solid #dce5ef;
        border-radius: 8px;
        background: #fff;
        padding: 22px;
    }

    .guide-hero h5,
    .guide-module h5 {
        color: #111827;
    }

    .guide-module {
        border: 1px solid #e5ecf5;
        border-radius: 8px;
        background: #fff;
        height: 100%;
    }

    .guide-icon {
        width: 50px;
        height: 50px;
        border-radius: 8px;
        background: #eef6ff;
        color: #0056b3;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 20px;
    }

    .guide-pill {
        display: inline-flex;
        align-items: center;
        min-height: 26px;
        padding: 4px 9px;
        border-radius: 6px;
        background: #f1f5f9;
        color: #334155;
        font-size: 12px;
        font-weight: 700;
    }

    .guide-list {
        margin: 0;
        padding-left: 18px;
    }

    .guide-list li {
        margin-bottom: 5px;
    }

    .guide-section-title {
        font-size: 13px;
        color: #0056b3;
        font-weight: 800;
        margin: 14px 0 6px;
        text-transform: uppercase;
    }
</style>

<div class="container-fluid">
    <div class="student-detail-header">
        <div>
            <h4>Application Guide</h4>
            <p class="breadcrum">Dashboard / Application Guide</p>
        </div>
    </div>

    <div class="guide-hero mb-4">
        <div class="row g-3 align-items-center">
            <div class="col-lg-8">
                <span class="guide-pill mb-2">Staff Manual</span>
                <h5 class="mb-2">Youth Group Coaching App ka detailed use guide</h5>
                <p class="text-muted mb-0">
                    Is page me app ke modules, unka purpose, important features, workflow aur practical tips diye gaye hain.
                    New staff ko training dene aur daily operations ko standardize karne ke liye use karein.
                </p>
            </div>
            <div class="col-lg-4">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                    <a href="{{ route('students.create') }}" class="fee-btn">Add Student</a>
                    <a href="{{ route('invoices.email-student-bills') }}" class="login-detail-btn">Email Bills</a>
                    <a href="{{ route('maintenance.index') }}" class="login-detail-btn">Maintenance</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        @foreach($modules as $module)
            <div class="col-xl-6">
                <div class="guide-module p-3">
                    <div class="d-flex gap-3">
                        <div class="guide-icon">
                            <i class="{{ $module['icon'] }}"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <h5 class="mb-0">{{ $module['title'] }}</h5>
                                <span class="guide-pill">{{ $module['who'] }}</span>
                            </div>
                            <p class="text-muted mb-2">{{ $module['purpose'] }}</p>

                            <div class="guide-section-title">Main Features</div>
                            <ul class="guide-list">
                                @foreach($module['features'] as $feature)
                                    <li>{{ $feature }}</li>
                                @endforeach
                            </ul>

                            <div class="guide-section-title">How To Use</div>
                            <ol class="guide-list">
                                @foreach($module['workflow'] as $step)
                                    <li>{{ $step }}</li>
                                @endforeach
                            </ol>

                            <div class="guide-section-title">Important Notes</div>
                            <ul class="guide-list">
                                @foreach($module['tips'] as $tip)
                                    <li>{{ $tip }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card shadow-sm border-0 mt-4">
        <div class="card-body">
            <h5 class="mb-3">Recommended Daily Workflow</h5>
            <div class="row g-3">
                <div class="col-md-3">
                    <strong>1. Morning Check</strong>
                    <p class="text-muted mb-0">Dashboard, notifications, pending attendance aur pending fees dekhein.</p>
                </div>
                <div class="col-md-3">
                    <strong>2. Student Operations</strong>
                    <p class="text-muted mb-0">New admissions, profile updates, class/course changes aur student images verify karein.</p>
                </div>
                <div class="col-md-3">
                    <strong>3. Fees & Bills</strong>
                    <p class="text-muted mb-0">Payments update karein, partial balances check karein, bills preview/download/email karein.</p>
                </div>
                <div class="col-md-3">
                    <strong>4. End of Day</strong>
                    <p class="text-muted mb-0">Attendance reports, timetable updates, cache/mail issues aur cleanup actions review karein.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 mt-4">
        <div class="card-body">
            <h5 class="mb-3">Troubleshooting Quick Help</h5>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Problem</th>
                            <th>Check</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Email not sending</td>
                            <td>MAIL_MAILER, SMTP host/port, Gmail app password</td>
                            <td>Settings > Maintenance > Clear Config, then try one student email.</td>
                        </tr>
                        <tr>
                            <td>Dashboard old data</td>
                            <td>Cache or stale config</td>
                            <td>Maintenance > Clear All Cache.</td>
                        </tr>
                        <tr>
                            <td>Teacher cannot see students</td>
                            <td>Teacher type and access scope</td>
                            <td>Edit teacher and assign class or computer students.</td>
                        </tr>
                        <tr>
                            <td>Bill amount wrong</td>
                            <td>Fee amount, discount, paid amount, status</td>
                            <td>Edit fee record and verify remaining balance.</td>
                        </tr>
                        <tr>
                            <td>Storage getting full</td>
                            <td>Old stored bills or temp ZIPs</td>
                            <td>Maintenance > Delete Stored Bills / Delete Temp Bills.</td>
                        </tr>
                        <tr>
                            <td>Student profile field not editable</td>
                            <td>Restricted academic/contact field</td>
                            <td>Admin must update important fields from admin student edit form.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
