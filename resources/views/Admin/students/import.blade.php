@extends('admin.layouts.app')

@section('title', 'Import Students')

@section('content')
<section class="student-form-section">
    <div class="container-fluid">
        <div class="section-heading">
            <div>
                <h4>Import Students</h4>
                <p class="mb-0 text-muted">Upload CSV or XLSX file. Existing students are updated by username, student_id, or admission_number.</p>
            </div>
            <div class="filter-btn">
                <a href="{{ route('students.template') }}" class="fee-btn text-decoration-none">
                    <i class="fa-solid fa-download"></i> Template
                </a>
                <a href="{{ route('students.index') }}" class="login-detail-btn text-decoration-none">Back</a>
            </div>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="part-box">
            <div class="part-head">Upload Excel File</div>
            <form method="POST" action="{{ route('students.import') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-3 align-items-end">
                    <div class="col-md-8">
                        <label class="form-label">Student File</label>
                        <input type="file" name="student_file" class="form-control" accept=".csv,.txt,.xlsx" required>
                        <small class="text-muted d-block mt-2">
                            Required columns: first_name, father_name, contact_number. For login, username/password can be filled or auto defaults will be used.
                        </small>
                    </div>
                    <div class="col-md-4">
                        <button class="btn btn-success w-100">Import Students</button>
                    </div>
                </div>
            </form>
        </div>

        <div class="dashboard-card mt-3">
            <h5 class="mb-3">Column Guide</h5>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <tbody>
                        <tr>
                            <th>Student Type</th>
                            <td><code>program_type</code>: coaching or computer</td>
                        </tr>
                        <tr>
                            <th>Class</th>
                            <td><code>class_name</code> or <code>class_code</code>. If class does not exist, it will be created from class_name.</td>
                        </tr>
                        <tr>
                            <th>Computer Student</th>
                            <td>Use <code>course_name</code> and <code>course_duration</code>; class will stay null.</td>
                        </tr>
                        <tr>
                            <th>Updates</th>
                            <td>Matching username, student_id, or admission_number updates the old student instead of creating duplicate.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection
