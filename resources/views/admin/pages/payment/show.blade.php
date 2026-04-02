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
                                <form action="{{ route('admin.payments.update-status', $payment->id) }}" method="POST" class="d-flex gap-2">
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

            @if($payment->order)
            <div class="card mt-4">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title"><i class="fas fa-file-pdf me-2"></i>Documents</h3>
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-4">
                            <a href="{{ route('admin.pdf.invoice', $payment->order->id) }}" class="btn btn-outline-primary btn-sm w-100">
                                <i class="fas fa-file-invoice me-1"></i> Invoice
                            </a>
                        </div>
                        <div class="col-4">
                            <a href="{{ route('admin.pdf.warranty', $payment->order->id) }}" class="btn btn-outline-success btn-sm w-100">
                                <i class="fas fa-shield-alt me-1"></i> Warranty
                            </a>
                        </div>
                        <div class="col-4">
                            <a href="{{ route('admin.pdf.challan', $payment->order->id) }}" class="btn btn-outline-warning btn-sm w-100">
                                <i class="fas fa-truck me-1"></i> Challan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card mt-4">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title"><i class="fas fa-truck me-2"></i>Order Tracking Management</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.orders.update-shipping', $payment->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="mb-3">
                            <label class="form-label">Shipping Status</label>
                            <select name="shipping_status" class="form-select">
                                <option value="processing" {{ $payment->order->shipping_status == 'processing' ? 'selected' : '' }}>Processing</option>
                                <option value="shipped" {{ $payment->order->shipping_status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                <option value="out_for_delivery" {{ $payment->order->shipping_status == 'out_for_delivery' ? 'selected' : '' }}>Out for Delivery</option>
                                <option value="delivered" {{ $payment->order->shipping_status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                            </select>
                            <small class="text-muted d-block mt-1">Delivered will mark the order as completed. Processing, shipped, and out for delivery will keep it pending.</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Current Location</label>
                            <input type="text" name="current_location" class="form-control" 
                                value="{{ $payment->order->current_location }}" 
                                placeholder="e.g. In Transit: Mumbai Hub">
                        </div>
                        <button type="submit" class="btn btn-primary w-100 mb-3">Update Tracking Info</button>
                    </form>

                    <!-- WhatsApp Notification -->
                    @if($payment->order->shipping_status === 'delivered')
                        <div class="mt-3 border-top pt-3 text-center">
                            <p class="small text-muted mb-2">Order Delivered! Notify the customer via WhatsApp.</p>
                            @php
                                $msgText = "📦 *Order Delivered!*\n\n" .
                                          "Hello *" . ($payment->name ?? 'Customer') . "*,\n\n" .
                                          "Great news! Your order *#" . ($payment->id) . "* from *VERTEX Enterprise* has been successfully delivered. 🎉\n\n" .
                                          "🛒 *Order Summary:*\n" .
                                          "Product: " . ($payment->product?->title ?? 'N/A') . "\n" .
                                          "Amount: ₹" . number_format($payment->amount, 2) . "\n\n" .
                                          "We hope you love your purchase! If you have any questions, feel free to contact us at hello.vertexenterprise@gmail.com.\n\n" .
                                          "Thank you for choosing *VERTEX*! 🚀";
                                $phoneNum = preg_replace('/[^0-9]/', '', $payment->contact);
                                if(strlen($phoneNum) === 10) $phoneNum = '91' . $phoneNum;
                                $waLink = "https://wa.me/" . $phoneNum . "?text=" . urlencode($msgText);
                            @endphp
                            <a href="{{ $waLink }}" target="_blank" class="btn btn-success w-100 d-flex align-items-center justify-content-center py-2">
                                <i class="bi bi-whatsapp me-2 fs-5"></i> Send Delivery Confirmation
                            </a>
                        </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <a href="{{ route('admin.payments.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i> Back to Payments
            </a>
        </div>
    </div>
</x-admin-layout>
