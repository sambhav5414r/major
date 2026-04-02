@extends('components.admin-layout')

@section('title', isset($footer) ? 'Edit Footer' : 'Add Footer')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--primary);">
            <i class="fas fa-shoe-prints me-2"></i>{{ isset($footer) ? 'Edit Footer' : 'Add Footer' }}
        </h3>
    </div>
</div>

<div class="stat-card">
    <form method="POST" action="{{ isset($footer) ? route('admin.footers.update', $footer) : route('admin.footers.store') }}">
        @csrf
        @isset($footer) @method('PUT') @endisset

        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label fw-medium">Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $footer->title ?? '') }}">
                    @error('title') <p class="text-danger small">{{ $message }}</p> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-medium">Slug</label>
                    <input type="text" name="slug" class="form-control" placeholder="contact-us" value="{{ old('slug', $footer->slug ?? '') }}">
                    @error('slug') <p class="text-danger small">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-medium">Description</label>
                    <textarea name="description" rows="4" class="form-control">{{ old('description', $footer->description ?? '') }}</textarea>
                </div>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-medium">Quick Links</label>
                @php $links = old('links', $footer->links ?? [[]]); @endphp
                <div id="linksWrapper">
                    @foreach($links as $link)
                        <div class="row g-2 mb-2 link-row">
                            <div class="col-4">
                                <input type="text" name="link_title[]" class="form-control" placeholder="Title" value="{{ $link['title'] ?? '' }}">
                            </div>
                            <div class="col-4">
                                <input type="text" name="link_url[]" class="form-control" placeholder="URL" value="{{ $link['url'] ?? '' }}">
                            </div>
                            <div class="col-3">
                                <input type="text" name="link_class[]" class="form-control" placeholder="Class" value="{{ $link['class'] ?? '' }}">
                            </div>
                            <div class="col-1"></div>
                        </div>
                    @endforeach
                </div>

                <div class="mb-4">
                    <div class="form-check">
                        <input type="hidden" name="status" value="0">
                        <input type="checkbox" name="status" value="1" class="form-check-input" @checked(old('status', $footer->status ?? true))>
                        <label class="form-check-label">Active</label>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.footers.index') }}" class="btn btn-outline-secondary">Cancel</a>
            <button type="submit" class="btn text-white" style="background: var(--primary);">
                <i class="fas fa-save me-2"></i>{{ isset($footer) ? 'Update' : 'Save' }}
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
let linkIndex = {{ count($links) > 0 ? count($links) : 0 }};

function updateLinkButtons() {
    const rows = $('#linksWrapper .link-row');
    rows.each(function(index){
        const btnCell = $(this).find('.col-1');
        btnCell.empty();
        if(index === 0){
            btnCell.html('<button type="button" class="btn btn-sm btn-primary add-link"><i class="fas fa-plus"></i></button>');
        } else {
            btnCell.html('<button type="button" class="btn btn-sm btn-danger remove-link"><i class="fas fa-minus"></i></button>');
        }
    });
}

$(document).on('click', '.add-link', function(){
    $('#linksWrapper').append(`
        <div class="row g-2 mb-2 link-row">
            <div class="col-4"><input type="text" name="link_title[]" class="form-control" placeholder="Title"></div>
            <div class="col-4"><input type="text" name="link_url[]" class="form-control" placeholder="URL"></div>
            <div class="col-3"><input type="text" name="link_class[]" class="form-control" placeholder="Class"></div>
            <div class="col-1"><button type="button" class="btn btn-sm btn-danger remove-link"><i class="fas fa-minus"></i></button></div>
        </div>
    `);
    updateLinkButtons();
});

$(document).on('click', '.remove-link', function(){
    $(this).closest('.link-row').remove();
    updateLinkButtons();
});

updateLinkButtons();
</script>
@endpush
@endsection
