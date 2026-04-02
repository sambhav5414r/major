@extends('components.admin-layout')

@section('title', 'Categories')

@section('content')
<!-- Page Header -->
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--primary);">Categories</h3>
        <p class="text-muted mb-0 small">Manage your product categories</p>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="btn text-white" style="background: var(--primary);">
        <i class="fas fa-plus me-2"></i> Add Category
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
        <div class="btn-group" role="group" aria-label="Category view switch">
            <a href="{{ route('admin.categories.index') }}" class="btn {{ $showDeleted ? 'btn-outline-secondary' : 'btn-primary' }}">Active</a>
            <a href="{{ route('admin.categories.index', ['view' => 'deleted']) }}" class="btn {{ $showDeleted ? 'btn-primary' : 'btn-outline-secondary' }}">Deleted</a>
        </div>
    </div>
    @if($categories->count())
        <div class="table-responsive">
            <table class="table table-modern mb-0">
                <thead>
                    <tr>
                        <th width="50">#</th>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Status</th>
                        <th width="150">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                    <tr>
                        <td class="fw-medium">{{ $loop->iteration }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background: rgba(23, 49, 82, 0.1);">
                                    <i class="fas fa-folder text-muted"></i>
                                </div>
                                {{ $category->name }}
                            </div>
                        </td>
                        <td><code class="small">{{ $category->slug }}</code></td>
                        <td>
                            @if($category->status === 'active')
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu">
                                    @if($showDeleted)
                                        <li>
                                            <form action="{{ route('admin.categories.restore', $category->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="dropdown-item text-success">
                                                    <i class="fas fa-rotate-left me-2"></i>Recover
                                                </button>
                                            </form>
                                        </li>
                                        <li>
                                            <form action="{{ route('admin.categories.force-delete', $category->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger delete-btn" data-title="Permanent Delete?" data-text="This action cannot be undone. The category will be permanently deleted.">
                                                    <i class="fas fa-trash me-2"></i>Delete Permanently
                                                </button>
                                            </form>
                                        </li>
                                    @else
                                        <li><a class="dropdown-item" href="{{ route('admin.categories.edit', $category) }}"><i class="fas fa-edit me-2"></i>Edit</a></li>
                                        <li>
                                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger delete-btn" data-title="Delete Category?" data-text="Are you sure you want to delete this category?">
                                                    <i class="fas fa-trash me-2"></i>Delete
                                                </button>
                                            </form>
                                        </li>
                                    @endif
                                </ul>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-folder text-muted" style="font-size: 4rem;"></i>
            <h5 class="text-muted mt-3">{{ $showDeleted ? 'No deleted categories found' : 'No categories found' }}</h5>
            <p class="text-muted">{{ $showDeleted ? 'Deleted categories will appear here and can be recovered.' : 'Create your first category to get started' }}</p>
            @unless($showDeleted)
                <a href="{{ route('admin.categories.create') }}" class="btn text-white" style="background: var(--primary);">
                    <i class="fas fa-plus me-2"></i> Add Category
                </a>
            @endunless
        </div>
    @endif
</div>
@endsection
