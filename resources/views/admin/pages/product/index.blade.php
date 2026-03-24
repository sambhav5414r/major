<x-admin-layout title="Products">

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">All Products</h3>

            <div class="d-flex gap-2 ms-auto align-items-center">
                <input type="text" id="search" class="form-control form-control-sm" placeholder="Search product..." style="width: 200px">

                <select id="status" class="form-select form-select-sm" style="width: 160px">
                    <option value="">Select Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>

                <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm">
                    + Add Product
                </a>
            </div>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Price (₹)</th>
                    <th>Status</th>
                    <th width="140">Action</th>
                    </tr>
                </thead>
                <tbody id="productTable">
                    @include('admin.pages.product.list', ['products' => $products])
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {

                let timer = null;

                function fetchProducts() {
                    $.ajax({
                        url: "{{ route('products.index') }}",
                        type: "GET",
                        data: {
                            search: $('#search').val(),
                            status: $('#status').val()
                        },
                        success: function(response) {
                            $('#productTable').html(response.html);
                        }
                    });
                }

                $('#search').on('keyup', function() {
                    clearTimeout(timer);
                    timer = setTimeout(fetchProducts, 300);
                });

                $('#status').on('change', fetchProducts);

                $(document).on('click', '.btn-delete', function(e) {
                    e.preventDefault();
                    let form = $(this).closest('form');

                    Swal.fire({
                        title: 'Delete Product?',
                        text: 'This action cannot be undone!',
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

            });
        </script>
    @endpush

</x-admin-layout>

