@extends('admin.layouts.app')

@section('title', 'Trash Students')

@section('content')

<div class="container-fluid">

    <div class="section-heading d-flex justify-content-between align-items-center">
        <h4>Trash Students</h4>

        <a href="{{ route('students.index') }}" class="fee-btn">
            Back to Students Page
        </a>
    </div>

      <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table  mb-0 align-middle">
              <thead class="table-light sticky-top">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Admission No</th>
                        <th>Class</th>
                            <th>Gender</th>
                                   <th>Contact</th>
                        <th>Deleted At</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($students as $student)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $student->first_name }} {{ $student->last_name }}</td>
                            <td>{{ $student->admission_number }}</td>
                       
                            <td>
                                @if(($student->program_type ?? 'coaching') === 'computer')
                                    {{ $student->course_name ?? 'Computer Course' }}{{ $student->course_duration ? ' | '.$student->course_duration : '' }}
                                @else
                                    {{ $student->class->name ?? '-' }}
                                @endif
                            </td>
                                 <td>{{ $student->gender }}</td>
                                  <td>{{ $student->contact_number }}</td>


                            <td>{{ $student->deleted_at->format('d M Y') }}</td>

                            <td class="d-flex gap-2">
                                <form action="{{ route('students.restore', $student->id) }}" method="POST">
                                    @csrf
                                 <button type="submit" class="btn btn-success btn-sm"
    onclick="return confirm('Are you sure you want to restore this student?')">
    Restore
</button>
                                </form>

                                <form action="{{ route('students.forceDelete', $student->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('Delete permanently?')">
                                        Delete
                                    </button>
                                </form>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No trashed students found</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

            <div class="mt-3">
                {{ $students->links() }}
            </div>

        </div>
    </div>

</div>

@endsection
