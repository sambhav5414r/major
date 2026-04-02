@forelse($footers as $index => $footer)
<tr>
    <td>{{ $index + 1 }}</td>
    <td><strong>{{ $footer->title }}</strong></td>
    <td>{{ $footer->slug ?? '-' }}</td>
    <td>
        @if($footer->status)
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
                        <form action="{{ route('admin.footers.restore', $footer->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="dropdown-item text-success">
                                <i class="fas fa-rotate-left me-2"></i>Recover
                            </button>
                        </form>
                    </li>
                    <li>
                        <form action="{{ route('admin.footers.force-delete', $footer->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="dropdown-item text-danger delete-btn" data-title="Permanent Delete?" data-text="This action cannot be undone. The footer will be permanently deleted.">
                                <i class="fas fa-trash me-2"></i>Delete Permanently
                            </button>
                        </form>
                    </li>
                @else
                    <li><a class="dropdown-item" href="{{ route('admin.footers.edit', $footer) }}"><i class="fas fa-edit me-2"></i>Edit</a></li>
                    <li>
                        <form action="{{ route('admin.footers.destroy', $footer) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="dropdown-item text-danger delete-btn" data-title="Delete Footer?" data-text="Are you sure you want to delete this footer?">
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
    <td colspan="5" class="text-center text-muted py-4">{{ !empty($showDeleted) ? 'No deleted footers found' : 'No footers found' }}</td>
</tr>
@endforelse
