@extends('admin.layouts.app')

@section('title', 'Create Time Slot')

@section('content')

<div class="container">
    <h2>Create Time Slot</h2>

    @if(session('success'))
        <div style="color: green;">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('time-slots.store') }}">
        @csrf

        <label>Slot Name</label>
        <input type="text" name="slot_name" class="form-control" placeholder="Period 1" required>
        <br>

        <label>Start Time</label>
        <input type="time" name="start_time" class="form-control" required>
        <br>

        <label>End Time</label>
        <input type="time" name="end_time" class="form-control" required>
        <br>

        <button type="submit" class="btn btn-primary">Create Slot</button>
    </form>
</div>

@endsection
