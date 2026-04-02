@extends('components.admin-layout')

@section('title', isset($menu) ? 'Edit Menu' : 'Add Menu')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--primary);">
            <i class="fas fa-bars me-2"></i>{{ isset($menu) ? 'Edit Menu' : 'Add Menu' }}
        </h3>
    </div>
</div>

<div class="stat-card">
    <form method="POST" action="{{ isset($menu) ? route('admin.menus.update', $menu) : route('admin.menus.store') }}">
        @csrf
        @isset($menu) @method('PUT') @endisset

        @if (isset($menu))
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-medium">Menu Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $menu->title ?? '') }}">
                    @error('title') <p class="text-danger small">{{ $message }}</p> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-medium">URL</label>
                    <input type="text" name="url" class="form-control" value="{{ old('url', $menu->url ?? '') }}">
                    @error('url') <p class="text-danger small">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-medium">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $menu->sort_order ?? 0) }}">
                    @error('sort_order') <p class="text-danger small">{{ $message }}</p> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-medium">Class</label>
                    <input type="text" name="class" class="form-control" value="{{ old('class', $menu->class ?? '') }}">
                    @error('class') <p class="text-danger small">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mb-4">
                <div class="form-check">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" class="form-check-input" @checked(old('is_active', $menu->is_active ?? true))>
                    <label class="form-check-label">Active</label>
                </div>
            </div>
        @else
            @php
                $menuRows = old('menus', [
                    [
                        'title' => '',
                        'url' => '',
                        'sort_order' => 0,
                        'class' => '',
                        'is_active' => 1,
                    ],
                ]);
            @endphp

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold mb-1">Menu Rows</h5>
                    <p class="text-muted small mb-0">Use `+` to add the next row after completing the current one.</p>
                </div>
            </div>

            <div id="menuRows" class="d-flex flex-column gap-3">
                @foreach ($menuRows as $index => $row)
                    <div class="border rounded-3 p-3 menu-row" data-row-index="{{ $index }}">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label fw-medium">Menu Title <span class="text-danger">*</span></label>
                                <input type="text" name="menus[{{ $index }}][title]" class="form-control menu-required" value="{{ $row['title'] ?? '' }}" placeholder="Home">
                                <p class="text-danger small mt-1 field-error" hidden>This field is required.</p>
                                @error("menus.$index.title") <p class="text-danger small mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-medium">URL <span class="text-danger">*</span></label>
                                <input type="text" name="menus[{{ $index }}][url]" class="form-control menu-required menu-url" value="{{ $row['url'] ?? '' }}" placeholder="/home">
                                <p class="text-danger small mt-1 field-error" hidden>This field is required.</p>
                                @error("menus.$index.url") <p class="text-danger small mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fw-medium">Sort Order <span class="text-danger">*</span></label>
                                <input type="number" name="menus[{{ $index }}][sort_order]" class="form-control menu-required" value="{{ $row['sort_order'] ?? 0 }}" placeholder="0">
                                <p class="text-danger small mt-1 field-error" hidden>This field is required.</p>
                                @error("menus.$index.sort_order") <p class="text-danger small mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fw-medium">Class</label>
                                <input type="text" name="menus[{{ $index }}][class]" class="form-control" value="{{ $row['class'] ?? '' }}" placeholder="nav-link">
                                @error("menus.$index.class") <p class="text-danger small mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div class="col-md-1">
                                <label class="form-label fw-medium">Status</label>
                                <select name="menus[{{ $index }}][is_active]" class="form-select">
                                    <option value="1" @selected(($row['is_active'] ?? 1) == 1)>Active</option>
                                    <option value="0" @selected(($row['is_active'] ?? 1) == 0)>Inactive</option>
                                </select>
                                @error("menus.$index.is_active") <p class="text-danger small mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div class="col-md-1 d-flex align-items-end gap-2">
                                <button type="button" class="btn btn-outline-primary w-100 add-menu-row" title="Add row">+</button>
                                <button type="button" class="btn btn-outline-danger w-100 remove-menu-row" title="Remove row">-</button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            @error('menus') <p class="text-danger small mt-2">{{ $message }}</p> @enderror
        @endif

        <div class="d-flex gap-2">
            <a href="{{ route('admin.menus.index') }}" class="btn btn-outline-secondary">Cancel</a>
            <button type="submit" class="btn text-white" style="background: var(--primary);">
                <i class="fas fa-save me-2"></i>{{ isset($menu) ? 'Update' : 'Save' }}
            </button>
        </div>
    </form>
