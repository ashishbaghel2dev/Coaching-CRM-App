@extends('admin.layouts.app')

@section('title', 'Maintenance')

@section('content')
<div class="container-fluid">
    <div class="student-detail-header">
        <div>
            <h4>Maintenance</h4>
            <p class="breadcrum">Dashboard / Settings / Maintenance</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="mb-2">Cache Tools</h5>
                    <p class="text-muted small">Use after changing .env, routes, views, or deployment files.</p>

                    <div class="d-flex flex-wrap gap-2">
                        <form method="POST" action="{{ route('maintenance.optimize-clear') }}">
                            @csrf
                            <button class="fee-btn" onclick="return confirm('Clear all Laravel caches?')">
                                Clear All Cache
                            </button>
                        </form>

                        <form method="POST" action="{{ route('maintenance.config-clear') }}">
                            @csrf
                            <button class="login-detail-btn" onclick="return confirm('Clear config cache?')">
                                Clear Config
                            </button>
                        </form>

                        <form method="POST" action="{{ route('maintenance.views-clear') }}">
                            @csrf
                            <button class="login-detail-btn" onclick="return confirm('Clear compiled views?')">
                                Clear Views
                            </button>
                        </form>

                        <form method="POST" action="{{ route('maintenance.routes-clear') }}">
                            @csrf
                            <button class="login-detail-btn" onclick="return confirm('Clear route cache?')">
                                Clear Routes
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="mb-2">Bill Storage Cleanup</h5>
                    <p class="text-muted small">Deletes old generated PDF/ZIP files only. Database fee and invoice records are not deleted.</p>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <span>Old stored bills</span>
                            <strong>{{ $storedBills['count'] }} files / {{ $storedBills['size'] }}</strong>
                        </div>
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <span>Temporary bill files</span>
                            <strong>{{ $tempBills['count'] }} files / {{ $tempBills['size'] }}</strong>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <form method="POST" action="{{ route('maintenance.delete-stored-bills') }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-warning" onclick="return confirm('Delete old stored bill PDFs and ZIPs?')">
                                Delete Stored Bills
                            </button>
                        </form>

                        <form method="POST" action="{{ route('maintenance.delete-temp-bills') }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-outline-warning" onclick="return confirm('Delete temporary bill files?')">
                                Delete Temp Bills
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
