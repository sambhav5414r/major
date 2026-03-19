<x-admin-layout title="{{ isset($menu) ? 'Edit Menu' : 'Create Menu' }}">
    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">
                {{ isset($menu) ? 'Edit Menu' : 'Create Menu' }}
            </h3>
        </div>

        <div class="card-body">
            <form method="POST"
                action="{{ isset($menu) ? route('menus.update',$menu) : route('menus.store') }}">
                @csrf
                @isset($menu) @method('PUT') @endisset

                <div class="mb-3">
                    <label class="form-label">Menu Title</label>
                    <input type="text"
                        name="title"
                        class="form-control"
                        value="{{ old('title', $menu->title ?? '') }}"
                        >

                        @error('title')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Sort Order</label>
                    <input type="number"
                        name="sort_order"
                        class="form-control"
                        value="{{ old('sort_order', $menu->sort_order ?? 0) }}">

                        @error('sort_orger')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Class</label>
                    <input type="text"
                        name="class"
                        class="form-control"
                        value="{{ old('class', $menu->class ?? '') }}">

                        @error('class')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">URL</label>
                    <input type="text"
                        name="url"
                        class="form-control"
                        value="{{ old('url', $menu->url ?? '') }}">

                        @error('url')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                </div>

                <div class="form-check mb-3">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox"
                        name="is_active"
                        value="1"
                        class="form-check-input"
                        @checked(old('is_active', $menu->is_active ?? true))>
                    <label class="form-check-label">Active</label>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('menus.index') }}" class="btn btn-secondary">
                        Back
                    </a>
                    <button class="btn btn-primary">
                        {{ isset($menu) ? 'Update Menu' : 'Save Menu' }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            {{ implode(', ', $errors->all()) }}
        </div>
    @endif
</x-admin-layout>
