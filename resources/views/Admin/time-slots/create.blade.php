@extends('admin.layouts.app')

@section('title', isset($timeSlot) ? 'Edit Time Slot' : 'Manage Time Slots')

@section('content')
<div class="container-fluid">
    <div class="section-heading">
        <h4>Time Slots</h4>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="mb-3">{{ isset($timeSlot) ? 'Edit Slot' : 'Create Slot' }}</h5>

                    <form method="POST" action="{{ isset($timeSlot) ? route('time-slots.update', $timeSlot) : route('time-slots.store') }}">
                        @csrf
                        @if(isset($timeSlot))
                            @method('PUT')
                        @endif

                        <div class="mb-3">
                            <label class="form-label">Slot Name</label>
                            <input type="text" name="slot_name" class="form-control" value="{{ old('slot_name', $timeSlot->slot_name ?? '') }}" placeholder="Period 1" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Start Time</label>
                            <input type="time" name="start_time" class="form-control" value="{{ old('start_time', isset($timeSlot) ? substr($timeSlot->start_time, 0, 5) : '') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">End Time</label>
                            <input type="time" name="end_time" class="form-control" value="{{ old('end_time', isset($timeSlot) ? substr($timeSlot->end_time, 0, 5) : '') }}" required>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="fee-btn">
                                {{ isset($timeSlot) ? 'Update Slot' : 'Create Slot' }}
                            </button>
                            @if(isset($timeSlot))
                                <a href="{{ route('time-slots.create') }}" class="login-detail-btn">Cancel</a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Slot</th>
                                <th>Start</th>
                                <th>End</th>
                                <th>Used In</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($timeSlots as $slot)
                                <tr>
                                    <td><strong>{{ $slot->slot_name }}</strong></td>
                                    <td>{{ \Carbon\Carbon::parse($slot->start_time)->format('h:i A') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($slot->end_time)->format('h:i A') }}</td>
                                    <td>{{ $slot->timetables_count }} timetables</td>
                                    <td class="d-flex gap-2">
                                        <a href="{{ route('time-slots.edit', $slot) }}" class="edit-btn">Edit</a>
                                        <form action="{{ route('time-slots.destroy', $slot) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button class="delete-btn" onclick="return confirm('Delete this time slot?')">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">No time slots found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-3">{{ $timeSlots->links() }}</div>
        </div>
    </div>
</div>
@endsection
