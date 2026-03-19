<x-admin-layout title="{{ isset($hero) ? 'Edit Hero' : 'Create Hero' }}">

    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">
                {{ isset($hero) ? 'Edit Hero Section' : 'Create Hero Section' }}
            </h3>
        </div>

        <div class="card-body">
            <form method="POST"
                  action="{{ isset($hero) ? route('hero.update',$hero) : route('hero.store') }}"
                  enctype="multipart/form-data">
                @csrf
                @isset($hero) @method('PUT') @endisset

                {{-- Position --}}
                <div class="mb-3">
                    <label class="form-label">Position</label>
                    <input type="number" name="position" class="form-control"
                        value="{{ old('position', $hero->position ?? 0) }}" min="0">
                </div>

                {{-- Title --}}
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control"
                           value="{{ old('title',$hero->title ?? '') }}">
                    @error('title')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Subtitle --}}
                <div class="mb-3">
                    <label class="form-label">Subtitle</label>
                    <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle',$hero->subtitle ?? '') }}">
                    @error('subtitle')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Description --}}
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="3" class="form-control">{{ old('description',$hero->description ?? '') }}</textarea>
                    @error('description')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Gradient --}}
                <div class="mb-3">
                    <label class="form-label">Gradient Class</label>
                    <input type="text" name="gradient_class" class="form-control"
                           placeholder="bg-gradient-to-br from-primary via-secondary to-primary"
                           value="{{ old('gradient_class',$hero->gradient_class ?? '') }}">
                </div>

                {{-- Image --}}
                <div class="mb-3">
                    <label class="form-label">Image</label>
                    <input type="file" name="image" class="form-control" onchange="previewImage(event)">
                    @error('image')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror

                    {{-- Existing image / preview --}}
                    <div class="mt-2">
                        @isset($hero->image)
                            <img id="imagePreview" src="{{ Storage::url($hero->image) }}"
                                 width="200" class="rounded shadow">
                        @else
                            <img id="imagePreview" style="display:none;" width="200" class="rounded shadow">
                        @endisset
                    </div>
                </div>

                {{-- LINKS (Dynamic Buttons) --}}
                @php
                    $links = old('links', $hero->links ?? [[]]);
                @endphp

                <div id="linksWrapper">
                    @foreach($links as $index => $link)
                        <div class="row g-2 mb-2 link-row">
                            <div class="col-md-4">
                                <input type="text" name="link_title[]" class="form-control" placeholder="Button Title" value="{{ $link['title'] ?? '' }}">
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="link_url[]" class="form-control" placeholder="Button URL" value="{{ $link['url'] ?? '' }}">
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="link_class[]" class="form-control" placeholder="Button Class" value="{{ $link['class'] ?? '' }}">
                            </div>
                            <div class="col-md-1"></div>
                        </div>
                    @endforeach
                </div>

                {{-- Status --}}
                <div class="form-check mb-3">
                    <input type="hidden" name="status" value="0">
                    <input type="checkbox"
                           class="form-check-input"
                           name="status"
                           value="1"
                           @checked(old('status',$hero->status ?? true))>
                    <label class="form-check-label">Active</label>
                </div>

                {{-- Actions --}}
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('hero.index') }}" class="btn btn-secondary">
                        Back
                    </a>
                    <button class="btn btn-primary">
                        {{ isset($hero) ? 'Update' : 'Save' }}
                    </button>
                </div>
                @php
                    $links = old('links', $hero->links ?? [[]]);
                @endphp

            </form>
        </div>
    </div>

    {{-- JS --}}
    @push('scripts')
        <script>
            function previewImage(event){
                const img = document.getElementById('imagePreview');
                img.src = URL.createObjectURL(event.target.files[0]);
                img.style.display = 'block';
            }

            let linkIndex = {{ count($links) > 0 ? count($links) : 0 }};

            function updateLinkButtons() {
                const rows = $('#linksWrapper .link-row');

                if(rows.length === 0){
                    $('#linksWrapper').append(`
                        <div class="row g-2 mb-2 link-row">
                            <div class="col-md-4"><input type="text" name="link_title[]" class="form-control" placeholder="Button Title"></div>
                            <div class="col-md-4"><input type="text" name="link_url[]" class="form-control" placeholder="Button URL"></div>
                            <div class="col-md-3"><input type="text" name="link_class[]" class="form-control" placeholder="Button Class"></div>
                            <div class="col-md-1"><button type="button" class="btn btn-sm btn-danger remove-link">-</button></div>
                        </div>
                    `);
                    linkIndex++;
                    return;
                }

                rows.each(function(index){
                    const btnCell = $(this).find('.col-md-1');
                    btnCell.empty();

                    if(index === 0){
                        btnCell.append('<button type="button" class="btn btn-sm btn-primary add-link">+</button>');
                    } else {
                        btnCell.append('<button type="button" class="btn btn-sm btn-danger remove-link">-</button>');
                    }
                });
            }

            $(document).on('click', '.add-link', function(){
                 let hasError = false;

                $('#linksWrapper .link-row').each(function(){

                    const titleInput = $(this).find('input[name="link_title[]"]');
                    const urlInput   = $(this).find('input[name="link_url[]"]');

                    titleInput.removeClass('is-invalid');
                    urlInput.removeClass('is-invalid');
                    $(this).find('.invalid-feedback').remove();

                    if(titleInput.val().trim() === ''){
                        titleInput.addClass('is-invalid');
                        titleInput.after('<div class="invalid-feedback">Button title is required</div>');
                        hasError = true;
                    }

                    if(urlInput.val().trim() === ''){
                        urlInput.addClass('is-invalid');
                        urlInput.after('<div class="invalid-feedback">Button URL is required</div>');
                        hasError = true;
                    }
                });

                if(hasError) return;

                $('#linksWrapper').append(`
                    <div class="row g-2 mb-2 link-row">
                        <div class="col-md-4"><input type="text" name="link_title[]" class="form-control" placeholder="Button Title"></div>
                        <div class="col-md-4"><input type="text" name="link_url[]" class="form-control" placeholder="Button URL"></div>
                        <div class="col-md-3"><input type="text" name="link_class[]" class="form-control" placeholder="Button Class"></div>
                        <div class="col-md-1"><button type="button" class="btn btn-sm btn-danger remove-link">-</button></div>
                    </div>
                `);

                linkIndex++;
                updateLinkButtons();
            });

            $(document).on('click', '.remove-link', function(){
                $(this).closest('.link-row').remove();
                updateLinkButtons();
            });

            updateLinkButtons();
        </script>
    @endpush

</x-admin-layout>
