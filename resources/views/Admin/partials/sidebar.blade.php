<div class="sidebar">

    <div class="logo">
        <img src="/logo.png" alt="" class="img-fluid">
    </div>

    <div class="logo-text">
        <h3>Youth Group</h3>
    </div>

    <hr class="light-hr">

    <ul class="nav-links">

        <li class="accordion-item">
            <button class="accordion-header">
                <i class="fa-solid fa-gauge-high"></i>
                <span>Dashboard</span>
                <i class="fa-solid fa-chevron-down arrow"></i>
            </button>

            <ul class="submenu">
                <li><a href="{{ route('dashboard') }}">Overview</a></li>
                <li><a href="{{ route('notifications.index') }}">Notifications</a></li>
                <li><a href="#">Analytics</a></li>
            </ul>
        </li>

        <li class="accordion-item">
            <button class="accordion-header">
                <i class="fa-solid fa-users"></i>
                <span>Student</span>
                <i class="fa-solid fa-chevron-down arrow"></i>
            </button>

            <ul class="submenu">
                <li><a href="{{ route('students.index', ['program_type' => 'coaching']) }}">Coaching Students</a></li>
                <li><a href="{{ route('classes.index') }}">Manage Classes</a></li>
                <li><a href="{{ route('students.create') }}">Add New Students</a></li>
                <li><a href="{{ route('students.import.form') }}">Import Students</a></li>
            </ul>
        </li>

        <li class="accordion-item">
            <button class="accordion-header">
                <i class="fa-solid fa-computer"></i>
                <span>Computer Classes</span>
                <i class="fa-solid fa-chevron-down arrow"></i>
            </button>

            <ul class="submenu">
                <li><a href="{{ route('students.index', ['program_type' => 'computer']) }}">Computer Students</a></li>
                <li><a href="{{ route('attendance.computer.index') }}">Computer Attendance</a></li>
                <li><a href="{{ route('attendance.computer.create') }}">Add Computer Attendance</a></li>
                <li><a href="{{ route('fees.index', ['program_type' => 'computer']) }}">Computer Fees</a></li>
                <li><a href="{{ route('fees.bulk.form', ['program_type' => 'computer']) }}">Computer Bulk Fees</a></li>
                <li><a href="{{ route('invoices.students', ['program_type' => 'computer']) }}">Computer Bills</a></li>
            </ul>
        </li>

        <li class="accordion-item">
            <button class="accordion-header">
                <i class="fa-solid fa-chalkboard-user"></i>
                <span>Teachers</span>
                <i class="fa-solid fa-chevron-down arrow"></i>
            </button>

            <ul class="submenu">
                <li><a href="{{ route('teachers.index') }}">All Teachers</a></li>
                <li><a href="{{ route('teachers.create') }}">Add Teacher</a></li>
            </ul>
        </li>

       
 
    <li class="accordion-item">
            <button class="accordion-header">
                <i class="fa-solid fa-gear"></i>
                <span>Student Fees</span>
                <i class="fa-solid fa-chevron-down arrow"></i>
            </button>

            <ul class="submenu">
                <li><a href="{{ route('fees.index', ['program_type' => 'coaching']) }}">Coaching Fees</a></li>
                <li><a href="{{ route('fees.bulk.form', ['program_type' => 'coaching']) }}">Generate Bulk Fees</a></li>
                <li><a href="{{ route('invoices.students', ['program_type' => 'coaching']) }}">Coaching Invoices</a></li>

                
            </ul>
        </li>
        <li class="accordion-item">
            <button class="accordion-header">
                <i class="fa-solid fa-calendar-check"></i>
                <span>Academics</span>
                <i class="fa-solid fa-chevron-down arrow"></i>
            </button>

            <ul class="submenu">
                <li><a href="{{ route('attendance.index') }}">Attendance Report</a></li>
                <li><a href="{{ route('attendance.create') }}">Add Attendance</a></li>
                <li><a href="{{ route('timetables.create') }}">Create Timetable</a></li>
                <li><a href="{{ route('time-slots.create') }}">Create Time Slot</a></li>
            </ul>
        </li>
  <li class="accordion-item">
            <button class="accordion-header">
                <i class="fa-solid fa-gear"></i>
                <span>Settings</span>
                <i class="fa-solid fa-chevron-down arrow"></i>
            </button>

            <ul class="submenu">
                <li><a href="{{ route('admin.profile.edit') }}">Admin Profile</a></li>
                <li><a href="{{ route('admin.credentials.index') }}">Account Credentials</a></li>
                <li><a href="{{ route('status.index') }}">Status Management</a></li>
            </ul>
        </li>
        <li class="accordion-item">
            <button class="accordion-header">
             <i class="fa-solid fa-file-circle-xmark"></i>
                <span>Trash Data</span>
                <i class="fa-solid fa-chevron-down arrow"></i>
            </button>

            <ul class="submenu">
                <li><a href="{{ route('students.trash.index') }}">All Student Trash Data</a></li>
         
            </ul>
        </li>


    </ul>
</div>