</div>

@unless (isset($menu))
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const rowsContainer = document.getElementById('menuRows');
    const form = rowsContainer?.closest('form');

    if (!rowsContainer || !form) {
        return;
    }

    function nextRowIndex() {
        return rowsContainer.querySelectorAll('.menu-row').length;
    }

    function buildRow(index) {
        const wrapper = document.createElement('div');
        wrapper.className = 'border rounded-3 p-3 menu-row';
        wrapper.dataset.rowIndex = index;
        wrapper.innerHTML = `
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-medium">Menu Title <span class="text-danger">*</span></label>
                    <input type="text" name="menus[\${index}][title]" class="form-control menu-required" placeholder="Home">
                    <p class="text-danger small mt-1 field-error" hidden>This field is required.</p>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-medium">URL <span class="text-danger">*</span></label>
                    <input type="text" name="menus[\${index}][url]" class="form-control menu-required menu-url" placeholder="/home">
                    <p class="text-danger small mt-1 field-error" hidden>This field is required.</p>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-medium">Sort Order <span class="text-danger">*</span></label>
                    <input type="number" name="menus[\${index}][sort_order]" class="form-control menu-required" value="0" placeholder="0">
                    <p class="text-danger small mt-1 field-error" hidden>This field is required.</p>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-medium">Class</label>
                    <input type="text" name="menus[\${index}][class]" class="form-control" placeholder="nav-link">
                </div>
                <div class="col-md-1">
                    <label class="form-label fw-medium">Status</label>
                    <select name="menus[\${index}][is_active]" class="form-select">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>
                <div class="col-md-1 d-flex align-items-end gap-2">
                    <button type="button" class="btn btn-outline-primary w-100 add-menu-row" title="Add row">+</button>
                    <button type="button" class="btn btn-outline-danger w-100 remove-menu-row" title="Remove row">-</button>
                </div>
            </div>
        `;

        return wrapper;
    }

    function setFieldError(input, message) {
        const error = input.parentElement.querySelector('.field-error');
        input.classList.add('is-invalid');
        if (error) {
            error.textContent = message;
            error.hidden = false;
        }
    }

    function clearFieldError(input) {
        const error = input.parentElement.querySelector('.field-error');
        input.classList.remove('is-invalid');
        if (error) {
            error.hidden = true;
        }
    }

    function validateRow(row) {
        let isValid = true;
        const requiredFields = row.querySelectorAll('.menu-required');

        requiredFields.forEach(function (input) {
            const value = input.value.trim();
            if (!value) {
                setFieldError(input, 'This field is required.');
                isValid = false;
                return;
            }

            if (input.classList.contains('menu-url') && value.length < 1) {
                setFieldError(input, 'Invalid value.');
                isValid = false;
                return;
            }

            clearFieldError(input);
        });

        return isValid;
    }

    rowsContainer.addEventListener('input', function (event) {
        const input = event.target.closest('.menu-required');
        if (!input) {
            return;
        }

        if (input.value.trim()) {
            clearFieldError(input);
        }
    });

    rowsContainer.addEventListener('click', function (event) {
        const addButton = event.target.closest('.add-menu-row');
        const removeButton = event.target.closest('.remove-menu-row');

        if (addButton) {
            const currentRow = addButton.closest('.menu-row');
            if (!validateRow(currentRow)) {
                return;
            }

            rowsContainer.appendChild(buildRow(nextRowIndex()));
            return;
        }

        if (removeButton) {
            const rows = rowsContainer.querySelectorAll('.menu-row');
            if (rows.length === 1) {
                rows[0].querySelectorAll('input').forEach(function (input) {
                    input.value = input.type === 'number' ? '0' : '';
                    clearFieldError(input);
                });
                const select = rows[0].querySelector('select');
                if (select) {
                    select.value = '1';
                }
                return;
            }

            removeButton.closest('.menu-row')?.remove();
        }
    });

    form.addEventListener('submit', function (event) {
        const rows = rowsContainer.querySelectorAll('.menu-row');
        let hasError = false;

        rows.forEach(function (row) {
            if (!validateRow(row)) {
                hasError = true;
            }
        });

        if (hasError) {
            event.preventDefault();
        }
    });
});
</script>
@endpush
@endunless
@endsection
