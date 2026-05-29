@extends('Frontend.layouts.app')

@section('title', 'Computer Query')

@section('content')
<section class="query-section">
    <div class="yg-container query-shell">
        <div class="query-copy">
            <span class="yg-pill">Computer Query</span>
            <h1>Send Computer Course Query</h1>
            <p>Share student details and course education interest so our team can guide the next step.</p>
            <a href="{{ route('queries.coaching.create') }}" class="query-alt-link">Coaching tuition query</a>
        </div>

        <form method="POST" action="{{ route('queries.computer.store') }}" class="query-form-card">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                    @error('name')<small class="text-danger">{{ $message }}</small>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Date of Birth</label>
                    <input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth') }}">
                    @error('date_of_birth')<small class="text-danger">{{ $message }}</small>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Gender</label>
                    <select name="gender" class="form-select" required>
                        <option value="">Select Gender</option>
                        <option value="male" {{ old('gender') === 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>Female</option>
                        <option value="other" {{ old('gender') === 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('gender')<small class="text-danger">{{ $message }}</small>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Father Name</label>
                    <input type="text" name="father_name" class="form-control" value="{{ old('father_name') }}" required>
                    @error('father_name')<small class="text-danger">{{ $message }}</small>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Contact</label>
                    <input type="text" name="contact_number" class="form-control" value="{{ old('contact_number') }}" required>
                    @error('contact_number')<small class="text-danger">{{ $message }}</small>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                    @error('email')<small class="text-danger">{{ $message }}</small>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Course Education</label>
                    <input type="text" name="course_education" class="form-control" value="{{ old('course_education') }}" required>
                    @error('course_education')<small class="text-danger">{{ $message }}</small>@enderror
                </div>
                <div class="col-12">
                    <button class="yg-btn query-submit">Submit Query</button>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection
