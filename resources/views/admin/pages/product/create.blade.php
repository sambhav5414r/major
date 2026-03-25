<x-admin-layout title="{{ isset($product) ? 'Edit Product' : 'Create Product' }}">

    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">
                {{ isset($product) ? 'Edit Product' : 'Create Product' }}
            </h3>
        </div>

        <div class="card-body">
            <form method="POST"
                action="{{ isset($product) ? route('products.update', $product) : route('products.store') }}"
                  enctype="multipart/form-data">
                @csrf
                @isset($product) @method('PUT') @endisset

                {{-- Position --}}
                <div class="mb-3">
                    <label class="form-label">Position</label>
                    <input type="number" name="position" class="form-control" value="{{ old('position', isset($product) ? $product->position : 0) }}" min="0">
                    @error('position') <p class="text-danger">{{ $message }}</p> @enderror
                </div>

                {{-- Title --}}
                <div class="mb-3">
                    <label class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', isset($product) ? $product->title : '') }}">
                    @error('title') <p class="text-danger">{{ $message }}</p> @enderror
                </div>

                {{-- Description --}}
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="3" class="form-control">{{ old('description', isset($product) ? $product->description : '') }}</textarea>
                    @error('description') <p class="text-danger">{{ $message }}</p> @enderror
                </div>

                {{-- Price --}}
                <div class="mb-3">
                    <label class="form-label">Price (₹)</label>
                    <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price', isset($product) ? $product->price : '') }}" min="0">
                    @error('price') <p class="text-danger">{{ $message }}</p> @enderror
                </div>

                {{-- Image --}}
                <div class="mb-3">
                    <label class="form-label">Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(event)">
                    @error('image') <p class="text-danger">{{ $message }}</p> @enderror

                    {{-- Existing image / Preview --}}
                    <div class="mt-2">
                        @isset($product->image)
                            <img id="imagePreview" src="{{ Storage::url($product->image) }}"
                                 width="200" class="rounded shadow">
                        @else
                            <img id="imagePreview" style="display:none;" width="200" class="rounded shadow">
                        @endisset
                    </div>
                </div>

                {{-- Content (JSON array) --}}
                <div class="mb-3">
                    <label class="form-label">Content (one per line)</label>
                    <textarea name="content" rows="4" class="form-control" placeholder="Enter content paragraphs, one per line">{{ old('content', isset($product->content) ? implode("\n", $product->content) : '') }}</textarea>
                </div>

                {{-- Features --}}
                <div class="mb-3">
                    <label class="form-label">Features (one per line)</label>
                    <textarea name="features" rows="3" class="form-control" placeholder="Enter features, one per line">{{ old('features', isset($product->features) ? implode("\n", $product->features) : '') }}</textarea>
                </div>

                {{-- Specs --}}
                <div class="mb-3">
                    <label class="form-label">Specifications (key:value per line)</label>
                    <textarea name="specs" rows="4" class="form-control" placeholder="model:SP-01\ncapacity:900 Roti/Hr">{{ old('specs', isset($product->specs) ? collect($product->specs)->map(fn($value, $key) => $key.':'.$value)->implode("\n") : '') }}</textarea>
                </div>

                {{-- Status --}}
                <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="status" id="status_active" value="active" {{ (old('status', isset($product) ? $product->status : 'active') == 'active') ? 'checked' : '' }}>
                        <label class="form-check-label" for="status_active">Active</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="status" id="status_inactive" value="inactive" {{ (old('status', isset($product) ? $product->status : 'active') == 'inactive') ? 'checked' : '' }}>
                        <label class="form-check-label" for="status_inactive">Inactive</label>
                    </div>
                    @error('status') <p class="text-danger">{{ $message }}</p> @enderror
                </div>

                {{-- Submit --}}
                <div class="d-flex gap-2">
                <a href="{{ route('products.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Back
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>
                        {{ isset($product) ? 'Update Product' : 'Create Product' }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        function previewImage(event){
            const img = document.getElementById('imagePreview');
            img.src = URL.createObjectURL(event.target.files[0]);
            img.style.display = 'block';
        }

        $(document).ready(function() {
            $('form').on('submit', function() {
                // Content
                let contentStr = $('textarea[name="content"]').val().trim();
                if (contentStr) {
                    let contentArray = contentStr.split('\n').map(s => s.trim()).filter(s => s);
                    $('form').append(`<input type="hidden" name="content" value='${JSON.stringify(contentArray)}'>`);
                    $('textarea[name="content"]').prop('disabled', true);
                }

                // Features
                let featuresStr = $('textarea[name="features"]').val().trim();
                if (featuresStr) {
                    let featuresArray = featuresStr.split('\n').map(s => s.trim()).filter(s => s);
                    $('form').append(`<input type="hidden" name="features" value='${JSON.stringify(featuresArray)}'>`);
                    $('textarea[name="features"]').prop('disabled', true);
                }

                // Specs
                let specsStr = $('textarea[name="specs"]').val().trim();
                if (specsStr) {
                    let specsObj = {};
                    specsStr.split('\n').forEach(line => {
                        let parts = line.split(':');
                        if (parts.length === 2) {
                            specsObj[parts[0].trim()] = parts[1].trim();
                        }
                    });
                    $('form').append(`<input type="hidden" name="specs" value='${JSON.stringify(specsObj)}'>`);
                    $('textarea[name="specs"]').prop('disabled', true);
                }
            });
        });
    </script>
    @endpush

</x-admin-layout>

