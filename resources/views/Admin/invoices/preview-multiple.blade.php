@extends('admin.layouts.app')

@section('title', 'Download Bills')

@section('content')



<div class="card">

    <div class="title">
        Selected Bills
    </div>

    <form action="{{ route('invoices.download-multiple') }}" method="POST">
    @csrf

    <p class="text-muted small">
        PDFs are not stored on hosting. They will be generated temporarily only when you download the ZIP.
    </p>

    <table>
        <tr>
            <th>Student</th>
            <th>Class / Course</th>
            <th>Preview</th>
        </tr>

        @foreach($students as $student)
        <tr>
            <td>
                {{ $student->full_name }}<br>
                <small class="text-muted">{{ $student->admission_number }}</small>
            </td>
            <td>
                @if(($student->program_type ?? 'coaching') === 'computer')
                    {{ $student->course_name ?? '-' }}{{ $student->course_duration ? ' | '.$student->course_duration : '' }}
                @else
                    {{ $student->class->name ?? '-' }}
                @endif
            </td>
            <td>
                <a href="{{ route('bills.preview', $student->id) }}" target="_blank" class="fee-btn">
                    Preview
                </a>
            </td>
        </tr>

        <input type="hidden" name="students[]" value="{{ $student->id }}">
        @endforeach
    </table>

    <button type="submit" class="login-detail-btn">
        Download All Bills (ZIP)
    </button>

    </form>

</div>

@endsection
