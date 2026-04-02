@extends('components.admin-layout')

@section('title', 'Payments')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--primary);">Payments</h3>
        <p class="text-muted mb-0 small">Manage all transactions</p>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Stats -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="stat-icon me-3" style="background: rgba(23, 49, 82, 0.1); color: var(--primary);">
                    <i class="bi bi-receipt"></i>
                </div>
                <div>
                    <h6 class="text-muted small mb-1">Total</h6>
                    <h3 class="fw-bold mb-0">{{ $stats['total'] }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="stat-icon me-3" style="background: rgba(40, 167, 69, 0.1); color: #28a745;">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div>
                    <h6 class="text-muted small mb-1">Completed</h6>
                    <h3 class="fw-bold mb-0">{{ $stats['completed'] }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="stat-icon me-3" style="background: rgba(255, 193, 7, 0.1); color: #ffc107;">
                    <i class="bi bi-clock"></i>
                </div>
                <div>
                    <h6 class="text-muted small mb-1">Pending</h6>
                    <h3 class="fw-bold mb-0">{{ $stats['pending'] }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="stat-icon me-3" style="background: rgba(220, 53, 69, 0.1); color: #dc3545;">
                    <i class="bi bi-x-circle"></i>
                </div>
                <div>
                    <h6 class="text-muted small mb-1">Failed</h6>
                    <h3 class="fw-bold mb-0">{{ $stats['failed'] }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="stat-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="btn-group" role="group" aria-label="Payment view switch">
            <a href="{{ route('admin.payments.index') }}" class="btn {{ $showDeleted ? 'btn-outline-secondary' : 'btn-primary' }}">Active</a>
            <a href="{{ route('admin.payments.index', ['view' => 'deleted']) }}" class="btn {{ $showDeleted ? 'btn-primary' : 'btn-outline-secondary' }}">Deleted</a>
        </div>
        <span class="badge bg-secondary">Deleted: {{ $stats['deleted'] }}</span>
    </div>
    <form method="GET" action="{{ route('admin.payments.index') }}" class="mb-3" data-live-search>
        @if($showDeleted)
            <input type="hidden" name="view" value="deleted">
        @endif
        <div class="d-flex gap-2">
            <input type="text" name="search" class="form-control" placeholder="Search..." value="{{ request('search') }}">
            <select name="status" class="form-select" style="width: 150px;">
                <option value="">All Status</option>
                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
            </select>
            <button type="submit" class="btn btn-outline-primary">Search</button>
            <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary">Clear</a>
        </div>
    </form>

    <div class="table-responsive admin-table-scroll">
        <table class="table table-modern mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th width="120">Action</th>
                </tr>
            </thead>
            <tbody>
                @include('admin.pages.payment.list', ['payments' => $payments, 'showDeleted' => $showDeleted])
            </tbody>
        </table>
    </div>
</div>
@endsection
