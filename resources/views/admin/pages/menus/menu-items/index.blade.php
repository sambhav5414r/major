<x-admin-layout title="Menu Items for {{ $menu->title }}">
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title">Menu Items for "{{ $menu->title }}"</h3>
            <div class="d-flex gap-2 ms-auto align-items-center">
                <div class="btn-group btn-group-sm" role="group" aria-label="Menu item view switch">
                    <a href="{{ route('menu-items.menus.items.index', $menu) }}" class="btn {{ $showDeleted ? 'btn-outline-secondary' : 'btn-primary' }}">Active</a>
                    <a href="{{ route('menu-items.menus.items.index', [$menu, 'view' => 'deleted']) }}" class="btn {{ $showDeleted ? 'btn-primary' : 'btn-outline-secondary' }}">Deleted</a>
                </div>
                <input type="text" id="search" class="form-control form-control-sm" placeholder="Search items..."
                    style="width: 200px">

                <select id="status" class="form-select form-select-sm" style="width: 160px">
                    <option value="">Select Status</option>
                    <option value="1" @selected(request('status') === '1')>Active</option>
                    <option value="0" @selected(request('status') === '0')>Inactive</option>
                </select>

                <a href="{{ route('menu-items.menus.items.create', $menu) }}" class="btn btn-primary btn-sm">
                    + Add Item
                </a>
            </div>
        </div>

        <div class="card-body">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Order</th>
                        <th>Class</th>
                        <th>URL</th>
                        <th>Status</th>
                        <th width="140">Action</th>
                    </tr>
                </thead>

                <tbody id="itemsTable">
                    @include('admin.pages.menus.menu-items.partials.table', ['items' => $items, 'menu' => $menu, 'showDeleted' => $showDeleted])
                </tbody>
            </table>
        </div>
    </div>

    {{-- AJAX SCRIPT --}}
    @push('scripts')
        <script>
            $(document).ready(function() {

                let timer = null;

                function fetchItems() {
                    $.ajax({
                        url: "{{ route('menu-items.menus.items.index', $menu) }}",
                        type: "GET",
                        data: {
                            search: $('#search').val(),
                            status: $('#status').val(),
                            view: "{{ $showDeleted ? 'deleted' : 'active' }}"
                        },
                        success: function(response) {
                            $('#itemsTable').html(response.html);
                        }
                    });
                }

                $('#search').on('keyup', function() {
                    clearTimeout(timer);
                    timer = setTimeout(fetchItems, 300);
                });

                $('#status').on('change', fetchItems);

                $(document).on('click', '.btn-delete', function(e) {
                    e.preventDefault();
                    let form = $(this).closest('form');

                    Swal.fire({
                        title: 'Are you sure you want to delete Menu-Item?',
                        text: "This action cannot be undone!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        confirmButtonText: 'Yes'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });

                fetchItems();
            });
        </script>
    @endpush

</x-admin-layout>
