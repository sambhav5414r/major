<x-admin-layout title="Hero Sections">

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">All Heros</h3>

            <div class="d-flex gap-2 ms-auto align-items-center">
                <input type="text" id="search" class="form-control form-control-sm" placeholder="Search hero..."
                    style="width: 200px">

                <select id="status" class="form-select form-select-sm" style="width: 160px">
                    <option value="">Select Status</option>
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>

                <a href="{{ route('hero.create') }}" class="btn btn-primary btn-sm">
                    + Add Hero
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
                        <th>Subtitle</th>
                        <th>Description</th>
                        <th>Gradient</th>
                        <th>Links</th>
                        <th>Status</th>
                        <th>Position</th>
                        <th width="140">Action</th>
                    </tr>
                </thead>
                <tbody id="heroTable">
                    @include('admin.pages.hero.list', ['heroes' => $heroes])
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {

                let timer = null;

                function fetchHeroes() {
                    $.ajax({
                        url: "{{ route('hero.index') }}",
                        type: "GET",
                        data: {
                            search: $('#search').val(),
                            status: $('#status').val()
                        },
                        success: function(response) {
                            $('#heroTable').html(response.html);
                        }
                    });
                }

                $('#search').on('keyup', function() {
                    clearTimeout(timer);
                    timer = setTimeout(fetchHeroes, 300);
                });

                $('#status').on('change', fetchHeroes);

                $(document).on('click', '.btn-delete', function(e) {
                    e.preventDefault();
                    let form = $(this).closest('form');

                    Swal.fire({
                        title: 'Delete Hero Section?',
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
