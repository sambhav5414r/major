@extends('components.admin-layout')

@section('title', 'Add Category')

@section('content')
<div class="page-header">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--primary);"><i class="fas fa-plus-circle me-2"></i>Add Category</h3>
        <p class="text-muted mb-0 small">Create a new product category</p>
    </div>
</div>

<div class="stat-card">
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-medium">Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" required placeholder="Enter category name">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-medium">Slug <span class="text-danger">*</span></label>
                <input type="text" name="slug" class="form-control" required placeholder="category-slug">
                <small class="text-muted">URL-friendly version</small>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label fw-medium">Description</label>
            <textarea name="description" rows="3" class="form-control" placeholder="Optional description"></textarea>
        </div>
        <div class="col-md-4 mb-4">
            <label class="form-label fw-medium">Status</label>
            <select name="status" class="form-select">
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn text-white" style="background: var(--primary);">
                <i class="fas fa-check me-2"></i> Save
            </button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
