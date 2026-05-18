@extends('admin.layouts.app')

@section('title', 'Teacher Details')

@section('content')
<div class="container-fluid">
    <div class="student-detail-header">
        <div>
            <h4>{{ $teacher->name }}</h4>
            <p class="breadcrum">Dashboard / Teachers / {{ $teacher->employee_code }}</p>
        </div>
        <div class="header-btn-box">
            <a href="{{ route('teachers.edit', $teacher) }}" class="edit-btn">Edit Teacher</a>
            <form action="{{ route('teachers.trash', $teacher) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button class="delete-btn" onclick="return confirm('Move this teacher to trash?')">
                    Move to Trash
                </button>
            </form>
            <a href="{{ route('teachers.index') }}" class="login-detail-btn">Back</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5>Teacher Information</h5>
                    <hr>
                    <p><strong>Type:</strong> <span class="badge bg-secondary text-capitalize">{{ $teacher->teacher_type ?? 'coaching' }}</span></p>
                    <p><strong>Username:</strong> {{ $teacher->user->username }}</p>
                    <p><strong>Phone:</strong> {{ $teacher->phone ?? '-' }}</p>
                    <p><strong>Email:</strong> {{ $teacher->email ?? '-' }}</p>
                    <p><strong>Gender:</strong> {{ ucfirst($teacher->gender ?? '-') }}</p>
                    <p><strong>Status:</strong>
                        <span class="badge bg-{{ $teacher->is_active ? 'success' : 'danger' }}">{{ $teacher->is_active ? 'Active' : 'Inactive' }}</span>
                    </p>
                    <p><strong>Address:</strong> {{ $teacher->address ?? '-' }}</p>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5>Qualification & Join Details</h5>
                    <hr>
                    <p><strong>Qualification:</strong> {{ $teacher->qualification ?? '-' }}</p>
                    <p><strong>Specialization:</strong> {{ $teacher->specialization ?? '-' }}</p>
                    <p><strong>Experience:</strong> {{ $teacher->experience_years }} years</p>
                    <p><strong>Joining Date:</strong> {{ $teacher->joining_date ? $teacher->joining_date->format('d M Y') : '-' }}</p>
                    <p><strong>Employment:</strong> {{ $teacher->employment_type ?? '-' }}</p>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5>Salary & Access</h5>
                    <hr>
                    <p><strong>Monthly Salary:</strong> ₹{{ number_format($teacher->monthly_salary, 0) }}</p>
                    <p><strong>Payment Mode:</strong> {{ $teacher->payment_mode ?? '-' }}</p>
                    <p><strong>Access:</strong></p>
                    <div class="d-flex flex-wrap gap-2">
                        @if($teacher->can_view_attendance)<span class="badge bg-info">View Attendance</span>@endif
                        @if($teacher->can_mark_attendance)<span class="badge bg-success">Mark Attendance</span>@endif
                        @if($teacher->can_view_pending_fees)<span class="badge bg-warning text-dark">Pending Fees</span>@endif
                    </div>
                    <hr>
                    @if(($teacher->teacher_type ?? 'coaching') === 'computer')
                        <p><strong>Assigned Students:</strong></p>
                        <div class="d-flex flex-wrap gap-2">
                            @forelse($teacher->assignedStudents as $student)
                                <span class="badge bg-light text-dark border">{{ $student->first_name }} {{ $student->last_name }} - {{ $student->course_name ?? 'Computer Course' }}</span>
                            @empty
                                <span class="text-muted">No computer students assigned</span>
                            @endforelse
                        </div>
                    @else
                        <p><strong>Assigned Classes:</strong></p>
                        <div class="d-flex flex-wrap gap-2">
                            @forelse($teacher->classes as $class)
                                <span class="badge bg-light text-dark border">{{ $class->name }}</span>
                            @empty
                                <span class="text-muted">No classes assigned</span>
                            @endforelse
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mt-1">
        <div class="col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="mb-3">Add Salary Payment</h5>
                    <form method="POST" action="{{ route('teachers.salary-payments.store', $teacher) }}">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label">Month</label>
                            <input type="text" name="salary_month" class="form-control" placeholder="May 2026" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Amount</label>
                            <input type="number" step="0.01" min="0" name="amount" class="form-control" value="{{ $teacher->monthly_salary }}" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Paid Date</label>
                            <input type="date" name="paid_date" class="form-control">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="paid">Paid</option>
                                <option value="pending">Pending</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Mode / Reference</label>
                            <input type="text" name="payment_mode" class="form-control mb-2" placeholder="Cash / UPI / Bank">
                            <input type="text" name="payment_reference" class="form-control" placeholder="Reference no">
                        </div>
                        <button class="fee-btn w-100">Save Payment</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="mb-3">Salary Payment History</h5>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Month</th>
                                    <th>Amount</th>
                                    <th>Paid Date</th>
                                    <th>Mode</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($salaryPayments as $payment)
                                    <tr>
                                        <td>{{ $payment->salary_month }}</td>
                                        <td>₹{{ number_format($payment->amount, 0) }}</td>
                                        <td>{{ $payment->paid_date ? $payment->paid_date->format('d M Y') : '-' }}</td>
                                        <td>{{ $payment->payment_mode ?? '-' }}</td>
                                        <td>
                                            <span class="badge bg-{{ $payment->status === 'paid' ? 'success' : 'warning' }}">{{ ucfirst($payment->status) }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted py-4">No salary payments found</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">{{ $salaryPayments->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
