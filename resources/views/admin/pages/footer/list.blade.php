@forelse($footers as $index => $footer)
    <tr>
        <td>{{ $index + 1 }}</td>
        <td><strong>{{ $footer->title }}</strong></td>
        <td>{{ $footer->slug }}</td>
        <td style="max-width:250px">
            {{ Str::limit($footer->description, 80) }}
        </td>
        <td>
            @if ($footer->links)
                <ul class="list-unstyled mb-0">
                    @foreach ($footer->links as $link)
                        <li class="mb-1">
                            {{ $link['title'] ?? 'Link' }}
                        </li>
                    @endforeach
                </ul>
            @else
                —
            @endif
        </td>
        <td>
            @if ($footer->status)
                <span class="badge bg-success">Active</span>
            @else
                <span class="badge bg-danger">Inactive</span>
            @endif
        </td>
        <td class="text-center">
            <div class="dropdown">
                <button class="btn btn-sm btn-light border" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-three-dots-vertical"></i>
                </button>

                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li>
                        <a class="dropdown-item" href="{{ route('footers.edit', $footer) }}">
                            <i class="bi bi-pencil-square me-2 text-warning"></i>
                            Edit
                        </a>
                    </li>
                    <li>
                        <form action="{{ route('footers.destroy', $footer) }}" method="POST">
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
        <td colspan="7" class="text-center text-muted">
            No footer sections found
        </td>
    </tr>
@endforelse
