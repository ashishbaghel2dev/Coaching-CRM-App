@extends('admin.layouts.app')

@section('title', 'Add Student')

@section('content')




<section class="student-form-section">
    <div class="container-fluid">
    <h4>Add New Student</h4>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Validation Errors -->
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

<form method="POST"
      action="{{ route('students.store') }}"
      enctype="multipart/form-data">
    
        @csrf

        <div class="row">

            <div class="row justify-content-center mb-3">
            <div class="col-lg-3">
   

    <div class="profile-upload-box text-center">
 <label class="form-label">Student Image</label>

        <div class="avatar-wrapper">
            <img
                id="imagePreview"
                src="{{ asset('images/user.png') }}"
                alt="New Student"
                class="avatar-img"
         
            >
        </div>

        <!-- Upload Button -->
        <label class="upload-btn mt-3">
            ⬆ Upload Picture
            <input
                type="file"
                name="image"
                accept="image/*"
                hidden
                onchange="previewStudentImage(event)"
            >
        </label>

        <p class="text-muted mt-2" style="font-size: 12px;">
            JPG, PNG or WEBP (Max 2MB)
        </p>
    </div>
</div>

            </div>

  <div class="part-box">
    <div class="part-head">
        Admission Details
    </div>
<div class="row">
    <div class="col-md-12 mb-3">
        <label class="form-label d-block">Student Type *</label>
        <div class="d-flex gap-3 flex-wrap">
            <label class="form-check">
                <input type="radio" name="program_type" value="coaching" class="form-check-input" {{ old('program_type', 'coaching') == 'coaching' ? 'checked' : '' }}>
                <span class="form-check-label">Coaching</span>
            </label>
            <label class="form-check">
                <input type="radio" name="program_type" value="computer" class="form-check-input" {{ old('program_type') == 'computer' ? 'checked' : '' }}>
                <span class="form-check-label">Computer Classes</span>
            </label>
        </div>
    </div>

    <div class="col-md-3 mb-3">
                <label class="form-label">Academic Year *</label>
                <input type="text" name="academic_year" class="form-control" value="{{ old('academic_year') }}" required>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label">Student ID *</label>
                <input type="text" name="student_id" class="form-control" value="{{ old('student_id', $suggestedStudentId) }}" required>
                <small class="text-muted">Suggested next ID based on the last student entry.</small>
            </div>


            <div class="col-md-3 mb-3">
                <label class="form-label">Admission No *</label>
                <input type="text" name="admission_number" class="form-control" value="{{ old('admission_number', $suggestedAdmissionNumber) }}" required>
                <small class="text-muted">Suggested next admission number.</small>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label">Admission Date *</label>
                <input type="date" name="admission_date" class="form-control" value="{{ old('admission_date') }}" required>
            </div>
