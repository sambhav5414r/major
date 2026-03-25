@forelse($payments as $index => $payment)
    <tr>
        <td>{{ $index + 1 }}</td>
        <td><span class="text-sm">{{ Str::limit($payment->razorpay_order_id, 20) }}</span></td>
        <td><strong>{{ $payment->product?->title ?? 'N/A' }}</strong></td>
        <td><span class="font-bold text-success">₹{{ number_format($payment->amount, 2) }}</span></td>
        <td>
            <div><i class="bi bi-person me-1"></i> {{ $payment->name ?? 'N/A' }}</div>
            <div><i class="bi bi-envelope me-1"></i> {{ $payment->email ?? 'N/A' }}</div>
            <small class="text-muted"><i class="bi bi-phone me-1"></i>{{ $payment->contact ?? '' }}</small>
        </td>
        <td>
            @if($payment->status == 'completed')
                <span class="badge bg-success">Completed</span>
            @elseif($payment->status == 'pending')
                <span class="badge bg-warning">Pending</span>
            @elseif($payment->status == 'failed')
                <span class="badge bg-danger">Failed</span>
            @else
                <span class="badge bg-info">Refunded</span>
            @endif
        </td>
        <td>{{ $payment->created_at->format('d M Y, h:i A') }}</td>
        <td class="text-center">
            <div class="dropdown">
                <button class="btn btn-sm btn-light border" data-bs-toggle="dropdown">
                    <i class="bi bi-three-dots-vertical"></i>
                </button>

                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li>
                        <a class="dropdown-item" href="{{ route('payments.show', $payment) }}">
                            <i class="bi bi-eye me-2 text-info"></i>
                            View Details
                        </a>
                    </li>
                    <li>
                        <form action="{{ route('payments.destroy', $payment) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="dropdown-item text-danger btn-delete">
                                <i class="bi bi-trash me-2"></i>
                                Delete
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="8" class="text-center text-muted py-4">
            <i class="fas fa-receipt text-4xl mb-2 d-block opacity-50"></i>
            No payments found
        </td>
    </tr>
@endforelse
