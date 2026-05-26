@extends('admin.layouts.app')

@section('title', 'Email Student Bills')

@section('content')
<div class="dashboard-card">
    <div class="page-title">
        Email Pending Bills to Students
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('warning'))
        <div class="alert alert-warning">{{ session('warning') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="top-bar">
        <form method="GET" action="{{ route('invoices.email-student-bills') }}" class="d-flex gap-2 flex-wrap">
            <select name="program_type" onchange="this.form.submit()">
                <option value="">All Student Types</option>
                <option value="coaching" {{ request('program_type') === 'coaching' ? 'selected' : '' }}>Coaching</option>
                <option value="computer" {{ request('program_type') === 'computer' ? 'selected' : '' }}>Computer</option>
            </select>
            @if(request('program_type') !== 'computer')
                <select name="class_id" onchange="this.form.submit()">
                    <option value="">All Classes</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                            {{ $class->name }}
                        </option>
                    @endforeach
                </select>
            @endif
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search student / email">
            <button class="fee-btn">Filter</button>
            <a href="{{ route('invoices.email-student-bills') }}" class="login-detail-btn">Reset</a>
        </form>

        <a href="{{ route('invoices.students', request()->only('program_type')) }}" class="login-detail-btn">Invoice Generator</a>
    </div>

    <form method="POST" action="{{ route('invoices.email-student-bills.send') }}">
        @csrf

        <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
            <p class="text-muted small mb-0">{{ $students->count() }} students have pending or partial bills.</p>
            <button type="submit" class="fee-btn" {{ $students->isEmpty() ? 'disabled' : '' }}>
                Send Bill Email
            </button>
        </div>

        <table>
            <tr>
                <th><input type="checkbox" id="selectAll" class="checkbox"></th>
                <th>Student</th>
                <th>Email</th>
                <th>{{ request('program_type') === 'computer' ? 'Course' : 'Class' }}</th>
                <th>Pending Bill</th>
                <th>Status</th>
            </tr>

            @forelse($students as $student)
                @php
                    $pendingAmount = $student->fees->sum(fn ($fee) => $fee->balance_amount);
                @endphp
                <tr>
                    <td>
                        <input type="checkbox" name="students[]" value="{{ $student->id }}" class="checkbox student-checkbox" {{ blank($student->email) || $pendingAmount <= 0 ? 'disabled' : '' }}>
                    </td>
                    <td>
                        <strong>{{ $student->full_name }}</strong><br>
                        <small class="text-muted">{{ $student->admission_number }}</small>
                    </td>
                    <td>{{ $student->email ?: 'No email available' }}</td>
                    <td>
                        @if(($student->program_type ?? 'coaching') === 'computer')
                            {{ $student->course_name ?? '-' }}{{ $student->course_duration ? ' | '.$student->course_duration : '' }}
                        @else
                            {{ $student->class->name ?? '-' }}
                        @endif
                    </td>
                    <td>₹{{ number_format($pendingAmount, 0) }}</td>
                    <td>
                        @if(blank($student->email))
                            <span class="badge bg-danger">Missing Email</span>
                        @elseif($pendingAmount <= 0)
                            <span class="badge bg-success">No Due</span>
                        @else
                            <span class="badge bg-warning text-dark">Ready</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">No pending bills found.</td>
                </tr>
            @endforelse
        </table>
    </form>
</div>

<script>
document.getElementById('selectAll')?.addEventListener('click', function () {
    document.querySelectorAll('.student-checkbox:not(:disabled)').forEach(function (checkbox) {
        checkbox.checked = this.checked;
    }, this);
});
</script>
@endsection
