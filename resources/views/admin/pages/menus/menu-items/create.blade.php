<x-admin-layout title="{{ isset($item) ? 'Edit Menu Item' : 'Add Menu Item' }} for {{ $menu->title }}">
    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">
                {{ isset($item) ? 'Edit Menu Item' : 'Add Menu Item' }}
            </h3>
        </div>

        <div class="card-body">
            <form method="POST"
                  action="{{ isset($item)
                        ? route('menu-items.menus.items.update', [$menu, $item])
                        : route('menu-items.menus.items.store', $menu) }}">
                @csrf
                @isset($item) @method('PUT') @endisset

                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text"
                           name="title"
                           class="form-control"
                           value="{{ old('title', $item->title ?? '') }}">

                    @error('title')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Sort Order</label>
                    <input type="number"
                           name="sort_order"
                           class="form-control"
                           value="{{ old('sort_order', $item->sort_order ?? 0) }}">

                    @error('sort_order')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Class</label>
                    <input type="text"
                           name="class"
                           class="form-control"
                           value="{{ old('class', $item->class ?? '') }}">

                    @error('class')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">URL</label>
                    <input type="text"
                           name="url"
                           class="form-control"
                           value="{{ old('url', $item->url ?? '') }}">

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
                           @checked(old('is_active', $item->is_active ?? true))>
                    <label class="form-check-label">Active</label>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('menu-items.menus.items.index', $menu) }}"
                       class="btn btn-secondary">
                        Back
                    </a>

                    <button class="btn btn-primary">
                        {{ isset($item) ? 'Update Item' : 'Save Item' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
