@forelse($heroes as $index => $hero)
<tr>
    <td>{{ $index + 1 }}</td>
    <td>
        @if($hero->image)
            <img src="{{ Storage::url($hero->image) }}" width="60" class="rounded">
        @else
            <span class="text-muted">No image</span>
        @endif
    </td>
    <td><strong>{{ $hero->title }}</strong></td>
    <td>{{ $hero->subtitle ?? '-' }}</td>
    <td>
        @if($hero->status)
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
                        <form action="{{ route('admin.hero.restore', $hero->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="dropdown-item text-success">
                                <i class="fas fa-rotate-left me-2"></i>Recover
                            </button>
                        </form>
                    </li>
                    <li>
                        <form action="{{ route('admin.hero.force-delete', $hero->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="dropdown-item text-danger delete-btn" data-title="Permanent Delete?" data-text="This action cannot be undone. The hero section will be permanently deleted.">
                                <i class="fas fa-trash me-2"></i>Delete Permanently
                            </button>
                        </form>
                    </li>
                @else
                    <li><a class="dropdown-item" href="{{ route('admin.hero.edit', $hero) }}"><i class="fas fa-edit me-2"></i>Edit</a></li>
                    <li>
                        <form action="{{ route('admin.hero.destroy', $hero) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="dropdown-item text-danger delete-btn" data-title="Delete Banner?" data-text="Are you sure you want to delete this banner?">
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
    <td colspan="6" class="text-center text-muted py-4">{{ !empty($showDeleted) ? 'No deleted hero sections found' : 'No hero sections found' }}</td>
</tr>
@endforelse
