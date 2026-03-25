<x-admin-layout title="Payments">

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">All Payments</h3>

            <div class="d-flex gap-2 ms-auto align-items-center">
                <input type="text" id="search" class="form-control form-control-sm" placeholder="Search payment..."
                    style="width: 200px">

                <select id="status" class="form-select form-select-sm" style="width: 160px">
                    <option value="">Select Status</option>
                    <option value="pending">Pending</option>
                    <option value="completed">Completed</option>
                    <option value="failed">Failed</option>
                    <option value="refunded">Refunded</option>
                </select>
            </div>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Order ID</th>
                        <th>Product</th>
                        <th>Amount</th>
                        <th>Customer</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th width="100">Action</th>
                    </tr>
                </thead>

                <tbody id="paymentTable">
                    @include('admin.pages.payment.list', ['payments' => $payments])
                </tbody>
            </table>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $stats['total'] }}</h3>
                    <p>Total Payments</p>
                </div>
                <div class="icon"><i class="fas fa-receipt"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $stats['completed'] }}</h3>
                    <p>Completed</p>
                </div>
                <div class="icon"><i class="fas fa-check-circle"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ $stats['pending'] }}</h3>
                    <p>Pending</p>
                </div>
                <div class="icon"><i class="fas fa-clock"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>{{ $stats['failed'] }}</h3>
                    <p>Failed</p>
                </div>
                <div class="icon"><i class="fas fa-times-circle"></i></div>
            </div>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-lg-6">
            <div class="small-box bg-primary">
                <div class="inner">
                    <h3>₹{{ number_format($stats['total_amount'], 2) }}</h3>
                    <p>Total Collected</p>
                </div>
                <div class="icon"><i class="fas fa-rupee-sign"></i></div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="small-box bg-secondary">
                <div class="inner">
                    <h3>{{ $stats['completed'] }}</h3>
                    <p>Successful Transactions</p>
                </div>
                <div class="icon"><i class="fas fa-check-double"></i></div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {

                let timer = null;

                function fetchPayments() {
                    $.ajax({
                        url: "{{ route('payments.index') }}",
                        data: {
                            search: $('#search').val(),
                            status: $('#status').val()
                        },
                        success: function(response) {
                            $('#paymentTable').html(response.html);
                        }
                    });
                }

                $('#search').on('keyup', function() {
                    clearTimeout(timer);
                    timer = setTimeout(fetchPayments, 300);
                });

                $('#status').on('change', fetchPayments);

                $(document).on('click', '.btn-delete', function(e) {
                    e.preventDefault();
                    let form = $(this).closest('form');

                    Swal.fire({
                        title: 'Delete Payment?',
                        text: 'This action cannot be undone!',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Yes, delete!'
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
