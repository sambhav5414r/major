@forelse($payments as $index => $payment)
<tr>
    <td>{{ $index + 1 }}</td>
    <td><code class="small">{{ Str::limit($payment->razorpay_order_id, 15) }}</code></td>
    <td>
        <div><strong>{{ $payment->name ?? 'N/A' }}</strong></div>
        <small class="text-muted">{{ $payment->email ?? '' }}</small>
    </td>
    <td><strong class="text-success">₹{{ number_format($payment->amount, 2) }}</strong></td>
    <td>
        @if($payment->status == 'completed')
            <span class="badge bg-success">Completed</span>
        @elseif($payment->status == 'pending')
            <span class="badge bg-warning text-dark">Pending</span>
        @elseif($payment->status == 'failed')
            <span class="badge bg-danger">Failed</span>
        @else
            <span class="badge bg-info">Refunded</span>
        @endif
    </td>
    <td>{{ $payment->created_at->format('d M Y') }}</td>
    <td>
        <div class="dropdown">
            <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="fas fa-ellipsis-v"></i>
            </button>
            <ul class="dropdown-menu">
                @if(!empty($showDeleted))
                    <li>
                        <form action="{{ route('admin.payments.restore', $payment->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="dropdown-item text-success">
                                <i class="fas fa-rotate-left me-2"></i>Recover
                            </button>
                        </form>
                    </li>
                @else
                    <li><a class="dropdown-item" href="{{ route('admin.payments.show', $payment) }}"><i class="fas fa-eye me-2"></i>View</a></li>
                    <li>
                        <form action="{{ route('admin.payments.destroy', $payment) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                        <button type="submit" class="dropdown-item text-danger delete-btn" data-title="Delete Payment?" data-text="Are you sure you want to delete this payment record?">
                            <i class="fas fa-trash me-2"></i>Delete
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
    <td colspan="7" class="text-center text-muted py-4">{{ !empty($showDeleted) ? 'No deleted payments found' : 'No payments found' }}</td>
</tr>
@endforelse
