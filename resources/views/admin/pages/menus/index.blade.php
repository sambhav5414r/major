@extends('components.admin-layout')

@section('title', 'Menus')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--primary);">Menu Manager</h3>
        <p class="text-muted mb-0 small">Manage website navigation menus</p>
    </div>
    <a href="{{ route('admin.menus.create') }}" class="btn text-white" style="background: var(--primary);">
        <i class="fas fa-plus me-2"></i> Add Menu
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="stat-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="btn-group" role="group" aria-label="Menu view switch">
            <a href="{{ route('admin.menus.index') }}" class="btn {{ $showDeleted ? 'btn-outline-secondary' : 'btn-primary' }}">Active</a>
            <a href="{{ route('admin.menus.index', ['view' => 'deleted']) }}" class="btn {{ $showDeleted ? 'btn-primary' : 'btn-outline-secondary' }}">Deleted</a>
        </div>
    </div>
    <form method="GET" action="{{ route('admin.menus.index') }}" class="mb-3" data-live-search>
        @if($showDeleted)
            <input type="hidden" name="view" value="deleted">
        @endif
        <div class="d-flex gap-2">
            <input type="text" name="search" class="form-control" placeholder="Search..." value="{{ request('search') }}">
            <select name="status" class="form-select" style="width: 150px;">
                <option value="">All</option>
                <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Active</option>
                <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Inactive</option>
            </select>
            <button type="submit" class="btn btn-outline-primary">Search</button>
            <a href="{{ route('admin.menus.index') }}" class="btn btn-outline-secondary">Clear</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-modern mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>URL</th>
                    <th>Sort Order</th>
                    <th>Status</th>
                    <th width="150">Action</th>
                </tr>
            </thead>
            <tbody>
                @include('admin.pages.menus.partials.table', ['menus' => $menus, 'showDeleted' => $showDeleted])
            </tbody>
        </table>
    </div>
</div>
@endsection
