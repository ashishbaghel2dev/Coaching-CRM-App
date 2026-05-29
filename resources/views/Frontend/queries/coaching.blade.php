@extends('Frontend.layouts.app')

@section('title', 'Coaching Query')

@section('content')
<section class="query-section">
    <div class="yg-container query-shell">
        <div class="query-copy">
            <span class="yg-pill">Coaching Query</span>
            <h1>Send Coaching Admission Query</h1>
            <p>Submit the student details and our team will follow up with class and tuition guidance.</p>
            <a href="{{ route('queries.computer.create') }}" class="query-alt-link">Computer course query</a>
        </div>

        <form method="POST" action="{{ route('queries.coaching.store') }}" class="query-form-card">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                    @error('name')<small class="text-danger">{{ $message }}</small>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Class</label>
                    <select name="class_id" class="form-select" required>
                        <option value="">Select Class</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ old('class_id') == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                        @endforeach
                    </select>
                    @error('class_id')<small class="text-danger">{{ $message }}</small>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Father Name</label>
                    <input type="text" name="father_name" class="form-control" value="{{ old('father_name') }}" required>
                    @error('father_name')<small class="text-danger">{{ $message }}</small>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">School Name</label>
                    <input type="text" name="school_name" class="form-control" value="{{ old('school_name') }}">
                    @error('school_name')<small class="text-danger">{{ $message }}</small>@enderror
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
                    <label class="form-label">Past Tuition Notes</label>
                    <textarea name="past_tuition_notes" class="form-control" rows="4">{{ old('past_tuition_notes') }}</textarea>
                    @error('past_tuition_notes')<small class="text-danger">{{ $message }}</small>@enderror
                </div>
                <div class="col-12">
                    <button class="yg-btn query-submit">Submit Query</button>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection
