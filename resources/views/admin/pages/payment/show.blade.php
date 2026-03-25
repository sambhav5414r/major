<x-admin-layout title="Payment Details - #{{ $payment->id }}">
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Payment Information</h3>
                    <div class="card-tools">
                        @if($payment->status == 'completed')
                            <span class="badge bg-success">Completed</span>
                        @elseif($payment->status == 'pending')
                            <span class="badge bg-warning">Pending</span>
                        @elseif($payment->status == 'failed')
                            <span class="badge bg-danger">Failed</span>
                        @else
                            <span class="badge bg-info">Refunded</span>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="40%">Payment ID</th>
                            <td><code>{{ $payment->razorpay_payment_id ?? 'N/A' }}</code></td>
                        </tr>
                        <tr>
                            <th>Order ID</th>
                            <td><code>{{ $payment->razorpay_order_id }}</code></td>
                        </tr>
                        <tr>
                            <th>Amount</th>
                            <td><span class="font-bold text-success fs-5">₹{{ number_format($payment->amount, 2) }}</span></td>
                        </tr>
                        <tr>
                            <th>Currency</th>
                            <td>{{ $payment->currency }}</td>
                        </tr>
                        <tr>
                            <th>Payment Method</th>
                            <td>{{ ucfirst($payment->method ?? 'N/A') }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <form action="{{ route('payments.update-status', $payment->id) }}" method="POST" class="d-flex gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-select form-select-sm">
                                        <option value="pending" {{ $payment->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="completed" {{ $payment->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="failed" {{ $payment->status == 'failed' ? 'selected' : '' }}>Failed</option>
                                        <option value="refunded" {{ $payment->status == 'refunded' ? 'selected' : '' }}>Refunded</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-primary">Update</button>
                                </form>
                            </td>
                        </tr>
                        <tr>
                            <th>Created At</th>
                            <td>{{ $payment->created_at->format('d M Y, h:i A') }}</td>
                        </tr>
                        <tr>
                            <th>Updated At</th>
                            <td>{{ $payment->updated_at->format('d M Y, h:i A') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="bi bi-person me-2"></i>Customer Information</h3>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="40%">Customer Name</th>
                            <td><strong>{{ $payment->name ?? 'N/A' }}</strong></td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td><a href="mailto:{{ $payment->email }}">{{ $payment->email ?? 'N/A' }}</a></td>
                        </tr>
                        <tr>
                            <th>Phone</th>
                            <td><a href="tel:{{ $payment->contact }}">{{ $payment->contact ?? 'N/A' }}</a></td>
                        </tr>
                        <tr>
                            <th>User ID</th>
                            <td>{{ $payment->user_id ?? 'Guest' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="bi bi-geo-alt me-2"></i>Delivery Address</h3>
                </div>
                <div class="card-body">
                    <p class="text-muted">{{ $payment->address ?? 'N/A' }}</p>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="bi bi-box-seam me-2"></i>Product Information</h3>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="40%">Product</th>
                            <td>{{ $payment->product?->title ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Product Price</th>
                            <td>₹{{ number_format($payment->product?->price ?? 0, 2) }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <a href="{{ route('payments.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i> Back to Payments
            </a>
        </div>
    </div>
</x-admin-layout>
