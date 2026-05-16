
@extends('admin.students.show')

@section('student_content')
<section class="admission-details">
    <h3>Admission Details</h3>
    <div class="admission-grid">
        <div class="admission-card">
            <h5>Admission Date</h5>
<p>{{ \Carbon\Carbon::parse($student->admission_date)->format('M d, Y') }}</p>
        </div>
        <div class="admission-card">
            <h5>Academic Year</h5>
            <p>{{ $student->academic_year }}</p>
        </div>
        <div class="admission-card">
            <h5>Admission Number</h5>
            <p>{{ $student->admission_number }}</p>
        </div>
        <div class="admission-card">
            <h5>Status</h5>
            <p>{{ $student->status }}</p> </div>
        <div class="admission-card">
            <h5>Student Type</h5>
            <p>{{ ucfirst($student->program_type ?? 'coaching') }}</p>
        </div>
        @if(($student->program_type ?? 'coaching') === 'computer')
            <div class="admission-card">
                <h5>Course</h5>
                <p>{{ $student->course_name ?? '-' }}</p>
            </div>
            <div class="admission-card">
                <h5>Duration</h5>
                <p>{{ $student->course_duration ?? '-' }}</p>
            </div>
        @endif
    </div>
</section>
  <section class="personal-deatils">
            <h3>Personal Details</h3>
            <hr>
     <div class="parent-card">
    
    <div class="parent-left">
        <img src="{{ asset('images/user.png') }}" class="parent-img">

        <div class="parent-name-box">
            <div class="parent-name">
                {{ $student->father_name }} {{ $student->last_name }}
            </div>
            <div class="parent-role">Father</div>
        </div>
    </div>

    <div class="parent-info">
        <div class="info-label">Phone</div>
        <div class="info-value">{{ $student->father_number }}</div>
    </div>

  

</div>
  <div class="parent-card">
    
    <div class="parent-left">
        <img src="{{ asset('images/user.png') }}" class="parent-img">

        <div class="parent-name-box">
            <div class="parent-name">
                {{ $student->mother_name ?: '-' }}
            </div>
            <div class="parent-role">Mother</div>
        </div>
    </div>

    <div class="parent-info">
        <div class="info-label">Phone</div>
        <div class="info-value">{{ $student->father_number }}</div>
    </div>

  

</div>



  </section>

<section class="admission-details">
      <h3>Address Details</h3>
       <div class="admission-card">
            <h5>Address</h5>
            <p>{{ $student->address }}</p>
        </div>
</section>
 <section class="admission-details">
      <h3>Other Details</h3>
       <div class="admission-card">
            <h5>Notes</h5>
            <p>{{ $student->notes }}</p>
        </div>
</section>
 
@endsection
