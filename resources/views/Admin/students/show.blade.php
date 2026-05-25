@extends('admin.layouts.app')

@section('content')

<section class="main-dash">
    <div class="container-fluid">
        <div class="student-detail-header">
            <div>
                <h4 class="">Student Details</h4>
                <p class="breadcrum">Dashboard / Student / {{ $student->name ?? 'Details' }}</p>
            </div>

            <div class="header-btn-box">
                <a href="#" class="login-detail-btn" data-bs-toggle="modal" data-bs-target="#exampleModal">Login Deatils</a>
                  <a  href="{{ route('students.edit', $student->id) }}" class="edit-btn">Edit Student</a>
            </div>
        </div>

        <div class="student-detail-dashbard">

            <div class="student-detail-dashbard-left">
                <div class="student-profile-card">
                    <div class="profile-header">
                        <img src="{{ asset($student->image ?: 'images/user.png') }}" alt="Student Avatar" class="profile-img">
                        <div class="profile-meta">
                            <span class="status-pill">{{$student->status}}</span>
                            <h5 >{{ $student->first_name }} {{ $student->last_name }}</h5>
                            <p class="adm-number">{{ $student->admission_number }}</p>
                        </div>
                    </div>

                    <div class="info-grid">

                        <div class="info-item"><span>Roll No</span> <strong>{{ $student->id }}</strong></div>
                        <div class="info-item"><span>Gender</span> <strong>{{ $student->gender }}</strong></div>
                        <div class="info-item"><span>Student Type</span> <strong>{{ ucfirst($student->program_type ?? 'coaching') }}</strong></div>
                        @if(($student->program_type ?? 'coaching') === 'computer')
                            <div class="info-item"><span>Course</span> <strong>{{ $student->course_name ?? '-' }}</strong></div>
                            <div class="info-item"><span>Duration</span> <strong>{{ $student->course_duration ?? '-' }}</strong></div>
                        @else
                            <div class="info-item"><span>Class</span> <strong>{{ $student->class->name ?? '-' }}</strong></div>
                        @endif
                        <div class="info-item"><span>Date of Birth</span> <strong>{{
                                \Carbon\Carbon::parse($student->date_of_birth)->format('d M Y') }}</strong></div>
                        <div class="info-item"><span>Religion</span> <strong>{{ $student->religion }}</strong></div>
                        <div class="info-item"><span>Category</span> <strong>{{ $student->category }}</strong></div>
                        <div class="info-item"><span>Father's Name</span> <strong>{{ $student->father_name }}</strong>
                        </div>
                        <div class="info-item"><span>Mother's Name</span> <strong>{{ $student->mother_name ?? '-' }}</strong>
                        </div>
                    </div>
                    <div class="mt-4">
                        
                       <a href="{{ route('fees.create', $student->id) }}" >
                        <button class="fee-btn w-100">
                            Add Fees
                        </button>
                       </a>
                    </div>
                </div>
                <div class="contact-card">
                    <h4 class="card-title">Primary Contact Info</h4>

                    <div class="contact-row">
                        <div class="icon-box">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div class="info">
                            <span class="label">Phone Number</span>
                            <span class="value">{{ $student->contact_number }}</span>
                        </div>
                    </div>

                    <div class="contact-row">
                        <div class="icon-box">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div class="info">
                            <span class="label">Email Address</span>
                            <span class="value">{{ $student->email }}</span>
                        </div>
                    </div>
                </div>
            </div>



            <div class="student-detail-dashbard-right">

              <div class="student-tabs">
    <a href="{{ route('students.show', $student->id) }}" class="tab-link {{ request()->routeIs('students.show') ? 'active' : '' }}">
        <i class="fa-solid fa-user-graduate"></i> Student Details
    </a>
    <a href="#" class="tab-link {{ request()->routeIs('timetables.*') ? 'active' : '' }}">
        <i class="fa-solid fa-table-list"></i> Time Table
    </a>
<a href="{{ route('students.fees', $student->id) }}" class="tab-link {{ request()->routeIs('students.fees') ? 'active' : '' }}">
        <i class="fa-solid fa-file-invoice-dollar"></i> Fees
    </a>
    </div>

                @yield('student_content')
            </div>

        </div>
    </div>
</section>



<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Login Deatils</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <div class="profile-header justify-content-center">
                        <img src="{{ asset($student->image ?: 'images/user.png') }}" alt="Student Avatar" class="profile-img">
                        <div class="profile-meta">

                            <h5 >{{ $student->first_name }} {{ $student->last_name }}</h5>
                            <p class="adm-number">
                                @if(($student->program_type ?? 'coaching') === 'computer')
                                    {{ $student->course_name ?? 'Computer Course' }}{{ $student->course_duration ? ' | '.$student->course_duration : '' }}
                                @else
                                    {{ $student->class->name ?? '-' }}
                                @endif
                            </p>
                        </div>
                    </div>

                      <div>
                <table class="table align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>Username</th>
                            <th>Password</th>
                        </tr>
                            
                    </thead>
                    <tbody>
                        <tr>
                                <td class="fs-6">{{ $student->username }}</td>
                                <td class="fs-6">
        {{ Str::mask($student->username, '*', 0) }}
                                </td>
                            </tr>
                    </tbody>
                </table>
                      </div>
      </div>
    
    </div>
  </div>
</div>


@endsection
