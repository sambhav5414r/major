<x-admin-layout title="{{ isset($footer) ? 'Edit Footer' : 'Create Footer' }}">
    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">
                {{ isset($footer) ? 'Edit Footer Section' : 'Create Footer Section' }}
            </h3>
        </div>

        <div class="card-body">
            <form method="POST" action="{{ isset($footer) ? route('footers.update', $footer) : route('footers.store') }}">
                @csrf
                @isset($footer)
                    @method('PUT')
                @endisset

                {{-- Title --}}
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $footer->title ?? '') }}">
                    @error('title')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Slug --}}
                <div class="mb-3">
                    <label class="form-label">Slug</label>
                    <input type="text" name="slug" class="form-control" value="{{ old('slug', $footer->slug ?? '') }}">
                    @error('slug')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Description --}}
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="3" class="form-control">{{ old('description', $footer->description ?? '') }}</textarea>
                </div>

                {{-- LINKS --}}
                @php
                    $links = old('links', $footer->links ?? [[]]);
                @endphp

                <div id="linksWrapper">
                    @foreach ($links as $link)
                        <div class="row g-2 mb-2 link-row">
                            <div class="col-md-4">
                                <input type="text" name="link_title[]" class="form-control" placeholder="Link Title"
                                    value="{{ $link['title'] ?? '' }}">
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="link_url[]" class="form-control" placeholder="Link URL"
                                    value="{{ $link['url'] ?? '' }}">
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="link_class[]" class="form-control" placeholder="Link Class"
                                    value="{{ $link['class'] ?? '' }}">
                            </div>
                            <div class="col-md-1"></div>
                        </div>
                    @endforeach
                </div>

                {{-- Status --}}
                <div class="form-check mb-3">
                    <input type="hidden" name="status" value="0">
                    <input type="checkbox" class="form-check-input" name="status" value="1"
                        @checked(old('status', $footer->status ?? true))>
                    <label class="form-check-label">Active</label>
                </div>

                {{-- Actions --}}
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('footers.index') }}" class="btn btn-secondary">
                        Back
                    </a>
                    <button class="btn btn-primary">
                        {{ isset($footer) ? 'Update' : 'Save' }}
                    </button>
                </div>

            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            let linkIndex = {{ count($links) > 0 ? count($links) : 0 }};

            function updateLinkButtons() {
                const rows = $('#linksWrapper .link-row');

                if (rows.length === 0) {
                    $('#linksWrapper').append(`
                        <div class="row g-2 mb-2 link-row">
                            <div class="col-md-4">
                                <input type="text" name="link_title[]" class="form-control" placeholder="Link Title">
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="link_url[]" class="form-control" placeholder="Link URL">
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="link_class[]" class="form-control" placeholder="Link Class">
                            </div>
                            <div class="col-md-1">
                                <button type="button" class="btn btn-sm btn-danger remove-link">-</button>
                            </div>
                        </div>
                    `);
                    linkIndex++;
                    return;
                }

                rows.each(function(index) {
                    const btnCell = $(this).find('.col-md-1');
                    btnCell.empty();

                    if (index === 0) {
                        btnCell.append('<button type="button" class="btn btn-sm btn-primary add-link">+</button>');
                    } else {
                        btnCell.append('<button type="button" class="btn btn-sm btn-danger remove-link">-</button>');
                    }
                });
            }

            $(document).on('click', '.add-link', function() {
                let hasError = false;

                $('#linksWrapper .link-row').each(function() {

                    const titleInput = $(this).find('input[name="link_title[]"]');
                    const urlInput = $(this).find('input[name="link_url[]"]');

                    titleInput.removeClass('is-invalid');
                    urlInput.removeClass('is-invalid');
                    $(this).find('.invalid-feedback').remove();

                    if (titleInput.val().trim() === '') {
                        titleInput.addClass('is-invalid');
                        titleInput.after('<div class="invalid-feedback">Link title is required</div>');
                        hasError = true;
                    }

                    if (urlInput.val().trim() === '') {
                        urlInput.addClass('is-invalid');
                        urlInput.after('<div class="invalid-feedback">Link URL is required</div>');
                        hasError = true;
                    }
                });

                if (hasError) return;

                $('#linksWrapper').append(`
                    <div class="row g-2 mb-2 link-row">
                        <div class="col-md-4">
                            <input type="text" name="link_title[]" class="form-control" placeholder="Link Title">
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="link_url[]" class="form-control" placeholder="Link URL">
                        </div>
                        <div class="col-md-3">
                            <input type="text" name="link_class[]" class="form-control" placeholder="Link Class">
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-sm btn-danger remove-link">-</button>
                        </div>
                    </div>
                `);

                linkIndex++;
                updateLinkButtons();
            });

            $(document).on('click', '.remove-link', function() {
                $(this).closest('.link-row').remove();
                updateLinkButtons();
            });

            updateLinkButtons();
        </script>
    @endpush

</x-admin-layout>
