@extends('admin.layouts.app')

@section('title', 'Teachers')

@section('content')
<div class="container-fluid">
    <div class="section-heading">
        <h4>Teachers</h4>
        <div class="filter-btn">
            <a href="{{ route('teachers.create') }}" class="fee-btn text-decoration-none">
                <i class="fa-solid fa-user-plus"></i> Add Teacher
            </a>
            <a href="{{ route('teachers.trash.index') }}" class="login-detail-btn text-decoration-none">
                <i class="fa-solid fa-trash"></i> Trash
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form method="GET" action="{{ route('teachers.index') }}" class="row g-2 align-items-end mb-3">
        <div class="col-md-4">
            <label class="form-label">Search</label>
            <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Name / code / phone / email">
        </div>
        <div class="col-md-3">
            <label class="form-label">Teacher Type</label>
            <select name="teacher_type" class="form-select">
                <option value="">All Types</option>
                <option value="coaching" {{ request('teacher_type') == 'coaching' ? 'selected' : '' }}>Coaching</option>
                <option value="computer" {{ request('teacher_type') == 'computer' ? 'selected' : '' }}>Computer</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="">All Status</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <div class="col-md-3">
            <button class="fee-btn">Apply</button>
            <a href="{{ route('teachers.index') }}" class="login-detail-btn">Reset</a>
        </div>
    </form>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Teacher</th>
                        <th>Qualification</th>
                        <th>Salary</th>
                        <th>Access</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($teachers as $teacher)
                        <tr>
                            <td>
                                <strong>{{ $teacher->name }}</strong>
                                <div class="text-muted small">{{ $teacher->employee_code }} | {{ $teacher->user->username }}</div>
                                <span class="badge bg-secondary text-capitalize">{{ $teacher->teacher_type ?? 'coaching' }}</span>
                            </td>
                            <td>
                                {{ $teacher->qualification ?? '-' }}
                                <div class="text-muted small">{{ $teacher->specialization ?? '' }}</div>
                            </td>
                            <td>₹{{ number_format($teacher->monthly_salary, 0) }}</td>
                            <td>
                                @if($teacher->can_view_attendance)<span class="badge bg-info">View Attendance</span>@endif
                                @if($teacher->can_mark_attendance)<span class="badge bg-success">Mark Attendance</span>@endif
                                @if($teacher->can_view_pending_fees)<span class="badge bg-warning text-dark">Pending Fees</span>@endif
                                <div class="text-muted small mt-1">
                                    {{ ($teacher->teacher_type ?? 'coaching') === 'computer' ? $teacher->assigned_students_count.' students assigned' : $teacher->classes_count.' classes assigned' }}
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-{{ $teacher->is_active ? 'success' : 'danger' }}">
                                    {{ $teacher->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('teachers.show', $teacher) }}" class="login-detail-btn">View</a>
                                <a href="{{ route('teachers.edit', $teacher) }}" class="edit-btn">Edit</a>
                                <form action="{{ route('teachers.trash', $teacher) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="delete-btn" onclick="return confirm('Move this teacher to trash?')">
                                        Trash
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">No teachers found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $teachers->links() }}</div>
</div>
@endsection
