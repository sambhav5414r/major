@forelse($headers as $index => $header)
<tr>
    <td>{{ $index + 1 }}</td>
    <td>
        @if($header->image)
            <img src="{{ Storage::url($header->image) }}" width="60" class="rounded">
        @else
            <span class="text-muted">No image</span>
        @endif
    </td>
    <td><strong>{{ $header->title }}</strong></td>
    <td>{{ $header->slug ?? '-' }}</td>
    <td>
        @if($header->status)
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
                        <form action="{{ route('admin.headers.restore', $header->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="dropdown-item text-success">
                                <i class="fas fa-rotate-left me-2"></i>Recover
                            </button>
                        </form>
                    </li>
                    <li>
                        <form action="{{ route('admin.headers.force-delete', $header->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="dropdown-item text-danger delete-btn" data-title="Permanent Delete?" data-text="This action cannot be undone. The header will be permanently deleted.">
                                <i class="fas fa-trash me-2"></i>Delete Permanently
                            </button>
                        </form>
                    </li>
                @else
                    <li><a class="dropdown-item" href="{{ route('admin.headers.edit', $header) }}"><i class="fas fa-edit me-2"></i>Edit</a></li>
                    <li>
                        <form action="{{ route('admin.headers.destroy', $header) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="dropdown-item text-danger delete-btn" data-title="Delete Header?" data-text="Are you sure you want to delete this header?">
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
    <td colspan="6" class="text-center text-muted py-4">{{ !empty($showDeleted) ? 'No deleted headers found' : 'No headers found' }}</td>
</tr>
@endforelse
