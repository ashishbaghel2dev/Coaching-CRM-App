@extends('admin.layouts.app')

@section('title', 'Trash Teachers')

@section('content')
<div class="container-fluid">
    <div class="section-heading d-flex justify-content-between align-items-center">
        <h4>Trash Teachers</h4>

        <a href="{{ route('teachers.index') }}" class="fee-btn">
            Back to Teachers
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Teacher</th>
                        <th>Type</th>
                        <th>Phone</th>
                        <th>Access</th>
                        <th>Deleted At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($teachers as $teacher)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <strong>{{ $teacher->name }}</strong>
                                <div class="text-muted small">
                                    {{ $teacher->employee_code }} | {{ $teacher->user->username ?? 'Login removed' }}
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-secondary text-capitalize">{{ $teacher->teacher_type ?? 'coaching' }}</span>
                            </td>
                            <td>{{ $teacher->phone ?? '-' }}</td>
                            <td>
                                {{ ($teacher->teacher_type ?? 'coaching') === 'computer' ? $teacher->assigned_students_count.' students assigned' : $teacher->classes_count.' classes assigned' }}
                            </td>
                            <td>{{ $teacher->deleted_at?->format('d M Y') ?? '-' }}</td>
                            <td class="d-flex gap-2">
                                <form action="{{ route('teachers.restore', $teacher->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Restore this teacher?')">
                                        Restore
                                    </button>
                                </form>

                                <form action="{{ route('teachers.forceDelete', $teacher->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this teacher permanently? This will also remove the teacher login.')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No trashed teachers found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $teachers->links() }}</div>
</div>
@endsection
