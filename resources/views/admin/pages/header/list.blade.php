@forelse($headers as $index => $header)
    <tr>
        <td>{{ $index + 1 }}</td>

        <td>
            @if ($header->image)
                <img src="{{ Storage::url($header->image) }}" width="120" class="rounded shadow-sm">
            @else
                —
            @endif
        </td>

        <td><strong>{{ $header->title }}</strong></td>
        <td>{{ $header->sub_title }}</td>
        <td><span>{{ $header->slug }}</span></td>
        <td style="max-width:250px">
            {{ Str::limit($header->description, 80) }}
        </td>

        <td>
            @if ($header->status)
                <span class="badge bg-success">Active</span>
            @else
                <span class="badge bg-danger">Inactive</span>
            @endif
        </td>

        <td class="text-center">
            <div class="dropdown">
                <button class="btn btn-sm btn-light border" data-bs-toggle="dropdown">
                    <i class="bi bi-three-dots-vertical"></i>
                </button>

                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li>
                        <a class="dropdown-item" href="{{ route('headers.edit', $header) }}">
                            <i class="bi bi-pencil-square me-2 text-warning"></i>
                            Edit
                        </a>
                    </li>
                    <li>
                        <form action="{{ route('headers.destroy', $header) }}" method="POST">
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
        <td colspan="8" class="text-center text-muted">
            No header sections found
        </td>
    </tr>
@endforelse
