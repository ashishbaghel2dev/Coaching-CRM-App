@extends('admin.layouts.app')

@section('title', 'Admin Profile')

@section('content')
<style>
    .profile-page {
        max-width: 1080px;
        margin: 0 auto;
    }

    .profile-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 18px;
    }

    .profile-head h4 {
        margin: 0;
        color: #111827;
        font-weight: 800;
    }

    .profile-head p {
        margin: 4px 0 0;
        color: #667085;
    }

    .profile-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(320px, 420px);
        gap: 18px;
    }

    .profile-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        box-shadow: 0 10px 28px rgba(15, 23, 42, .06);
    }

    .profile-card-head {
        padding: 18px 20px;
        border-bottom: 1px solid #edf0f5;
    }

    .profile-card-head h5 {
        margin: 0;
        color: #111827;
        font-size: 18px;
        font-weight: 800;
    }

    .profile-card-head p {
        margin: 5px 0 0;
        color: #667085;
        font-size: 13px;
    }

    .profile-card-body {
        padding: 20px;
    }

    .profile-avatar {
        width: 74px;
        height: 74px;
        display: grid;
        place-items: center;
        margin-bottom: 16px;
        border-radius: 8px;
        color: #fff;
        background: #0056b3;
        font-size: 28px;
        font-weight: 800;
    }

    .profile-meta {
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .profile-meta li {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 10px 0;
        border-top: 1px solid #edf0f5;
        color: #475467;
        font-size: 14px;
    }

    .profile-meta strong {
        color: #111827;
    }

    .form-label {
        font-weight: 700;
        color: #344054;
    }

    .form-text {
        color: #667085;
    }

    .profile-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 18px;
    }

    @media (max-width: 900px) {
        .profile-grid {
            grid-template-columns: 1fr;
        }

        .profile-head {
            display: block;
        }
    }
</style>

<div class="profile-page">
    <div class="profile-head">
        <div>
            <h4>Admin Profile</h4>
            <p>Update your account details and password.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">Back to Dashboard</a>
    </div>

    <div class="profile-grid">
        <div class="profile-card">
            <div class="profile-card-head">
                <h5>Profile Details</h5>
                <p>These details are used for your admin account and navbar name.</p>
            </div>
            <div class="profile-card-body">
                <form method="POST" action="{{ route('admin.profile.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input id="name" type="text" name="name" class="form-control" value="{{ old('name', $admin->name) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input id="username" type="text" name="username" class="form-control" value="{{ old('username', $admin->username) }}" required>
                        <div class="form-text">Use this username for login.</div>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input id="phone" type="text" name="phone" class="form-control" value="{{ old('phone', $admin->phone) }}" placeholder="Optional">
                    </div>

                    <div class="profile-actions">
                        <button type="submit" class="btn btn-primary">Update Details</button>
                    </div>
                </form>
            </div>
        </div>

        <div>
            <div class="profile-card mb-3">
                <div class="profile-card-body">
                    <div class="profile-avatar">
                        {{ strtoupper(substr($admin->name ?: $admin->username, 0, 1)) }}
                    </div>
                    <h5 class="mb-1">{{ $admin->name }}</h5>
                    <p class="text-muted mb-3">{{ $admin->username }}</p>
                    <ul class="profile-meta">
                        <li><span>Role</span><strong>{{ ucfirst($admin->role) }}</strong></li>
                        <li><span>Status</span><strong>{{ $admin->status ? 'Active' : 'Blocked' }}</strong></li>
                        <li><span>Phone</span><strong>{{ $admin->phone ?: '-' }}</strong></li>
                    </ul>
                </div>
            </div>

            <div class="profile-card">
                <div class="profile-card-head">
                    <h5>Change Password</h5>
                    <p>Enter your current password before setting a new one.</p>
                </div>
                <div class="profile-card-body">
                    <form method="POST" action="{{ route('admin.profile.password') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="current_password" class="form-label">Current Password</label>
                            <input id="current_password" type="password" name="current_password" class="form-control" autocomplete="current-password" required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">New Password</label>
                            <input id="password" type="password" name="password" class="form-control" autocomplete="new-password" required>
                            <div class="form-text">Minimum 8 characters.</div>
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Confirm New Password</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" autocomplete="new-password" required>
                        </div>

                        <div class="profile-actions">
                            <button type="submit" class="btn btn-dark">Update Password</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
