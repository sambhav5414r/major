@forelse($items as $index => $item)
<tr>
    <td>{{ $index + 1 }}</td>
    <td>{{ $item->title }}</td>
    <td>{{ $item->sort_order }}</td>
    <td>{{ $item->class ?: '-' }}</td>
    <td>{{ $item->url ?: '-' }}</td>
    <td>
        @if($item->is_active)
            <span class="badge text-bg-success">Active</span>
        @else
            <span class="badge text-bg-danger">Inactive</span>
        @endif
    </td>

    <td>
        @if(!empty($showDeleted))
            <form action="{{ route('menu-items.menus.items.restore', [$menu->id, $item->id]) }}"
                  method="POST" class="d-inline">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-sm btn-success">
                    Recover
                </button>
            </form>
        @else
            <a href="{{ route('menu-items.menus.items.edit', [$menu, $item]) }}"
               class="btn btn-sm btn-warning">Edit</a>

            <form action="{{ route('menu-items.menus.items.destroy', [$menu, $item]) }}"
                  method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="btn btn-sm btn-danger btn-delete">
                    Delete
                </button>
            </form>
        @endif
    </td>
</tr>
@empty
<tr>
    <td colspan="7" class="text-center text-muted">
        {{ !empty($showDeleted) ? 'No deleted menu items found.' : 'No menu items found.' }}
    </td>
</tr>
@endforelse
