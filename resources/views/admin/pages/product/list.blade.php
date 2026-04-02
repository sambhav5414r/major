@forelse($products as $index => $product)
<tr>
    <td>{{ $index + 1 }}</td>
    <td>
        @php
            $productImage = null;

            if (!empty($product->image)) {
                $productImage = str_starts_with($product->image, 'products/') && Storage::disk('public')->exists($product->image)
                    ? Storage::url($product->image)
                    : asset('assets/images/' . basename($product->image));
            }
        @endphp
        @if($productImage)
            <img src="{{ $productImage }}" width="50" class="rounded" alt="{{ $product->title }}">
        @else
            <span class="text-muted">No image</span>
        @endif
    </td>
    <td><strong>{{ $product->title }}</strong></td>
    <td>{{ $product->price ? '₹' . number_format($product->price, 2) : '-' }}</td>
    <td>
        @if($product->status === 'active')
            <span class="badge bg-success">Active</span>
        @else
            <span class="badge bg-secondary">Inactive</span>
        @endif
    </td>
    <td>
        <div class="dropdown">
            <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="fas fa-ellipsis-v"></i>
            </button>
            <ul class="dropdown-menu">
                @if(!empty($showDeleted))
                    <li>
                        <form action="{{ route('admin.products.restore', $product->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="dropdown-item text-success">
                                <i class="fas fa-rotate-left me-2"></i>Recover
                            </button>
                        </form>
                    </li>
                    <li>
                        <form action="{{ route('admin.products.force-delete', $product->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="dropdown-item text-danger delete-btn" data-title="Permanent Delete?" data-text="This action cannot be undone. The product will be permanently deleted.">
                                <i class="fas fa-trash me-2"></i>Delete Permanently
                            </button>
                        </form>
                    </li>
                @else
                    <li><a class="dropdown-item" href="{{ route('admin.products.edit', $product) }}"><i class="fas fa-edit me-2"></i>Edit</a></li>
                    <li>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="dropdown-item text-danger delete-btn" data-title="Delete Product?" data-text="Are you sure you want to delete this product?">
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
    <td colspan="6" class="text-center text-muted py-4">{{ !empty($showDeleted) ? 'No deleted products found' : 'No products found' }}</td>
</tr>
@endforelse
