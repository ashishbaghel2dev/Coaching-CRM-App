@extends('admin.layouts.app')

@section('title', 'Status Management')

@section('content')
<div class="container-fluid">
    <div class="student-detail-header">
        <div>
            <h4>Status Management</h4>
            <p class="breadcrum">Dashboard / Settings / Status Management</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <h5 class="mb-0">Students</h5>
                <form method="GET" action="{{ route('status.index') }}" class="d-flex gap-2 flex-wrap">
                    <input type="text" name="student_search" class="form-control form-control-sm" value="{{ request('student_search') }}" placeholder="Search student">
                    <select name="student_status" class="form-select form-select-sm">
                        <option value="">All Status</option>
                        <option value="active" {{ request('student_status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('student_status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    <button class="fee-btn">Filter</button>
                    <a href="{{ route('status.index') }}" class="login-detail-btn">Reset</a>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Student</th>
                            <th>Class</th>
                            <th>Login</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                            <tr>
                                <td>
                                    <strong>{{ $student->first_name }} {{ $student->last_name }}</strong>
                                    <div class="text-muted small">{{ $student->admission_number }}</div>
                                </td>
                                <td>
                                    @if(($student->program_type ?? 'coaching') === 'computer')
                                        {{ $student->course_name ?? 'Computer Course' }}{{ $student->course_duration ? ' | '.$student->course_duration : '' }}
                                    @else
                                        {{ $student->class->name ?? '-' }}
                                    @endif
                                </td>
                                <td>
                                    {{ $student->user->username ?? $student->username }}
                                    <div class="text-muted small">
                                        {{ ($student->user && $student->user->status) ? 'Login active' : 'Login blocked/unlinked' }}
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $student->status == 'active' ? 'success' : 'danger' }}">
                                        {{ ucfirst($student->status) }}
                                    </span>
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('status.students.update', $student->id) }}" class="d-flex gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="form-select form-select-sm w-auto">
                                            <option value="active" {{ $student->status == 'active' ? 'selected' : '' }}>Active</option>
                                            <option value="inactive" {{ $student->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                        <button class="fee-btn">Save</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No students found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">{{ $students->links() }}</div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <h5 class="mb-0">Admin & Teacher Accounts</h5>
                <form method="GET" action="{{ route('status.index') }}" class="d-flex gap-2 flex-wrap">
                    <input type="text" name="user_search" class="form-control form-control-sm" value="{{ request('user_search') }}" placeholder="Search user">
                    <select name="user_role" class="form-select form-select-sm">
                        <option value="">All Roles</option>
                        <option value="admin" {{ request('user_role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="teacher" {{ request('user_role') == 'teacher' ? 'selected' : '' }}>Teacher</option>
                    </select>
                    <button class="fee-btn">Filter</button>
                    <a href="{{ route('status.index') }}" class="login-detail-btn">Reset</a>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->username }}</td>
                                <td><span class="badge bg-secondary text-capitalize">{{ $user->role }}</span></td>
                                <td>
                                    <span class="badge bg-{{ $user->status ? 'success' : 'danger' }}">
                                        {{ $user->status ? 'Active' : 'Blocked' }}
                                    </span>
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('status.users.update', $user->id) }}" class="d-flex gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="form-select form-select-sm w-auto">
                                            <option value="1" {{ $user->status ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ ! $user->status ? 'selected' : '' }}>Blocked</option>
                                        </select>
                                        <button class="fee-btn">Save</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No users found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">{{ $users->links() }}</div>
        </div>
    </div>
</div>
@endsection
