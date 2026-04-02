@extends('components.admin-layout')

@section('title', 'Products')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--primary);">Products</h3>
        <p class="text-muted mb-0 small">Manage your product catalog</p>
    </div>
    <a href="{{ route('admin.products.create') }}" class="btn text-white" style="background: var(--primary);">
        <i class="fas fa-plus me-2"></i> Add Product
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
        <div class="btn-group" role="group" aria-label="Product view switch">
            <a href="{{ route('admin.products.index') }}" class="btn {{ $showDeleted ? 'btn-outline-secondary' : 'btn-primary' }}">Active</a>
            <a href="{{ route('admin.products.index', ['view' => 'deleted']) }}" class="btn {{ $showDeleted ? 'btn-primary' : 'btn-outline-secondary' }}">Deleted</a>
        </div>
    </div>
    <form method="GET" action="{{ route('admin.products.index') }}" class="mb-3" data-live-search>
        @if($showDeleted)
            <input type="hidden" name="view" value="deleted">
        @endif
        <div class="d-flex gap-2">
            <input type="text" name="search" class="form-control" placeholder="Search products..." value="{{ request('search') }}">
            <select name="status" class="form-select" style="width: 150px;">
                <option value="">All Status</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
            <button type="submit" class="btn btn-outline-primary">Search</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Clear</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-modern mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th width="150">Action</th>
                </tr>
            </thead>
            <tbody>
                @include('admin.pages.product.list', ['products' => $products, 'showDeleted' => $showDeleted])
            </tbody>
        </table>
    </div>
</div>
@endsection
