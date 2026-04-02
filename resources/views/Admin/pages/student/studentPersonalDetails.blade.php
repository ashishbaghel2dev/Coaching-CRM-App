
@extends('Admin.pages.student.studentindex')

@section('student_content')
  <section>
      <div class="">
        <h3>Personal Details</h3>
        <p><strong>Name:</strong> {{ $student->first_name  }} {{ $student->last_name  }}</p>
        <p><strong>Class:</strong> {{ $student->class->name }}</p>
    </div>
  </section>
@endsection