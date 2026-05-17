@extends('admin.layouts.app')

@section('title', 'Students List')

@section('content')

<div class="container-fluid">
    <div class="section-heading">
        <h4>{{ request('program_type', 'coaching') == 'computer' ? 'Computer Students' : 'Coaching Students' }}</h4>

        <div class="filter-btn">
            <a href="{{ route('students.create') }}" class="fee-btn text-decoration-none" data-bs-toggle="tooltip"
                data-bs-placement="top" title="Add New Student">
                <i class="fa-solid fa-user-plus"></i>
            </a>
            <a href="{{ route('students.import.form') }}" class="fee-btn text-decoration-none" data-bs-toggle="tooltip"
                data-bs-placement="top" title="Import Students">
                <i class="fa-solid fa-file-import"></i>
            </a>
            <a href="{{ route('students.export', request()->query()) }}" class="fee-btn text-decoration-none" data-bs-toggle="tooltip"
                data-bs-placement="top" title="Export Students">
                <i class="fa-solid fa-file-export"></i>
            </a>
            <div class="dropdown">
                <button class="fee-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fa fa-filter me-1"></i> Filters
                </button>

                <div class="dropdown-menu p-3 shadow filter-dropdown">
                    <form method="GET" action="{{ route('students.index') }}">
                        <input type="hidden" name="program_type" value="{{ request('program_type', 'coaching') }}">

                        <!-- Search -->
                        <div class="mb-2">
                            <input type="text" name="search" class="form-control"
                                placeholder="Search name / admission no" value="{{ request('search') }}">
                        </div>

                        <!-- Status -->
                        <div class="mb-2">
                            <select name="status" class="form-control">
                                <option value="">All Status</option>
                                <option value="active" {{ request('status')=='active' ? 'selected' : '' }}>Active
                                </option>
                                <option value="inactive" {{ request('status')=='inactive' ? 'selected' : '' }}>Inactive
                                </option>
                            </select>
                        </div>

                        @if(request('program_type', 'coaching') !== 'computer')
                            <div class="mb-2">
                                <select name="class_id" class="form-control">
                                    <option value="">All Classes</option>
                                    @foreach($classes ?? [] as $class)
                                    <option value="{{ $class->id }}" {{ request('class_id')==$class->id ? 'selected' : ''
                                        }}>
                                        {{ $class->name }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                        @endif

                        <!-- Sort & Order -->
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <select name="sort_by" class="form-control">
                                    <option value="created_at" {{ request('sort_by', 'created_at') == 'created_at' ? 'selected' : '' }}>Latest</option>
                                    <option value="first_name" {{ request('sort_by') == 'first_name' ? 'selected' : '' }}>First Name</option>
                                    <option value="admission_number" {{ request('sort_by') == 'admission_number' ? 'selected' : '' }}>Admission No</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <select name="order" class="form-control">
                                    <option value="asc" {{ request('order') == 'asc' ? 'selected' : '' }}>ASC</option>
                                    <option value="desc" {{ request('order', 'desc') == 'desc' ? 'selected' : '' }}>DESC</option>
                                </select>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex gap-2">
                            <button class="btn btn-primary btn-sm w-100">
                                Apply
                            </button>
                            <a href="{{ route('students.index') }}" class="btn btn-outline-secondary btn-sm w-100">
                                Reset
                            </a>
                        </div>

                    </form>
                </div>
            </div>

            <a href="{{ route('students.index') }}" class="fee-btn text-decoration-none">
                Reset
            </a>

        </div>
    </div>

    <div class="text-muted small mb-3">
        Showing {{ $students->firstItem() ?? 0 }}-{{ $students->lastItem() ?? 0 }} of {{ $students->total() }} students
    </div>

    <div class="students-card-main">

        @forelse($students as $student)

        <div class="student-card">
            <div class="student-card-head">
                <span class="admission-no">
                    {{ $student->admission_number }}
                </span>
                <div class="head-right">
                    <span class="badge bg-{{ $student->status == 'active' ? 'success' : 'danger' }}">
                        {{ ucfirst($student->status) }}
                    </span>
                    <div class="dropdown">
                        <button class="info-drop" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-ellipsis-vertical"></i>
                        </button>
                        <ul class="dropdown-menu">

                            <li>

                                <a class="dropdown-item" href="{{ route('students.show', $student->id) }}">
                                    <i class="fa-solid fa-grip-lines"></i> View Student
                                </a>
                            </li>


                            <li>

                                <a class="dropdown-item" href="{{ route('students.edit', $student->id) }}">
                                    <i class="fa-solid fa-pencil"></i> Edit
                                </a>
                            </li>

                            <li>
                                <form action="{{ route('students.trash', $student->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="dropdown-item text-danger"
                                        onclick="return confirm('Move to trash?')">
                                        <i class="fa-solid fa-trash"></i> Move to Trash
                                    </button>
                                </form>
                            </li>

                        </ul>

                    </div>
                </div>
            </div>
            <div class="student-card-profile">
              <a  href="{{ route('students.show', $student->id) }}">
                   <img src="{{ $student->image ? asset($student->image) : asset('images/user.png') }}" alt="Student Avatar">
             </a>
                <div>
                    <a href="{{ route('students.show', $student->id) }}">
                        <h5>
                        {{ $student->first_name }} {{ $student->last_name }}
                    </h5>
                    </a>
                    <p>
                        @if(($student->program_type ?? 'coaching') === 'computer')
                            {{ $student->course_name ?? 'Computer Course' }}{{ $student->course_duration ? ' | '.$student->course_duration : '' }}
                        @else
                            {{ $student->class->name ?? '-' }}
                        @endif
                    </p>


                </div>
            </div>
            <div class="student-other-details">

                <div class="other">
                    <p>Student id</p>
                    <p>{{ $student->student_id }}</p>
                </div>
                <div class="other">
                    <p>Type</p>
                    <p class="text-capitalize">
                        {{ $student->program_type ?? 'coaching' }}
                    </p>
                </div>
                <div class="other">
                    <p>Joined on</p>
                    <p> {{ \Carbon\Carbon::parse($student->admission_date)->format('d M Y') }}</p>
                </div>
            </div>
            <hr class="light-dashes">
            <div class="student-other-details m-0 p-0">
                <p>Mobile No: </p>
                <p>{{ $student->contact_number ?? '-' }}</p>
            </div>
            <div class="student-other-details m-0 p-0">
                <p>{{ $student->program_type == 'computer' ? 'Course:' : 'Father Name:' }}</p>
                <p>{{ $student->program_type == 'computer' ? ($student->course_name ?? '-') : ($student->father_name ?? '-') }}</p>
            </div>

            @if ($student->program_type == 'computer' && !empty($student->course_duration))
            <div class="student-other-details m-0 p-0">
                <p>Duration:</p>
                <p>{{ $student->course_duration }}</p>
            </div>
            @elseif (!empty($student->father_number))
            <div class="student-other-details m-0 p-0">
                <p>Father Mobile No:</p>
                <p>{{ $student->father_number }}</p>
            </div>
            @endif
            <hr class="light-dashes">

            <div class="student-cantact">
                @if (!empty($student->contact_number))
                <div class="whatsapp">
                    <a href="https://wa.me/91{{ $student->contact_number }}" target="_blank" data-bs-toggle="tooltip"
                        data-bs-placement="top" title="Chat on Whatsapp">
                        <i class="fa-brands fa-whatsapp"></i>
                    </a>
                </div>

                @endif

                <div>
                    <a href="{{ route('fees.create', $student->id) }}" class="fee-btn">
                        Add Fees
                    </a>
                </div>

            </div>


            <!-- Actions (Optional) -->
            {{--
            <div class="card-footer bg-white text-end">
                <a href="{{ route('students.show', $student->id) }}" class="btn btn-sm btn-info">View</a>
                <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-warning">Edit</a>
            </div>
            --}}

        </div>

        @empty
        <div class="col-12">
            <div class="alert alert-warning text-center">
                No students found
            </div>
        </div>
        @endforelse

    </div>

    <!-- 📄 Pagination -->
    <div class="mt-3">
        {{ $students->withQueryString()->links() }}
    </div>


</div>



@endsection
