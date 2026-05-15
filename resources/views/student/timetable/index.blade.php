@extends('student.layouts.app')

@section('title', 'My Timetable')
@section('page_title', 'My Timetable')
@section('page_subtitle', 'Assigned classes and time slots')

@section('content')
<div class="row g-3">
    @forelse($timetables as $day => $items)
        <div class="col-lg-6">
            <div class="portal-card h-100">
                <h5 class="mb-3">{{ $day }}</h5>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Subject</th>
                                <th>Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $item)
                                <tr>
                                    <td>{{ $item->subject }}</td>
                                    <td>
                                        {{ $item->timeSlot->slot_name ?? '-' }}
                                        <div class="text-muted small">
                                            {{ $item->timeSlot ? $item->timeSlot->start_time.' - '.$item->timeSlot->end_time : '' }}
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="portal-card text-center text-muted">No timetable assigned yet.</div>
        </div>
    @endforelse
</div>
@endsection
