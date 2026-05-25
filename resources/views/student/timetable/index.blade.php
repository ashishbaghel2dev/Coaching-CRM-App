@extends('student.layouts.app')

@section('title', 'My Timetable')
@section('page_title', 'My Timetable')
@section('page_subtitle', 'Subject, teacher, timing, and classmates')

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
                                <th>Teacher</th>
                                <th>Time</th>
                                <th>Students</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $item)
                                <tr>
                                    <td>{{ $item->subject }}</td>
                                    <td>{{ $item->teacher->name ?? '-' }}</td>
                                    <td>
                                        {{ $item->timeSlot ? \Carbon\Carbon::parse($item->timeSlot->start_time)->format('h:i A').' - '.\Carbon\Carbon::parse($item->timeSlot->end_time)->format('h:i A') : '-' }}
                                    </td>
                                    <td>{{ $item->students->map(fn ($classmate) => trim($classmate->first_name.' '.$classmate->last_name))->filter()->join(', ') ?: '-' }}</td>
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
