@extends('admin.layouts.app')

@section('title', 'Student Profile Requests')

@section('content')
@php
    $labels = [
        'first_name' => 'First Name',
        'last_name' => 'Last Name',
        'father_name' => 'Father Name',
        'email' => 'Email',
        'gender' => 'Gender',
        'date_of_birth' => 'Date of Birth',
        'religion' => 'Religion',
        'category' => 'Category',
        'school_name' => 'School',
        'address' => 'Address',
        'username' => 'Username',
        'password' => 'Password',
    ];
@endphp

<div class="container-fluid">
    <div class="student-detail-header">
        <div>
            <h4>Student Profile Requests</h4>
            <p class="breadcrum">Dashboard / Settings / Profile Requests</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error') || (($errors ?? null) && $errors->any()))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') ?: $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="dashboard-card mb-3">
        <form method="GET" action="{{ route('admin.profile-requests.index') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ $status === 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ $status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                    <option value="all" {{ $status === 'all' ? 'selected' : '' }}>All</option>
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Student name, admission no, username">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button class="fee-btn">Filter</button>
                <a href="{{ route('admin.profile-requests.index') }}" class="login-detail-btn text-decoration-none">Reset</a>
            </div>
        </form>
    </div>

    <div class="row g-3">
        @forelse($requests as $requestItem)
            @php($student = $requestItem->student)
            <div class="col-12">
                <div class="dashboard-card">
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                        <div>
                            <h5 class="mb-1">{{ $student->full_name ?? 'Student' }}</h5>
                            <div class="text-muted small">
                                {{ $student->admission_number ?? '-' }} |
                                {{ ucfirst($student->program_type ?? 'student') }} |
                                {{ $student->class->name ?? $student->course_name ?? '-' }}
                            </div>
                            <div class="text-muted small">Submitted {{ $requestItem->created_at?->diffForHumans() }}</div>
                        </div>
                        <span class="badge bg-{{ $requestItem->status === 'approved' ? 'success' : ($requestItem->status === 'rejected' ? 'danger' : 'warning text-dark') }}">
                            {{ ucfirst($requestItem->status) }}
                        </span>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Field</th>
                                    <th>Current</th>
                                    <th>Requested</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach(($requestItem->changes ?? []) as $field => $value)
                                    @continue($field === 'password_changed')
                                    <tr>
                                        <td>{{ $labels[$field] ?? ucfirst(str_replace('_', ' ', $field)) }}</td>
                                        <td>
                                            @if($field === 'password')
                                                <span class="text-muted">Hidden</span>
                                            @else
                                                {{ data_get($student, $field) ?: '-' }}
                                            @endif
                                        </td>
                                        <td>
                                            @if($field === 'password')
                                                <span class="badge bg-secondary">New password requested</span>
                                            @else
                                                {{ $value ?: '-' }}
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if($requestItem->status === 'pending')
                        <div class="d-flex flex-wrap gap-2 justify-content-end">
                            <form method="POST" action="{{ route('admin.profile-requests.reject', $requestItem) }}" class="d-flex gap-2 flex-wrap">
                                @csrf
                                @method('PATCH')
                                <input type="text" name="review_note" class="form-control form-control-sm" placeholder="Reject note optional">
                                <button class="login-detail-btn bg-danger text-white border-danger">Reject</button>
                            </form>
                            <form method="POST" action="{{ route('admin.profile-requests.approve', $requestItem) }}">
                                @csrf
                                @method('PATCH')
                                <button class="fee-btn">Approve & Update</button>
                            </form>
                        </div>
                    @else
                        <div class="text-muted small">
                            Reviewed by {{ $requestItem->reviewer->name ?? 'Admin' }} {{ $requestItem->reviewed_at ? 'on '.$requestItem->reviewed_at->format('d M Y h:i A') : '' }}
                            @if($requestItem->review_note)
                                | Note: {{ $requestItem->review_note }}
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="dashboard-card text-center text-muted py-4">No profile update requests found.</div>
            </div>
        @endforelse
    </div>

    <div class="mt-3">{{ $requests->links() }}</div>
</div>
@endsection
