@forelse($menus as $index => $menu)
<tr class="align-middle">
    <td>{{ $index + 1 }}</td>
    <td><strong>{{ $menu->title }}</strong></td>

    <td>
        @if($menu->url)
            <a href="{{ $menu->url }}" target="_blank">{{ $menu->url }}</a>
        @else
            -
        @endif
    </td>

    <td>{{ $menu->class ?? '-' }}</td>

    <td>
        <span class="badge text-bg-secondary">{{ $menu->sort_order }}</span>
    </td>

    <td>
        @if($menu->is_active)
            <span class="badge text-bg-success">Active</span>
        @else
            <span class="badge text-bg-danger">Inactive</span>
        @endif
    </td>

    <td class="text-center">
       <div class="dropdown">
        <button class="btn btn-sm btn-light border"
            type="button"
            data-bs-toggle="dropdown"
            aria-expanded="false">
            <i class="bi bi-three-dots-vertical"></i>
        </button>

        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
            <li>
                <a class="dropdown-item"
                    href="{{ route('menu-items.menus.items.index', $menu) }}">
                    <i class="bi bi-list-ul me-2 text-info"></i>
                    Manage Items
                </a>
            </li>

            <li><hr class="dropdown-divider"></li>

            <li>
                <a class="dropdown-item"
                    href="{{ route('menus.edit', $menu) }}?status={{ request('status') }}&search={{ request('search') }}">
                    <i class="bi bi-pencil-square me-2 text-warning"></i>
                    Edit Menu
                </a>
            </li>

            <li>
                <form action="{{ route('menus.destroy', $menu) }}"
                method="POST"
                class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="dropdown-item text-danger btn-delete">
                        <i class="bi bi-trash me-2"></i>
                        Delete Menu
                    </button>
                </form>
            </li>
        </ul>
     </div>
    </td>
</tr>
@empty
<tr>
    <td colspan="7" class="text-center text-muted">No menus found.</td>
</tr>
@endforelse
