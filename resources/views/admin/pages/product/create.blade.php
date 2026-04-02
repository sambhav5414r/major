@extends('components.admin-layout')

@section('title', isset($product) ? 'Edit Product' : 'Add Product')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--primary);">
            <i class="fas fa-box me-2"></i>{{ isset($product) ? 'Edit Product' : 'Add Product' }}
        </h3>
        <p class="text-muted mb-0 small">Fill in the product details</p>
    </div>
</div>

<div class="stat-card">
    <form method="POST" action="{{ isset($product) ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data">
        @csrf
        @isset($product) @method('PUT') @endisset

        <div class="row">
            <div class="col-md-8">
                <div class="mb-3">
                    <label class="form-label fw-medium">Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', isset($product) ? $product->title : '') }}">
                    @error('title') <p class="text-danger small">{{ $message }}</p> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-medium">Description</label>
                    <textarea name="description" rows="3" class="form-control">{{ old('description', isset($product) ? $product->description : '') }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-medium">Price (₹)</label>
                        <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price', isset($product) ? $product->price : '') }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-medium">Model Number</label>
                        <input type="text" name="model_no" class="form-control" value="{{ old('model_no', isset($product) ? $product->model_no : '') }}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-medium">Warranty (Months)</label>
                        <input type="number" name="warranty_months" class="form-control" value="{{ old('warranty_months', isset($product) ? $product->warranty_months : 12) }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-medium">Position</label>
                        <input type="number" name="position" class="form-control" value="{{ old('position', isset($product) ? $product->position : 0) }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-medium">Features (one per line)</label>
                    <textarea name="features" rows="3" class="form-control" placeholder="Feature 1">{{ old('features', isset($product->features) ? implode("\n", $product->features) : '') }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-medium">Specifications (key:value per line)</label>
                    <textarea name="specs" rows="4" class="form-control" placeholder="model:SP-01">{{ old('specs', isset($product->specs) ? collect($product->specs)->map(fn($v,$k)=>$k.':'.$v)->implode("\n") : '') }}</textarea>
                </div>
            </div>

            <div class="col-md-4">
                <div class="mb-3">
                    <label class="form-label fw-medium">Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(event)">
                    @php
                        $productImage = null;

                        if (!empty($product->image ?? null)) {
                            $productImage = str_starts_with($product->image, 'products/') && Storage::disk('public')->exists($product->image)
                                ? Storage::url($product->image)
                                : asset('assets/images/' . basename($product->image));
                        }
                    @endphp
                    <img id="imagePreview" src="{{ $productImage }}" class="mt-2 rounded" width="100%" style="{{ $productImage ? '' : 'display: none;' }}">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-medium">Status</label>
                    <select name="status" class="form-select">
                        <option value="active" {{ (old('status', isset($product) ? $product->status : 'active') == 'active') ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ (old('status', isset($product) ? $product->status : '') == 'inactive') ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Cancel</a>
            <button type="submit" class="btn text-white" style="background: var(--primary);">
                <i class="fas fa-save me-2"></i>{{ isset($product) ? 'Update' : 'Create' }}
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
