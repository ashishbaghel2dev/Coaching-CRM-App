
@extends('Admin.pages.student.studentindex')

@section('student_content')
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
                {{ $student->mother_name }} {{ $student->last_name }}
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
 
@endsection