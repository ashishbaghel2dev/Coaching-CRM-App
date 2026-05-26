@extends('admin.layouts.app')

@section('title', 'SMTP Settings')

@section('content')
<div class="container-fluid">
    <div class="student-detail-header">
        <div>
            <h4>SMTP Settings</h4>
            <p class="breadcrum">Dashboard / Settings / SMTP Settings</p>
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
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="mb-3">Mail Server Configuration</h5>
                    <form method="POST" action="{{ route('mail-settings.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Mailer</label>
                                <select name="MAIL_MAILER" class="form-select" required>
                                    @foreach(['smtp' => 'SMTP', 'log' => 'Log', 'array' => 'Array'] as $value => $label)
                                        <option value="{{ $value }}" {{ old('MAIL_MAILER', $settings['MAIL_MAILER']) === $value ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Scheme</label>
                                <select name="MAIL_SCHEME" class="form-select">
                                    <option value="">Auto</option>
                                    <option value="smtp" {{ old('MAIL_SCHEME', $settings['MAIL_SCHEME']) === 'smtp' ? 'selected' : '' }}>smtp</option>
                                    <option value="smtps" {{ old('MAIL_SCHEME', $settings['MAIL_SCHEME']) === 'smtps' ? 'selected' : '' }}>smtps</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Encryption</label>
                                <select name="MAIL_ENCRYPTION" class="form-select">
                                    <option value="">None</option>
                                    <option value="tls" {{ old('MAIL_ENCRYPTION', $settings['MAIL_ENCRYPTION']) === 'tls' ? 'selected' : '' }}>TLS</option>
                                    <option value="ssl" {{ old('MAIL_ENCRYPTION', $settings['MAIL_ENCRYPTION']) === 'ssl' ? 'selected' : '' }}>SSL</option>
                                </select>
                            </div>

                            <div class="col-md-8">
                                <label class="form-label">Host</label>
                                <input type="text" name="MAIL_HOST" class="form-control" value="{{ old('MAIL_HOST', $settings['MAIL_HOST']) }}" placeholder="smtp.gmail.com">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Port</label>
                                <input type="number" name="MAIL_PORT" class="form-control" value="{{ old('MAIL_PORT', $settings['MAIL_PORT']) }}" placeholder="587">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Username</label>
                                <input type="text" name="MAIL_USERNAME" class="form-control" value="{{ old('MAIL_USERNAME', $settings['MAIL_USERNAME']) }}" autocomplete="off">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Password / App Password</label>
                                <input type="password" name="MAIL_PASSWORD" class="form-control" value="" autocomplete="new-password" placeholder="Leave blank to keep current password">
                                <small class="text-muted">For Gmail, use a fresh App Password.</small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">From Email</label>
                                <input type="email" name="MAIL_FROM_ADDRESS" class="form-control" value="{{ old('MAIL_FROM_ADDRESS', $settings['MAIL_FROM_ADDRESS']) }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">From Name</label>
                                <input type="text" name="MAIL_FROM_NAME" class="form-control" value="{{ old('MAIL_FROM_NAME', $settings['MAIL_FROM_NAME']) }}" placeholder="PromotionAdda">
                            </div>
                        </div>

                        <div class="text-end mt-4">
                            <button class="fee-btn">Save SMTP Settings</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body">
                    <h5 class="mb-3">Gmail Quick Setup</h5>
                    <div class="small text-muted">
                        <p class="mb-2"><strong>Host:</strong> smtp.gmail.com</p>
                        <p class="mb-2"><strong>Port:</strong> 587</p>
                        <p class="mb-2"><strong>Scheme:</strong> smtp</p>
                        <p class="mb-2"><strong>Encryption:</strong> tls</p>
                        <p class="mb-0">Use Gmail App Password, not normal Gmail password.</p>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="mb-3">Send Test Email</h5>
                    <form method="POST" action="{{ route('mail-settings.test') }}">
                        @csrf
                        <label class="form-label">Test Email Address</label>
                        <input type="email" name="test_email" class="form-control mb-3" value="{{ old('test_email') }}" placeholder="student@example.com" required>
                        <button class="login-detail-btn">Send Test</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
