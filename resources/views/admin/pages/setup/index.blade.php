@extends('components.admin-layout')

@section('title', 'Quick Setup')

@section('content')
<div class="page-header">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--primary);"><i class="fas fa-rocket me-2"></i> Quick Setup Wizard</h3>
        <p class="text-muted mb-0 small">Setup notifications in 2 minutes</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="stat-card">
            <h5 class="fw-bold mb-3"><i class="fab fa-whatsapp me-2 text-success"></i> WhatsApp Setup (Free)</h5>
            <ol class="mb-3">
                <li>Open WhatsApp on your phone</li>
                <li>Add number: <strong>+34 644 66 83 87</strong></li>
                <li>Send message: <strong>APPROVE</strong></li>
                <li>Enter API key below</li>
            </ol>
            <form action="{{ route('admin.settings.update') }}" method="POST">
                @csrf
                <input type="hidden" name="whatsapp_phone" value="918200567367">
                <div class="input-group">
                    <input type="text" name="whatsapp_api_key" class="form-control" placeholder="Enter CallMeBot API Key">
                    <button type="submit" class="btn text-white" style="background: #28a745;">Save</button>
                </div>
            </form>
        </div>
    </div>
    
    <div class="col-lg-6">
        <div class="stat-card">
            <h5 class="fw-bold mb-3"><i class="fas fa-envelope me-2" style="color: var(--primary);"></i> Email Setup (Brevo - Free)</h5>
            <ol class="mb-3">
                <li>Open <a href="https://www.brevo.com" target="_blank">brevo.com</a></li>
                <li>Create free account with <strong>your email</strong></li>
                <li>Settings → SMTP → Create SMTP Key</li>
                <li>Copy key (starts with xkeysip-) and paste below</li>
            </ol>
            <form action="{{ route('admin.settings.update') }}" method="POST">
                @csrf
                <div class="input-group">
                    <input type="text" name="mail_password" class="form-control" placeholder="xkeysip-xxxxxxxxxxxxxxxx">
                    <button type="submit" class="btn text-white" style="background: var(--primary);">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