</div>
  </div>

            
  <div class="part-box">
     <div class="part-head">
       Personal Information

    </div>

    <div class="row">
   <div class="col-md-4 mb-3">
                <label class="form-label">First Name *</label>
                <input type="text" name="first_name" class="form-control" value="{{ old('first_name') }}" required>
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Last Name</label>
                <input type="text" name="last_name" class="form-control" value="{{ old('last_name') }}">
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Gender *</label>
                <select name="gender" class="form-control" required>
                    <option value="">Select</option>
                    <option value="male" {{ old('gender')=='male'?'selected':'' }}>Male</option>
                    <option value="female" {{ old('gender')=='female'?'selected':'' }}>Female</option>
                    <option value="other" {{ old('gender')=='other'?'selected':'' }}>Other</option>
                </select>
            </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Date of Birth</label>
                <input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth') }}">
            </div>
            <!-- Class -->
            <div class="col-md-4 mb-3">
                <label class="form-label">Class <small class="text-muted">(optional)</small></label>
                <select name="class_id" class="form-control class-field" data-null-checkbox="classNull">
                    <option value="">Select Class</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ old('class_id')==$class->id?'selected':'' }}>
                            {{ $class->name }}
                        </option>
                    @endforeach
                </select>
                <label class="form-check mt-2">
                    <input type="checkbox" name="class_not_applicable" value="1" class="form-check-input class-null-toggle" id="classNull" {{ old('class_not_applicable') || old('program_type') === 'computer' ? 'checked' : '' }}>
                    <span class="form-check-label">Not applicable / keep null</span>
                </label>
            </div>
            <!-- Parent Info -->
            <div class="col-md-4 mb-3">
                <label class="form-label">Father Name *</label>
                <input type="text" name="father_name" class="form-control" value="{{ old('father_name') }}" required>
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Father Number</label>
                <input type="text" name="father_number" class="form-control" value="{{ old('father_number') }}">
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Mother Name</label>
                <input type="text" name="mother_name" class="form-control" value="{{ old('mother_name') }}">
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Mother Number</label>
                <input type="text" name="mother_number" class="form-control" value="{{ old('mother_number') }}">
            </div>

            <!-- Contact -->
            <div class="col-md-4 mb-3">
                <label class="form-label">Contact Number *</label>
                <input type="text" name="contact_number" class="form-control" value="{{ old('contact_number') }}" required>
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}">
            </div>
              
             <!-- Misc -->
            <div class="col-md-4 mb-3">
                <label class="form-label">Religion</label>
                <input type="text" name="religion" class="form-control" value="{{ old('religion') }}">
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Category</label>
                <input type="text" name="category" class="form-control" value="{{ old('category') }}">
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">School Name</label>
                <input type="text" name="school_name" class="form-control" value="{{ old('school_name') }}">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Computer Course</label>
                <input type="text" name="course_name" class="form-control course-field" value="{{ old('course_name') }}" placeholder="DCA / ADCA / Tally" data-null-checkbox="courseNameNull">
                <label class="form-check mt-2">
                    <input type="checkbox" name="course_name_not_applicable" value="1" class="form-check-input course-null-toggle" id="courseNameNull" {{ old('course_name_not_applicable') || old('program_type', 'coaching') === 'coaching' ? 'checked' : '' }}>
                    <span class="form-check-label">Not applicable / keep null</span>
                </label>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Course Duration</label>
                <input type="text" name="course_duration" class="form-control course-field" value="{{ old('course_duration') }}" placeholder="3 months / 6 months" data-null-checkbox="courseDurationNull">
                <label class="form-check mt-2">
                    <input type="checkbox" name="course_duration_not_applicable" value="1" class="form-check-input course-null-toggle" id="courseDurationNull" {{ old('course_duration_not_applicable') || old('program_type', 'coaching') === 'coaching' ? 'checked' : '' }}>
                    <span class="form-check-label">Not applicable / keep null</span>
                </label>
            </div>
             <div class="col-md-12 mb-3">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="3">{{ old('address') }}</textarea>
            </div>

    </div>
  </div>

            <div class="part-box">
     <div class="part-head">
       Sibling / Family Billing

    </div>

    <div class="row">
            <div class="col-md-12 mb-3">
                <label class="form-label">Select Sibling Students</label>
                <select name="sibling_ids[]" class="form-control" multiple size="6">
                    @foreach($siblingStudents as $siblingStudent)
                        <option value="{{ $siblingStudent->id }}" {{ in_array($siblingStudent->id, old('sibling_ids', [])) ? 'selected' : '' }}>
                            {{ $siblingStudent->full_name }} ({{ $siblingStudent->student_id }} / {{ $siblingStudent->admission_number }}) - Father: {{ $siblingStudent->father_name }}
                        </option>
                    @endforeach
                </select>
                <small class="text-muted">Hold Ctrl (Windows) or Command (Mac) to select more than one sibling. Students linked here can get one combined family bill.</small>
            </div>
    </div>
            </div>

            <!-- Student Info -->
         

            <div class="part-box">
     <div class="part-head">
       Login Information

    </div>

    <div class="row">
  <div class="col-md-6 mb-3">
                <label class="form-label">Username *</label>
                <input type="text" name="username" class="form-control" value="{{ old('username') }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Password *</label>
                <input type="password" name="password" class="form-control" required>
            </div>
    </div>
            </div>



           
            
            <!-- Login -->
          
           
 

            <div class="part-box">
     <div class="part-head">
       Other

    </div>

    <div class="row">

             <div class="col-md-8 mb-3">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
            </div>

            <!-- Status -->
            <div class="col-md-4 mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                    <option value="active" selected>Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>

    </div>
            </div>
         
            <!-- Submit -->
            <div class="col-md-12 text-end">
                <button class="btn btn-success">Create Student</button>
                <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
            </div>

        </div>
    </form>
</div>  
</section>

    <script>
function previewStudentImage(event) {
    if (!event.target.files.length) {
        return;
    }

    const preview = document.getElementById('imagePreview');
    preview.src = URL.createObjectURL(event.target.files[0]);
}

function syncCourseOptionalFields() {
    const selectedType = document.querySelector('input[name="program_type"]:checked')?.value || 'coaching';
    const isCoaching = selectedType === 'coaching';
    const isComputer = selectedType === 'computer';

    document.querySelectorAll('.class-null-toggle').forEach(function (checkbox) {
        if (isComputer) {
            checkbox.checked = true;
        }
    });

    document.querySelectorAll('.class-field').forEach(function (field) {
        const checkbox = document.getElementById(field.dataset.nullCheckbox);
        const shouldDisable = isComputer || checkbox?.checked;

        field.disabled = shouldDisable;
        if (shouldDisable) {
            field.value = '';
        }
    });

    document.querySelectorAll('.course-null-toggle').forEach(function (checkbox) {
        if (isCoaching) {
            checkbox.checked = true;
        }
    });

    document.querySelectorAll('.course-field').forEach(function (field) {
        const checkbox = document.getElementById(field.dataset.nullCheckbox);
        const shouldDisable = isCoaching || checkbox?.checked;

        field.disabled = shouldDisable;
        if (shouldDisable) {
            field.value = '';
        }
    });
}

document.querySelectorAll('input[name="program_type"], .course-null-toggle, .class-null-toggle').forEach(function (input) {
    input.addEventListener('change', syncCourseOptionalFields);
});

syncCourseOptionalFields();
</script>



@endsection
