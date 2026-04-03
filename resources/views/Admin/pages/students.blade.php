@extends('Admin.layouts.app')

@section('title', 'Students List')

@section('content')

<div class="container-fluid">
    <div class="section-heading">
        <h4>Students</h4>

        <div class="filter-btn">
            <a href="{{ route('students.create') }}" class="fee-btn text-decoration-none" data-bs-toggle="tooltip"
                data-bs-placement="top" title="Add New Student">
                <i class="fa-solid fa-user-plus"></i>
            </a>
            <div class="dropdown">
                <button class="fee-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fa fa-filter me-1"></i> Filters
                </button>

                <div class="dropdown-menu p-3 shadow filter-dropdown">
                    <form method="GET" action="{{ route('students.index') }}">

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

                        <!-- Class -->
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

                        <!-- Section -->
                        <div class="mb-2">
                            <select name="section_id" class="form-control">
                                <option value="">All Sections</option>
                                @foreach($sections->unique('name') as $section)
                                <option value="{{ $section->id }}" {{ old('section_id')==$section->id ? 'selected' : ''
                                    }}>
                                    {{ $section->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Sort & Order -->
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <select name="sort_by" class="form-control">
                                    <option value="created_at">Latest</option>
                                    <option value="first_name">First Name</option>
                                    <option value="admission_number">Admission No</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <select name="order" class="form-control">
                                    <option value="asc">ASC</option>
                                    <option value="desc">DESC</option>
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

                                <a class="dropdown-item" href="{{ route('student.details', $student->id) }}">
                                    <i class="fa-solid fa-grip-lines"></i> View Student
                                </a>
                            </li>


                            <li>

                                <a class="dropdown-item" href="{{ route('students.edit', $student->id) }}">
                                    <i class="fa-solid fa-pencil"></i> Edit
                                </a>
                            </li>

                            <li>
                                <form action="{{ route('student.trash', $student->id) }}" method="POST">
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
              <a  href="{{ route('student.details', $student->id) }}">
                   <img src="{{ asset($student->image) }}" alt="Student Avatar">
             </a>
                <div>
                    <a href="{{ route('student.details', $student->id) }}">
                        <h5>
                        {{ $student->first_name }} {{ $student->last_name }}
                    </h5>
                    </a>
                    <p>
                        {{ $student->class->name ?? '-' }}
                        , {{ $student->section->name ?? '-' }}
                    </p>


                </div>
            </div>
            <div class="student-other-details">

                <div class="other">
                    <p>Student id</p>
                    <p>{{ $student->student_id }}</p>
                </div>
                <div class="other">
                    <p>Gender</p>
                    <p class="text-capitalize">
                        {{ $student->gender }}
                    </p>
                </div>
                <div class="other">
                    <p>Jion on</p>
                    <p> {{ \Carbon\Carbon::parse($student->admission_date)->format('d M Y') }}</p>
                </div>
            </div>
            <hr class="light-dashes">
            <div class="student-other-details m-0 p-0">
                <p>Mobile No: </p>
                <p>{{ $student->contact_number ?? '-' }}</p>
            </div>
            <div class="student-other-details m-0 p-0">
                <p>Father Name:</p>
                <p>{{ $student->father_name ?? '-' }}</p>
            </div>

            @if (!empty($student->father_number))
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