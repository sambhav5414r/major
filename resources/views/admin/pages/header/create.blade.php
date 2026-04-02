@extends('components.admin-layout')

@section('title', isset($header) ? 'Edit Header' : 'Add Header')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--primary);">
            <i class="fas fa-heading me-2"></i>{{ isset($header) ? 'Edit Header' : 'Add Header' }}
        </h3>
    </div>
</div>

<div class="stat-card">
    <form method="POST" action="{{ isset($header) ? route('admin.headers.update', $header) : route('admin.headers.store') }}" enctype="multipart/form-data">
        @csrf
        @isset($header) @method('PUT') @endisset

        <div class="row">
            <div class="col-md-8">
                <div class="mb-3">
                    <label class="form-label fw-medium">Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $header->title ?? '') }}">
                    @error('title') <p class="text-danger small">{{ $message }}</p> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-medium">Sub Title</label>
                    <input type="text" name="sub_title" class="form-control" value="{{ old('sub_title', $header->sub_title ?? '') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-medium">Slug</label>
                    <input type="text" name="slug" class="form-control" placeholder="about-us" value="{{ old('slug', $header->slug ?? '') }}">
                    @error('slug') <p class="text-danger small">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-medium">Description</label>
                    <textarea name="description" rows="4" class="form-control">{{ old('description', $header->description ?? '') }}</textarea>
                </div>
            </div>

            <div class="col-md-4">
                <div class="mb-3">
                    <label class="form-label fw-medium">Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(event)">
                    @isset($header->image)
                        <img id="imagePreview" src="{{ Storage::url($header->image) }}" class="mt-2 rounded" width="100%">
                    @else
                        <img id="imagePreview" class="mt-2 rounded" width="100%" style="display: none;">
                    @endisset
                </div>

                <div class="mb-3">
                    <div class="form-check">
                        <input type="hidden" name="status" value="0">
                        <input type="checkbox" name="status" value="1" class="form-check-input" @checked(old('status', $header->status ?? true))>
                        <label class="form-check-label">Active</label>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.headers.index') }}" class="btn btn-outline-secondary">Cancel</a>
            <button type="submit" class="btn text-white" style="background: var(--primary);">
                <i class="fas fa-save me-2"></i>{{ isset($header) ? 'Update' : 'Save' }}
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
function previewImage(event){
    const img = document.getElementById('imagePreview');
    img.src = URL.createObjectURL(event.target.files[0]);
    img.style.display = 'block';
}
</script>
@endpush
@endsection
