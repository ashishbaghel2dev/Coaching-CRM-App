@extends('student.layouts.app')

@section('title', 'Edit Profile')
@section('page_title', 'Edit Profile')
@section('page_subtitle', 'Update your basic personal and login details')

@section('content')
@php
    $age = $student->date_of_birth ? $student->date_of_birth->age : null;
@endphp

<form method="POST" action="{{ route('student.profile.update') }}" class="student-profile-form">
    @csrf
    @method('PUT')

    @if($pendingRequest)
        <div class="alert alert-warning">
            Your profile update request is pending admin approval. Submitting again will replace the previous pending request.
        </div>
    @endif

    <div class="portal-card student-profile-card mb-3">
        <div class="student-section-head">
            <div>
                <h5 class="mb-0">Personal Information</h5>
                <small class="text-muted">Only basic profile fields are editable here.</small>
            </div>
        </div>

        <div class="student-profile-grid">
            <label>
                <span>First Name</span>
                <input type="text" name="first_name" value="{{ old('first_name', $student->first_name) }}" class="form-control @error('first_name') is-invalid @enderror" required>
                @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </label>

            <label>
                <span>Last Name</span>
                <input type="text" name="last_name" value="{{ old('last_name', $student->last_name) }}" class="form-control @error('last_name') is-invalid @enderror">
                @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </label>

            <label>
                <span>Father Name</span>
                <input type="text" name="father_name" value="{{ old('father_name', $student->father_name) }}" class="form-control @error('father_name') is-invalid @enderror" required>
                @error('father_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </label>

            <label>
                <span>Gmail / Email</span>
                <input type="email" name="email" value="{{ old('email', $student->email) }}" class="form-control @error('email') is-invalid @enderror" placeholder="name@gmail.com">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </label>

            <label>
                <span>Gender</span>
                <select name="gender" class="form-select @error('gender') is-invalid @enderror" required>
                    <option value="male" {{ old('gender', $student->gender) === 'male' ? 'selected' : '' }}>Male</option>
                    <option value="female" {{ old('gender', $student->gender) === 'female' ? 'selected' : '' }}>Female</option>
                    <option value="other" {{ old('gender', $student->gender) === 'other' ? 'selected' : '' }}>Other</option>
                </select>
                @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </label>

            <label>
                <span>Date of Birth {{ $age ? '(Age '.$age.')' : '' }}</span>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth', optional($student->date_of_birth)->format('Y-m-d')) }}" class="form-control @error('date_of_birth') is-invalid @enderror">
                @error('date_of_birth')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </label>

            <label>
                <span>Religion</span>
                <input type="text" name="religion" value="{{ old('religion', $student->religion) }}" class="form-control @error('religion') is-invalid @enderror">
                @error('religion')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </label>

            <label>
                <span>Category</span>
                <input type="text" name="category" value="{{ old('category', $student->category) }}" class="form-control @error('category') is-invalid @enderror">
                @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </label>

            <label class="student-profile-wide">
                <span>School</span>
                <input type="text" name="school_name" value="{{ old('school_name', $student->school_name) }}" class="form-control @error('school_name') is-invalid @enderror">
                @error('school_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </label>

            <label class="student-profile-wide">
                <span>Address</span>
                <textarea name="address" rows="3" class="form-control @error('address') is-invalid @enderror">{{ old('address', $student->address) }}</textarea>
                @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </label>
        </div>
    </div>

    <div class="portal-card student-profile-card">
        <div class="student-section-head">
            <div>
                <h5 class="mb-0">Login Details</h5>
                <small class="text-muted">Leave password blank if you do not want to change it.</small>
            </div>
        </div>

        <div class="student-profile-grid">
            <label>
                <span>Username</span>
                <input type="text" name="username" value="{{ old('username', $student->username) }}" class="form-control @error('username') is-invalid @enderror" required>
                @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </label>

            <label>
                <span>New Password</span>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password">
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </label>

            <label>
                <span>Confirm Password</span>
                <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password">
            </label>
        </div>
    </div>

    <div class="student-save-bar">
        <a href="{{ route('student.dashboard') }}" class="btn btn-outline-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-paper-plane"></i> Send for Approval
        </button>
    </div>
</form>
@endsection
