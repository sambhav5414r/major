<x-admin-layout title="Menus">

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">All Menus</h3>

            <div class="d-flex gap-2 ms-auto align-items-center">
                <input type="text" id="search" class="form-control form-control-sm" placeholder="Search menu..."
                    style="width: 200px">

                <select id="status" class="form-select form-select-sm" style="width: 160px">
                    <option value="">Select Status</option>
                    <option value="1" @selected(request('status') === '1')>Active</option>
                    <option value="0" @selected(request('status') === '0')>Inactive</option>
                </select>

                <a href="{{ route('menus.create') }}" class="btn btn-primary btn-sm">
                    + Add Menu
                </a>
            </div>
        </div>

        {{-- BODY --}}
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th style="width: 50px">#</th>
                        <th>Title</th>
                        <th>URL</th>
                        <th>Class</th>
                        <th>Sort Order</th>
                        <th>Status</th>
                        <th style="width: 150px">Action</th>
                    </tr>
                </thead>

                <tbody id="menuTable">
                    @include('admin.pages.menus.partials.table', ['menus' => $menus])
                </tbody>
            </table>
        </div>

    </div>

    {{-- AJAX SCRIPT --}}
    @push('scripts')
        <script>
            $(document).ready(function() {

                let timer = null;

                function fetchMenus() {
                    $.ajax({
                        url: "{{ route('menus.index') }}",
                        type: "GET",
                        data: {
                            search: $('#search').val(),
                            status: $('#status').val()
                        },
                        success: function(response) {
                            $('#menuTable').html(response.html);
                        }
                    });
                }

                $('#search').on('keyup', function() {
                    clearTimeout(timer);
                    timer = setTimeout(fetchMenus, 300);
                });

                $('#status').on('change', fetchMenus);

                $(document).on('click', '.btn-delete', function(e) {
                    e.preventDefault();
                    let form = $(this).closest('form');

                    Swal.fire({
                        title: 'Are you sure you want to delete Menu?',
                        text: "This action cannot be undone!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Yes'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });

                fetchMenus();
            });
        </script>
    @endpush
</x-admin-layout>
