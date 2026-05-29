@php
    $statusMeta = [
        'pending' => ['label' => 'Pending', 'class' => 'bg-warning text-dark'],
        'done' => ['label' => 'Done', 'class' => 'bg-success'],
        'not_sure' => ['label' => 'Not Sure', 'class' => 'bg-secondary'],
    ][$query->query_status] ?? ['label' => 'Pending', 'class' => 'bg-warning text-dark'];
@endphp

<div class="student-query-card">
    <div class="d-flex justify-content-between gap-2 mb-3">
        <div>
            <strong>{{ $query->name }}</strong>
            <div class="text-muted small">
                Submitted {{ $query->created_at->format('d M Y, h:i A') }}
            </div>
        </div>
        <span class="badge {{ $statusMeta['class'] }}">{{ $statusMeta['label'] }}</span>
    </div>

    <div class="query-detail-grid mb-3">
        @if($query->program_type === 'coaching')
            <div><span>Class</span><strong>{{ $query->class->name ?? '-' }}</strong></div>
            <div><span>School</span><strong>{{ $query->school_name ?? '-' }}</strong></div>
            <div><span>Father</span><strong>{{ $query->father_name ?? '-' }}</strong></div>
            <div><span>Contact</span><strong>{{ $query->contact_number }}</strong></div>
            <div><span>Email</span><strong>{{ $query->email ?? '-' }}</strong></div>
            <div><span>Past Tuition</span><strong>{{ $query->past_tuition_notes ?? '-' }}</strong></div>
        @else
            <div><span>DOB</span><strong>{{ optional($query->date_of_birth)->format('d M Y') ?? '-' }}</strong></div>
            <div><span>Gender</span><strong>{{ ucfirst($query->gender ?? '-') }}</strong></div>
            <div><span>Father</span><strong>{{ $query->father_name ?? '-' }}</strong></div>
            <div><span>Contact</span><strong>{{ $query->contact_number }}</strong></div>
            <div><span>Email</span><strong>{{ $query->email ?? '-' }}</strong></div>
            <div><span>Course Education</span><strong>{{ $query->course_education ?? '-' }}</strong></div>
        @endif
    </div>

    <form method="POST" action="{{ route('student-queries.status', $query) }}" class="d-flex gap-2 align-items-center">
        @csrf
        @method('PATCH')
        <select name="query_status" class="form-select form-select-sm">
            <option value="pending" {{ $query->query_status === 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="done" {{ $query->query_status === 'done' ? 'selected' : '' }}>Done</option>
            <option value="not_sure" {{ $query->query_status === 'not_sure' ? 'selected' : '' }}>Not Sure</option>
        </select>
        <button class="btn btn-sm btn-outline-primary">Update</button>
    </form>
</div>
