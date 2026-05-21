@extends('admin.layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="section-heading">
    <div>
        <h4>Notifications</h4>
        <p class="mb-0 text-muted">Today: {{ $todayCount }} notifications</p>
    </div>
</div>

<div class="dashboard-card mb-3">
    <form method="GET" action="{{ route('notifications.index') }}" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label">Particular Day</label>
            <input type="date" name="date" value="{{ request('date') }}" class="form-control">
        </div>
        <div class="col-md-2">
            <label class="form-label">Type</label>
            <select name="type" class="form-select">
                <option value="">All</option>
                @foreach($types as $type)
                    <option value="{{ $type }}" {{ request('type') === $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Role</label>
            <select name="role" class="form-select">
                <option value="">All</option>
                @foreach($roles as $role)
                    <option value="{{ $role }}" {{ request('role') === $role ? 'selected' : '' }}>{{ ucfirst($role) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Search</label>
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Teacher, student, fees...">
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button class="fee-btn">Filter</button>
            <a href="{{ route('notifications.index') }}" class="login-detail-btn text-decoration-none">Reset</a>
        </div>
    </form>
</div>

<div class="dashboard-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Receiver</th>
                    <th>Notification</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($notifications as $notification)
                    <tr>
                        <td>{{ $notification->created_at?->format('d M Y h:i A') }}</td>
                        <td><span class="badge bg-info">{{ ucfirst($notification->type) }}</span></td>
                        <td>
                            {{ $notification->user->name ?? ucfirst($notification->role ?? 'All') }}
                            <div class="text-muted small">{{ ucfirst($notification->role ?? '-') }}</div>
                        </td>
                        <td>
                            <strong>{{ $notification->title }}</strong>
                            <div class="text-muted">{{ $notification->message }}</div>
                        </td>
                        <td>
                            @if($notification->admin_action_url)
                                <a href="{{ $notification->admin_action_url }}" class="fee-btn">{{ $notification->admin_action_label }}</a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No notifications found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $notifications->links() }}</div>
@endsection
