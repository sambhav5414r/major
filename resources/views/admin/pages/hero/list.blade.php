@forelse($heroes as $index => $hero)
    <tr>
        <td>{{ $index + 1 }}</td>
        <td>
            @if ($hero->image)
                <img src="{{ Storage::url($hero->image) }}" width="200" class="rounded shadow-sm">
            @else
                —
            @endif
        </td>
        <td><strong>{{ $hero->title }}</strong></td>
        <td>{{ $hero->subtitle ?? '-' }}</td>
        <td style="max-width:250px">{{ Str::limit($hero->description, 80) }}</td>
        <td><span>{{ $hero->gradient_class }}</span></td>
        <td>
            @if ($hero->links)
                <ul class="list-unstyled mb-0">
                    @foreach ($hero->links as $link)
                        <li class="mb-1">
                            <span>{{ $link['title'] ?? 'Button' }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                —
            @endif
        </td>
        <td>
            @if ($hero->status)
                <span class="badge bg-success">Active</span>
            @else
                <span class="badge bg-danger">Inactive</span>
            @endif
        </td>
        <td>{{ $hero->position ?? '-' }}</td>
        <td class="text-center">
            <div class="dropdown">
                <button class="btn btn-sm btn-light border" type="button" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <i class="bi bi-three-dots-vertical"></i>
                </button>

                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li>
                        <a class="dropdown-item" href="{{ route('hero.edit', $hero) }}">
                            <i class="bi bi-pencil-square me-2 text-warning"></i>
                            Edit
                        </a>
                    </li>

                    <li>
                        <form action="{{ route('hero.destroy', $hero) }}" method="POST">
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
        <td colspan="10" class="text-center text-muted">No hero sections found</td>
    </tr>
@endforelse
