<x-admin-layout title="{{ isset($header) ? 'Edit Header' : 'Create Header' }}">

    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">
                {{ isset($header) ? 'Edit Header Section' : 'Create Header Section' }}
            </h3>
        </div>

        <div class="card-body">
            <form method="POST"
                  action="{{ isset($header) ? route('headers.update',$header) : route('headers.store') }}"
                  enctype="multipart/form-data">
                @csrf
                @isset($header) @method('PUT') @endisset

                {{-- Title --}}
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text"
                           name="title"
                           class="form-control"
                           value="{{ old('title', $header->title ?? '') }}">
                    @error('title')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Sub Title --}}
                <div class="mb-3">
                    <label class="form-label">Sub Title</label>
                    <input type="text"
                           name="sub_title"
                           class="form-control"
                           value="{{ old('sub_title', $header->sub_title ?? '') }}">
                    @error('sub_title')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Slug --}}
                <div class="mb-3">
                    <label class="form-label">Slug</label>
                    <input type="text"
                           name="slug"
                           class="form-control"
                           placeholder="about-us"
                           value="{{ old('slug', $header->slug ?? '') }}">
                    @error('slug')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Description --}}
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description"
                              rows="3"
                              class="form-control">{{ old('description', $header->description ?? '') }}</textarea>
                    @error('description')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Image --}}
                <div class="mb-3">
                    <label class="form-label">Image</label>
                    <input type="file"
                           name="image"
                           class="form-control"
                           onchange="previewImage(event)">
                    @error('image')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror

                    <div class="mt-2">
                        @isset($header->image)
                            <img id="imagePreview"
                                 src="{{ Storage::url($header->image) }}"
                                 width="200"
                                 class="rounded shadow">
                        @else
                            <img id="imagePreview"
                                 style="display:none;"
                                 width="200"
                                 class="rounded shadow">
                        @endisset
                    </div>
                </div>

                {{-- Status --}}
                <div class="form-check mb-3">
                    <input type="hidden" name="status" value="0">
                    <input type="checkbox"
                           class="form-check-input"
                           name="status"
                           value="1"
                           @checked(old('status', $header->status ?? true))>
                    <label class="form-check-label">Active</label>
                </div>

                {{-- Actions --}}
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('headers.index') }}" class="btn btn-secondary">
                        Back
                    </a>
                    <button class="btn btn-primary">
                        {{ isset($header) ? 'Update' : 'Save' }}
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
        </script>
    @endpush

</x-admin-layout>
