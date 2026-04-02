@forelse($orders as $order)
<tr>
    <td>
        <span class="font-weight-bold">#{{ $order->id }}</span>
        <br>
        <small class="text-muted">{{ $order->razorpay_payment_id ?? 'N/A' }}</small>
    </td>
    <td>
        {{ $order->contact_number ?? 'N/A' }}
        <br>
        <small class="text-muted">{{ Str::limit($order->billing_address, 30) }}</small>
    </td>
    <td>
        @foreach($order->items->take(2) as $item)
            <span class="badge badge-secondary">{{ $item->product->title ?? 'Product' }} x{{ $item->quantity }}</span>
        @endforeach
        @if($order->items->count() > 2)
            <span class="badge badge-info">+{{ $order->items->count() - 2 }} more</span>
        @endif
    </td>
    <td>
        <span class="font-weight-bold text-success">₹{{ number_format($order->total_amount, 2) }}</span>
    </td>
    <td>
        @switch($order->status)
            @case('completed')
                <span class="badge badge-success">Completed</span>
                @break
            @case('pending')
                <span class="badge badge-warning">Pending</span>
                @break
            @case('failed')
                <span class="badge badge-danger">Failed</span>
                @break
            @case('refunded')
                <span class="badge badge-info">Refunded</span>
                @break
            @default
                <span class="badge badge-secondary">{{ $order->status }}</span>
        @endswitch
    </td>
    <td>
        @switch($order->shipping_status)
            @case('processing')
                <span class="badge badge-primary">Processing</span>
                @break
            @case('shipped')
                <span class="badge badge-info">Shipped</span>
                @break
            @case('out_for_delivery')
                <span class="badge badge-warning">Out for Delivery</span>
                @break
            @case('delivered')
                <span class="badge badge-success">Delivered</span>
                @break
            @default
                <span class="badge badge-secondary">N/A</span>
        @endswitch
    </td>
    <td>
        {{ $order->created_at->format('d M Y') }}
        <br>
        <small class="text-muted">{{ $order->created_at->format('h:i A') }}</small>
    </td>
    <td>
        <div class="btn-group-vertical btn-group-sm">
            <a href="{{ route('admin.pdf.invoice', $order->id) }}" class="btn btn-outline-primary btn-sm" target="_blank" title="Download Invoice">
                <i class="fas fa-file-pdf"></i>
            </a>
            <button type="button" class="btn btn-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                More
            </button>
            <ul class="dropdown-menu">
                <li><a href="{{ route('admin.pdf.warranty', $order->id) }}" class="dropdown-item" target="_blank">
                    <i class="fas fa-file-alt text-info"></i> Warranty Card
                </a></li>
                <li><a href="{{ route('admin.pdf.challan', $order->id) }}" class="dropdown-item" target="_blank">
                    <i class="fas fa-truck text-warning"></i> Challan
                </a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" class="px-2 order-status-form">
                        @csrf
                        @method('PATCH')
                        <select name="status" class="form-select form-select-sm order-status-select" data-current-status="{{ $order->status }}">
                            <option value="">Change Status</option>
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="failed" {{ $order->status == 'failed' ? 'selected' : '' }}>Failed</option>
                            <option value="refunded" {{ $order->status == 'refunded' ? 'selected' : '' }}>Refunded</option>
                        </select>
                    </form>
                </li>
                @if($order->status == 'completed')
                <li>
                    <form action="{{ route('admin.orders.refund', $order->id) }}" method="POST" class="px-2 order-refund-form">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm btn-outline-danger w-100 text-start order-refund-btn">
                            <i class="fas fa-undo"></i> Refund
                        </button>
                    </form>
                </li>
                @endif
                @if($order->status == 'failed')
                <li>
                    <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" class="px-2">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger w-100 text-start delete-btn" data-title="Delete Failed Order?" data-text="This will permanently delete the failed order record and its linked payment record.">
                            <i class="fas fa-trash"></i> Delete Failed Record
                        </button>
                    </form>
                </li>
                @endif
            </ul>
        </div>
    </td>
</tr>
@empty
<tr>
    <td colspan="8" class="text-center py-4">
        <i class="fas fa-shopping-bag fa-3x text-muted mb-3"></i>
        <p class="text-muted">No orders found</p>
    </td>
</tr>
@endforelse
