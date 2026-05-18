@extends('admin.layouts.app')

@section('title', 'Account Credentials')

@section('content')
<style>
    .credentials-page {
        max-width: 1240px;
        margin: 0 auto;
    }

    .credentials-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        margin-bottom: 18px;
    }

    .credentials-head h4 {
        margin: 0;
        color: #111827;
        font-weight: 800;
    }

    .credentials-head p {
        margin: 4px 0 0;
        color: #667085;
    }

    .generated-box {
        margin-bottom: 18px;
        padding: 16px;
        background: #ecfdf3;
        border: 1px solid #abefc6;
        border-radius: 8px;
    }

    .generated-box h6 {
        margin: 0 0 10px;
        color: #067647;
        font-weight: 800;
    }

    .generated-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
    }

    .generated-item {
        padding: 10px 12px;
        background: #fff;
        border: 1px solid #d1fadf;
        border-radius: 7px;
    }

    .generated-item span {
        display: block;
        color: #667085;
        font-size: 12px;
        margin-bottom: 2px;
    }

    .generated-item strong {
        color: #111827;
        font-size: 14px;
        word-break: break-word;
    }

    .credential-card {
        margin-bottom: 18px;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        box-shadow: 0 10px 28px rgba(15, 23, 42, .06);
        overflow: hidden;
    }

    .credential-card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 16px 18px;
        border-bottom: 1px solid #edf0f5;
    }

    .credential-card-head h5 {
        margin: 0;
        color: #111827;
        font-size: 18px;
        font-weight: 800;
    }

    .credential-card-head p {
        margin: 4px 0 0;
        color: #667085;
        font-size: 13px;
    }

    .search-form {
        display: flex;
        gap: 8px;
        min-width: 320px;
    }

    .credential-table {
        margin: 0;
        min-width: 980px;
    }

    .credential-table th {
        color: #475467;
        font-size: 12px;
        text-transform: uppercase;
        background: #f8fafc;
        border-bottom: 1px solid #e5e7eb;
    }

    .credential-table td {
        vertical-align: middle;
        border-color: #edf0f5;
    }

    .credential-form {
        display: grid;
        grid-template-columns: minmax(160px, 1fr) minmax(160px, 1fr) auto auto;
        gap: 8px;
        align-items: center;
    }

    .credential-form .form-control {
        min-height: 38px;
    }

    .auto-check {
        display: flex;
        align-items: center;
        gap: 6px;
        color: #475467;
        font-size: 13px;
        white-space: nowrap;
    }

    .empty-row {
        padding: 28px !important;
        color: #667085;
        text-align: center;
    }

    @media (max-width: 900px) {
        .credentials-head,
        .credential-card-head {
            display: block;
        }

        .search-form {
            min-width: 0;
            margin-top: 12px;
        }

        .generated-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="credentials-page">
    <div class="credentials-head">
        <div>
            <h4>Account Credentials</h4>
            <p>Reset student and teacher usernames/passwords without needing their old password.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">Back to Dashboard</a>
    </div>

    @if(session('generated_credentials'))
        @php($generated = session('generated_credentials'))
        <div class="generated-box">
            <h6>{{ $generated['title'] ?? 'Password reset' }}</h6>
            <div class="generated-grid">
                <div class="generated-item">
                    <span>Name</span>
                    <strong>{{ $generated['name'] ?? '-' }}</strong>
                </div>
                <div class="generated-item">
                    <span>Username</span>
                    <strong>{{ $generated['username'] ?? '-' }}</strong>
                </div>
                <div class="generated-item">
                    <span>New Password</span>
                    <strong>{{ $generated['password'] ?? '-' }}</strong>
                </div>
            </div>
        </div>
    @endif

    <div class="credential-card">
        <div class="credential-card-head">
            <div>
                <h5>Student Logins</h5>
                <p>Set username manually, enter a password, or tick auto-generate.</p>
            </div>
            <form method="GET" action="{{ route('admin.credentials.index') }}" class="search-form">
                <input type="text" name="student_search" class="form-control form-control-sm" value="{{ $studentSearch }}" placeholder="Search students">
                @if($teacherSearch)
                    <input type="hidden" name="teacher_search" value="{{ $teacherSearch }}">
                @endif
                <button class="btn btn-primary btn-sm">Search</button>
                <a href="{{ route('admin.credentials.index', ['teacher_search' => $teacherSearch]) }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table credential-table">
                <thead>
                <tr>
                    <th>Student</th>
                    <th>Program</th>
                    <th>Current Login</th>
                    <th style="width: 520px;">Update Login</th>
                </tr>
                </thead>
                <tbody>
                @forelse($students as $student)
                    <tr>
                        <td>
                            <strong>{{ $student->full_name }}</strong>
                            <div class="text-muted small">{{ $student->admission_number ?? $student->student_id ?? 'No admission no.' }}</div>
                        </td>
                        <td>
                            {{ ucfirst($student->program_type ?? 'coaching') }}
                            <div class="text-muted small">{{ $student->class->name ?? $student->course_name ?? '-' }}</div>
                        </td>
                        <td>
                            <strong>{{ $student->user->username ?? $student->username }}</strong>
                            <div class="text-muted small">{{ $student->user ? 'Linked login' : 'Login will be created' }}</div>
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.credentials.students.update', $student) }}" class="credential-form">
                                @csrf
                                @method('PATCH')
                                <input type="text" name="username" class="form-control form-control-sm" value="{{ old('username', $student->user->username ?? $student->username) }}" required>
                                <input type="text" name="password" class="form-control form-control-sm" placeholder="New password optional">
                                <label class="auto-check">
                                    <input type="checkbox" name="auto_generate" value="1">
                                    Auto
                                </label>
                                <button class="btn btn-dark btn-sm">Update</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty-row">No students found.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3">
            {{ $students->links() }}
        </div>
    </div>

    <div class="credential-card">
        <div class="credential-card-head">
            <div>
                <h5>Teacher Logins</h5>
                <p>Reset teacher usernames and passwords from one place.</p>
            </div>
            <form method="GET" action="{{ route('admin.credentials.index') }}" class="search-form">
                @if($studentSearch)
                    <input type="hidden" name="student_search" value="{{ $studentSearch }}">
                @endif
                <input type="text" name="teacher_search" class="form-control form-control-sm" value="{{ $teacherSearch }}" placeholder="Search teachers">
                <button class="btn btn-primary btn-sm">Search</button>
                <a href="{{ route('admin.credentials.index', ['student_search' => $studentSearch]) }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table credential-table">
                <thead>
                <tr>
                    <th>Teacher</th>
                    <th>Code</th>
                    <th>Current Login</th>
                    <th style="width: 520px;">Update Login</th>
                </tr>
                </thead>
                <tbody>
                @forelse($teachers as $teacher)
                    <tr>
                        <td>
                            <strong>{{ $teacher->name }}</strong>
                            <div class="text-muted small">{{ $teacher->phone ?? $teacher->email ?? '-' }}</div>
                        </td>
                        <td>{{ $teacher->employee_code }}</td>
                        <td>
                            <strong>{{ $teacher->user->username ?? 'Not linked' }}</strong>
                            <div class="text-muted small">{{ $teacher->user ? ($teacher->is_active ? 'Active' : 'Inactive') : 'Login will be created' }}</div>
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.credentials.teachers.update', $teacher) }}" class="credential-form">
                                @csrf
                                @method('PATCH')
                                <input type="text" name="username" class="form-control form-control-sm" value="{{ old('username', $teacher->user->username ?? Str::slug($teacher->name.$teacher->id, '')) }}" required>
                                <input type="text" name="password" class="form-control form-control-sm" placeholder="New password optional">
                                <label class="auto-check">
                                    <input type="checkbox" name="auto_generate" value="1">
                                    Auto
                                </label>
                                <button class="btn btn-dark btn-sm">Update</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty-row">No teachers found.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3">
            {{ $teachers->links() }}
        </div>
    </div>
</div>
@endsection
