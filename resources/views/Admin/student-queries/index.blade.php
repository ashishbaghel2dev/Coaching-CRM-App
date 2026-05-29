@extends('admin.layouts.app')

@section('title', 'Student Queries')

@section('content')
<div class="section-heading">
    <h4>Student Queries</h4>
    <div class="filter-btn">
        <a href="{{ route('queries.coaching.create') }}" class="login-detail-btn text-decoration-none">Coaching Form</a>
        <a href="{{ route('queries.computer.create') }}" class="fee-btn text-decoration-none">Computer Form</a>
    </div>
</div>

<form method="GET" action="{{ route('student-queries.index') }}" class="row g-2 align-items-end mb-3">
    <div class="col-md-2">
        <label class="form-label">Program</label>
        <select name="program_type" class="form-select">
            <option value="">All</option>
            <option value="coaching" {{ request('program_type') === 'coaching' ? 'selected' : '' }}>Coaching</option>
            <option value="computer" {{ request('program_type') === 'computer' ? 'selected' : '' }}>Computer</option>
        </select>
    </div>
    <div class="col-md-2">
        <label class="form-label">Tag</label>
        <select name="query_status" class="form-select">
            <option value="">All Tags</option>
            <option value="pending" {{ request('query_status') === 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="done" {{ request('query_status') === 'done' ? 'selected' : '' }}>Done</option>
            <option value="not_sure" {{ request('query_status') === 'not_sure' ? 'selected' : '' }}>Not Sure</option>
        </select>
    </div>
    <div class="col-md-2">
        <label class="form-label">Class</label>
        <select name="class_id" class="form-select">
            <option value="">All Classes</option>
            @foreach($classes as $class)
                <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <label class="form-label">From</label>
        <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
    </div>
    <div class="col-md-2">
        <label class="form-label">To</label>
        <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
    </div>
    <div class="col-md-3">
        <label class="form-label">Search</label>
        <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Name / phone / parent / course">
    </div>
    <div class="col-md-3">
        <button class="fee-btn">Filter</button>
        <a href="{{ route('student-queries.index') }}" class="login-detail-btn">Reset</a>
    </div>
</form>

<div class="query-admin-grid">
    <section>
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="mb-0">Coaching Queries</h5>
            <span class="badge bg-primary">{{ $coachingQueries->count() }}</span>
        </div>
        <div class="query-card-list">
            @forelse($coachingQueries as $query)
                @include('admin.student-queries.partials.card', ['query' => $query])
            @empty
                <div class="alert alert-warning">No coaching queries found.</div>
            @endforelse
        </div>
    </section>

    <section>
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="mb-0">Computer Queries</h5>
            <span class="badge bg-success">{{ $computerQueries->count() }}</span>
        </div>
        <div class="query-card-list">
            @forelse($computerQueries as $query)
                @include('admin.student-queries.partials.card', ['query' => $query])
            @empty
                <div class="alert alert-warning">No computer queries found.</div>
            @endforelse
        </div>
    </section>
</div>

<style>
    .query-admin-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
    }

    .query-card-list {
        display: grid;
        gap: 12px;
    }

    .student-query-card {
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        background: #fff;
        padding: 14px;
        box-shadow: 0 8px 22px rgba(15, 23, 42, 0.05);
    }

    .query-detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px 12px;
    }

    .query-detail-grid span {
        display: block;
        color: #64748b;
        font-size: 12px;
    }

    .query-detail-grid strong {
        color: #111827;
        font-size: 13px;
        overflow-wrap: anywhere;
    }

    @media (max-width: 1000px) {
        .query-admin-grid,
        .query-detail-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection
