@extends('admin.layouts.app')

@section('title', 'Add Student Fees')

@section('content')


<div class="dashboard-card">

    <div class="page-title">
        {{ request('program_type') == 'computer' ? 'Computer Fee Invoice Generator' : 'Student Fee Invoice Generator' }}
    </div>

    <div class="top-bar">
        <form method="GET" action="{{ route('invoices.students') }}" class="d-flex gap-2 flex-wrap">
            @if(request('program_type'))
                <input type="hidden" name="program_type" value="{{ request('program_type') }}">
            @endif
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search student / admission no">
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
            <button class="fee-btn">Filter</button>
            <a href="{{ route('invoices.students') }}" class="login-detail-btn">Reset</a>
        </form>

        <form action="{{ route('invoices.generate-multiple') }}" method="POST">
            @csrf
            <button type="submit" class="fee-btn" {{ $students->isEmpty() ? 'disabled' : '' }}>
                Generate Selected Bills
            </button>
            <a href="{{ route('invoices.email-student-bills', request()->only('program_type')) }}" class="login-detail-btn">
                Email Student Bills
            </a>
    </div>

    <table>
        <tr>
            <th><input type="checkbox" id="selectAll" class="checkbox"></th>
            <th>Name</th>
            <th>{{ request('program_type') == 'computer' ? 'Course' : 'Class' }}</th>
            <th>Father</th>
            <th>Unpaid Fees</th>
            <th>Bill</th>
        </tr>

        @forelse($students as $student)
        <tr>
            <td>
                <input type="checkbox" name="students[]" value="{{ $student->id }}" class="checkbox">
            </td>
            <td>{{ $student->first_name }} {{ $student->last_name }}</td>
            <td>
                @if(($student->program_type ?? 'coaching') === 'computer')
                    {{ $student->course_name ?? '-' }}{{ $student->course_duration ? ' | '.$student->course_duration : '' }}
                @else
                    {{ $student->class->name ?? '-' }}
                @endif
            </td>
            <td>{{ $student->father_name }}</td>
            <td>
                ₹{{ number_format($student->fees->whereIn('status', ['unpaid', 'partial'])->sum(fn ($fee) => $fee->balance_amount), 0) }}
            </td>
            <td>
                <a href="{{ route('bills.preview', $student->id) }}" class="login-detail-btn" target="_blank">Single</a>
                @if($student->sibling_group_id)
                    <a href="{{ route('bills.combined-preview', $student->id) }}" class="fee-btn" target="_blank">Combined</a>
                @endif
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center text-muted">No students with unpaid fees found</td>
        </tr>
        @endforelse
    </table>

    </form>

    <p class="text-muted small mt-3 mb-0">{{ $students->count() }} students ready for bill generation</p>

</div>

<script>
document.getElementById('selectAll').addEventListener('click', function() {
    let checkboxes = document.querySelectorAll('input[name="students[]"]');
    checkboxes.forEach(cb => cb.checked = this.checked);
});
</script>

@endsection
