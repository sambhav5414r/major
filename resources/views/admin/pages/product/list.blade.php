@forelse($products as $index => $product)
    <tr>
        <td>{{ $index + 1 }}</td>
        <td>
            @if ($product->image)
                <img src="{{ Storage::url($product->image) }}" width="120" class="rounded shadow-sm">
            @else
                —
            @endif
        </td>
        <td><strong>{{ $product->title }}</strong></td>

        <td>{{ Str::limit($product->description, 80) }}</td>
        <td>{{ $product->price ? '₹' . number_format($product->price, 2) : '—' }}</td>
        <td>
            <span class="badge {{ $product->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                {{ ucfirst($product->status) }}
            </span>
        </td>
        <td class="text-center">
            <div class="dropdown">
                <button class="btn btn-sm btn-light border" data-bs-toggle="dropdown">
                    <i class="bi bi-three-dots-vertical"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li>
                        <a class="dropdown-item" href="{{ route('products.edit', $product) }}">
                            <i class="bi bi-pencil-square me-2 text-warning"></i>
                            Edit
                        </a>
                    </li>
                    <li>
                        <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline">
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
        <td colspan="6" class="text-center text-muted">
            No products found
        </td>
    </tr>
@endforelse
