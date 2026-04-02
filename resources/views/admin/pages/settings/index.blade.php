@extends('components.admin-layout')

@section('title', 'Settings')

@section('content')
<div class="page-header">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--primary);">Notification Settings</h3>
        <p class="text-muted mb-0 small">Configure email and WhatsApp notifications</p>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    <div class="col-lg-6">
        <div class="stat-card">
            <h5 class="fw-bold mb-3"><i class="fab fa-whatsapp me-2 text-success"></i> WhatsApp Setup</h5>
            <form action="{{ route('admin.settings.update') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-medium">WhatsApp Phone</label>
                    <input type="text" name="whatsapp_phone" value="{{ $settings['whatsapp_phone'] ?? '918200567367' }}" class="form-control" placeholder="919876543210">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-medium">WhatsApp API Key</label>
                    <input type="text" name="whatsapp_api_key" value="{{ $settings['whatsapp_api_key'] ?? '' }}" class="form-control" placeholder="CallMeBot API Key">
                </div>
                <button type="submit" class="btn text-white" style="background: #28a745;">
                    <i class="fas fa-save me-2"></i> Save WhatsApp
                </button>
            </form>
        </div>
    </div>
    
    <div class="col-lg-6">
        <div class="stat-card">
            <h5 class="fw-bold mb-3"><i class="fas fa-envelope me-2" style="color: var(--primary);"></i> Email Setup (Brevo)</h5>
            <form action="{{ route('admin.settings.update') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-medium">SMTP Host</label>
                        <input type="text" name="mail_host" value="{{ $settings['mail_host'] ?? 'smtp-relay.brevo.com' }}" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-medium">SMTP Port</label>
                        <input type="text" name="mail_port" value="{{ $settings['mail_port'] ?? '587' }}" class="form-control">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-medium">Username (Email)</label>
                    <input type="email" name="mail_username" value="{{ $settings['mail_username'] ?? '' }}" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-medium">Brevo API Key</label>
                    <input type="password" name="mail_password" value="{{ $settings['mail_password'] ?? '' }}" class="form-control" placeholder="xkeysip-...">
                </div>
                <button type="submit" class="btn text-white" style="background: var(--primary);">
                    <i class="fas fa-save me-2"></i> Save Email
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
