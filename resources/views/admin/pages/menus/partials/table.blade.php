@forelse($menus as $index => $menu)
<tr>
    <td>{{ $index + 1 }}</td>
    <td><strong>{{ $menu->title }}</strong></td>
    <td>
        @if($menu->url)
            <a href="{{ $menu->url }}" target="_blank" class="text-decoration-none">{{ Str::limit($menu->url, 30) }}</a>
        @else
            <span class="text-muted">-</span>
        @endif
    </td>
    <td>{{ $menu->sort_order ?? 0 }}</td>
    <td>
        @if($menu->is_active)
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
                        <form action="{{ route('admin.menus.restore', $menu->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="dropdown-item text-success">
                                <i class="fas fa-rotate-left me-2"></i>Recover
                            </button>
                        </form>
                    </li>
                    <li>
                        <form action="{{ route('admin.menus.force-delete', $menu->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="dropdown-item text-danger delete-btn" data-title="Permanent Delete?" data-text="This action cannot be undone. The menu will be permanently deleted.">
                                <i class="fas fa-trash me-2"></i>Delete Permanently
                            </button>
                        </form>
                    </li>
                @else
                    <li><a class="dropdown-item" href="{{ route('admin.menus.edit', $menu) }}"><i class="fas fa-edit me-2"></i>Edit</a></li>
                    <li>
                        <form action="{{ route('admin.menus.destroy', $menu) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="dropdown-item text-danger delete-btn" data-title="Delete Menu?" data-text="Are you sure you want to delete this menu?">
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
    <td colspan="6" class="text-center text-muted py-4">{{ !empty($showDeleted) ? 'No deleted menus found' : 'No menus found' }}</td>
</tr>
@endforelse
