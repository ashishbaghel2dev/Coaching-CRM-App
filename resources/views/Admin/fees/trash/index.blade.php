@extends('admin.layouts.app')

@section('title', 'Trash Fees')

@section('content')

<div class="container-fluid">

    <div class="section-heading d-flex justify-content-between align-items-center">
        <h4>Trash Fees</h4>

        <a href="{{ route('fees.index') }}" class="fee-btn">
            Back to Fees Page
        </a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0 align-middle">

                <thead class="table-light sticky-top">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Admission No</th>
                        <th>Class</th>
                        <th>Gender</th>
                        <th>Contact</th>
                        <th>Fee Amount</th>
                        <th>Deleted At</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($fees as $fee)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $fee->student->first_name ?? '' }}
                                {{ $fee->student->last_name ?? '' }}
                            </td>

                            <td>{{ $fee->student->admission_number ?? '-' }}</td>

                            <td>
                                @if(($fee->student->program_type ?? 'coaching') === 'computer')
                                    {{ $fee->student->course_name ?? 'Computer Course' }}{{ $fee->student->course_duration ? ' | '.$fee->student->course_duration : '' }}
                                @else
                                    {{ $fee->student->class->name ?? '-' }}
                                @endif
                            </td>

                            <td>{{ $fee->student->gender ?? '-' }}</td>

                            <td>{{ $fee->student->contact_number ?? '-' }}</td>

                            <td>{{ $fee->amount }}</td>

                            <td>
                                {{ $fee->deleted_at ? $fee->deleted_at->format('d M Y') : '-' }}
                            </td>

                            <td class="d-flex gap-2">

                                <!-- Restore Fee -->
                                <form action="{{ route('fees.restore', $fee->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm"
                                        onclick="return confirm('Restore this fee?')">
                                        Restore
                                    </button>
                                </form>

                                <!-- Permanent Delete Fee -->
                                <form action="{{ route('fees.forceDelete', $fee->id) }}" method="POST">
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
                            <td colspan="9" class="text-center">No trashed fees found</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

            <div class="mt-3">
                {{ $fees->links() }}
            </div>

        </div>
    </div>

</div>



@endsection
