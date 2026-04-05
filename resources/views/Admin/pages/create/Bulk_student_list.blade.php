@extends('Admin.layouts.app')

@section('title', 'Add Student Fees')

@section('content')


<div class="dashboard-card">

    <div class="page-title">
        Student Fee Invoice Generator
    </div>

    <div class="top-bar">
        <form method="GET">
            <select name="class_id" onchange="this.form.submit()">
                <option value="">All Classes</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                @endforeach
            </select>
        </form>

        <form action="{{ route('invoice.generate.multiple') }}" method="POST">
            @csrf
            <button type="submit" class="fee-btn">
                Generate Selected Bills
            </button>
    </div>

    <table>
        <tr>
            <th><input type="checkbox" id="selectAll" class="checkbox"></th>
            <th>Name</th>
            <th>Class</th>
            <th>Father</th>
            <th>Unpaid Fees</th>
        </tr>

        @foreach($students as $student)
        <tr>
            <td>
                <input type="checkbox" name="students[]" value="{{ $student->id }}" class="checkbox">
            </td>
            <td>{{ $student->first_name }} {{ $student->last_name }}</td>
            <td>{{ $student->class->name }}</td>
            <td>{{ $student->father_name }}</td>
            <td>
                {{ $student->fees->where('status','unpaid')->sum('amount') }}
            </td>
        </tr>
        @endforeach
    </table>

    </form>

</div>

<script>
document.getElementById('selectAll').addEventListener('click', function() {
    let checkboxes = document.querySelectorAll('input[name="students[]"]');
    checkboxes.forEach(cb => cb.checked = this.checked);
});
</script>

@endsection
