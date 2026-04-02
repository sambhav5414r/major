@extends('components.admin-layout')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">
                        @switch($status)
                            @case('all') All Orders @break
                            @case('pending') Pending Orders @break
                            @case('completed') Completed Orders @break
                            @case('failed') Failed Orders @break
                            @case('refunded') Refunded Orders @break
                            @default Orders
                        @endswitch
                    </h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Orders</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-tools">
                                <form method="GET" class="d-flex" data-live-search>
                                    <input type="text" name="search" class="form-control" placeholder="Search orders..." value="{{ request('search') }}">
                                    <button type="submit" class="btn btn-primary ml-2">
                                        <i class="bi bi-search"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                        <div class="card-body table-responsive admin-table-scroll p-0">
                            <table class="table table-hover text-nowrap">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Customer</th>
                                        <th>Products</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Shipping</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="orders-table-body">
                                    @include('admin.pages.orders.partials.table', ['orders' => $orders])
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.order-status-select').forEach(function (select) {
        select.addEventListener('change', function () {
            const nextStatus = this.value;
            const currentStatus = this.dataset.currentStatus;

            if (!nextStatus || nextStatus === currentStatus) {
                this.value = currentStatus;
                return;
            }

            const form = this.closest('form');
            const statusLabel = nextStatus.charAt(0).toUpperCase() + nextStatus.slice(1);

            Swal.fire({
                title: 'Change order status?',
                text: `This order will be marked as ${statusLabel}.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#173152',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, update it',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                    return;
                }

                this.value = currentStatus;
            });
        });
    });

    document.querySelectorAll('.order-refund-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            Swal.fire({
                title: 'Mark this order as refunded?',
                text: 'The order and linked payment status will be updated to refunded.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, refund it',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});
</script>
@endpush
