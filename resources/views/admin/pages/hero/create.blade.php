@extends('components.admin-layout')

@section('title', isset($hero) ? 'Edit Hero' : 'Add Hero')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--primary);">
            <i class="fas fa-image me-2"></i>{{ isset($hero) ? 'Edit Hero' : 'Add Hero' }}
        </h3>
    </div>
</div>

<div class="stat-card">
    <form method="POST" action="{{ isset($hero) ? route('admin.hero.update', $hero) : route('admin.hero.store') }}" enctype="multipart/form-data">
        @csrf
        @isset($hero) @method('PUT') @endisset
        <input type="hidden" name="selected_carousel" id="selectedCarousel" value="">
        @php
            $heroLinks = old('link_url')
                ? collect(old('link_url'))->map(function ($url, $index) {
                    return [
                        'url' => $url,
                        'title' => old('link_title.' . $index),
                        'class' => old('link_class.' . $index),
                    ];
                })->values()->all()
                : ($hero->links ?? []);

            if (empty($heroLinks)) {
                $heroLinks = [
                    ['title' => '', 'url' => '', 'class' => 'primary'],
                    ['title' => '', 'url' => '', 'class' => 'secondary'],
                ];
            }
        @endphp

        <div class="row">
            <div class="col-md-8">
                <div class="mb-3">
                    <label class="form-label fw-medium">Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $hero->title ?? '') }}">
                    @error('title') <p class="text-danger small">{{ $message }}</p> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-medium">Subtitle</label>
                    <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle', $hero->subtitle ?? '') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-medium">Description</label>
                    <textarea name="description" rows="3" class="form-control">{{ old('description', $hero->description ?? '') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-medium">Gradient Class</label>
                    <input type="text" name="gradient_class" class="form-control" placeholder="bg-gradient-to-r from-primary to-secondary" value="{{ old('gradient_class', $hero->gradient_class ?? '') }}">
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label fw-medium mb-0">Hero Buttons</label>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="addHeroButtonRow">
                            <i class="fas fa-plus me-1"></i>Add Button
                        </button>
                    </div>
                    <div id="heroButtonRows" class="d-flex flex-column gap-3">
                        @foreach ($heroLinks as $index => $link)
                            <div class="border rounded p-3 hero-button-row">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label small fw-medium">Button Title</label>
                                        <input type="text" name="link_title[]" class="form-control" placeholder="Watch Video" value="{{ $link['title'] ?? '' }}">
                                    </div>
                                    <div class="col-md-5">
                                        <label class="form-label small fw-medium">Button URL</label>
                                        <input type="text" name="link_url[]" class="form-control" placeholder="/video or https://example.com" value="{{ $link['url'] ?? '' }}">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label small fw-medium">Button Style</label>
                                        <select name="link_class[]" class="form-select">
                                            <option value="primary" @selected(($link['class'] ?? 'primary') === 'primary')>Primary</option>
                                            <option value="secondary" @selected(($link['class'] ?? '') === 'secondary')>Secondary</option>
                                        </select>
                                    </div>
                                    <div class="col-md-1 d-flex align-items-end">
                                        <button type="button" class="btn btn-outline-danger w-100 remove-hero-button-row" title="Remove button">
                                            <i class="fas fa-trash me-1"></i>Delete
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <small class="text-muted d-block mt-2">Add hero action buttons like Watch Video, Gallery, Contact, or Products.</small>
                </div>
            </div>

            <div class="col-md-4">
                <div class="mb-3">
                    <label class="form-label fw-medium">Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(event)">
                    @isset($hero->image)
                        <img id="imagePreview" src="{{ Storage::url($hero->image) }}" class="mt-2 rounded" width="100%">
                    @else
                        <img id="imagePreview" class="mt-2 rounded" width="100%" style="display: none;">
                    @endisset
                </div>

                <div class="mb-3">
                    <label class="form-label fw-medium">Quick Select Carousel Image</label>
                    <input type="hidden" id="carouselBasePath" value="{{ asset('assets/images/images/') }}">
                    <div class="row g-2">
                        <div class="col-4">
                            <img src="{{ asset('assets/images/images/carosel1.png') }}" class="img-thumbnail carousel-select-thumb" style="cursor:pointer;" onclick="selectCarousel('carosel1.png')">
                        </div>
                        <div class="col-4">
                            <img src="{{ asset('assets/images/images/carosel2.png') }}" class="img-thumbnail carousel-select-thumb" style="cursor:pointer;" onclick="selectCarousel('carosel2.png')">
                        </div>
                        <div class="col-4">
                            <img src="{{ asset('assets/images/images/carosel3.png') }}" class="img-thumbnail carousel-select-thumb" style="cursor:pointer;" onclick="selectCarousel('carosel3.png')">
                        </div>
                        <div class="col-4">
                            <img src="{{ asset('assets/images/images/carosel4.png') }}" class="img-thumbnail carousel-select-thumb" style="cursor:pointer;" onclick="selectCarousel('carosel4.png')">
                        </div>
                    </div>
                    <small class="text-muted">Click to select a carousel image</small>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-medium">Position</label>
                    <input type="number" name="position" class="form-control" value="{{ old('position', $hero->position ?? 0) }}">
                </div>

                <div class="mb-3">
                    <div class="form-check">
                        <input type="hidden" name="status" value="0">
                        <input type="checkbox" name="status" value="1" class="form-check-input" @checked(old('status', $hero->status ?? true))>
                        <label class="form-check-label">Active</label>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.hero.index') }}" class="btn btn-outline-secondary">Cancel</a>
            <button type="submit" class="btn text-white" style="background: var(--primary);">
                <i class="fas fa-save me-2"></i>{{ isset($hero) ? 'Update' : 'Save' }}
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

function selectCarousel(imageName){
    const img = document.getElementById('imagePreview');
    img.src = document.getElementById('carouselBasePath').value + imageName;
    img.style.display = 'block';
    document.querySelectorAll('.carousel-select-thumb').forEach(function(thumb){
        thumb.classList.remove('border-primary','border-3');
    });
    event.target.classList.add('border-primary','border-3');
}

document.addEventListener('DOMContentLoaded', function () {
    const rowsContainer = document.getElementById('heroButtonRows');
    const addButton = document.getElementById('addHeroButtonRow');

    if (!rowsContainer || !addButton) {
        return;
    }

    function buildButtonRow() {
        const wrapper = document.createElement('div');
        wrapper.className = 'border rounded p-3 hero-button-row';
        wrapper.innerHTML = `
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-medium">Button Title</label>
                    <input type="text" name="link_title[]" class="form-control" placeholder="Button Title">
                </div>
                <div class="col-md-5">
                    <label class="form-label small fw-medium">Button URL</label>
                    <input type="text" name="link_url[]" class="form-control" placeholder="/products or https://example.com">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-medium">Button Style</label>
                    <select name="link_class[]" class="form-select">
                        <option value="primary">Primary</option>
                        <option value="secondary">Secondary</option>
                    </select>
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="button" class="btn btn-outline-danger w-100 remove-hero-button-row" title="Remove button">
                        <i class="fas fa-trash me-1"></i>Delete
                    </button>
                </div>
            </div>
        `;

        return wrapper;
    }

    addButton.addEventListener('click', function () {
        rowsContainer.appendChild(buildButtonRow());
    });

    rowsContainer.addEventListener('click', function (event) {
        const removeButton = event.target.closest('.remove-hero-button-row');

        if (!removeButton) {
            return;
        }

        const rows = rowsContainer.querySelectorAll('.hero-button-row');
        if (rows.length === 1) {
            rows[0].querySelectorAll('input').forEach(function (input) {
                input.value = '';
            });
            const select = rows[0].querySelector('select');
            if (select) {
                select.value = 'primary';
            }
            return;
        }

        removeButton.closest('.hero-button-row')?.remove();
    });
});
</script>
@endpush
@endsection
