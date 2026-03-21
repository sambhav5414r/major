@forelse($contacts as $index => $contact)
    <tr>
        <td>{{ $contacts->firstItem() + $index }}</td>

        <td><strong>{{ $contact->name }}</strong></td>
        <td>
            <a href="mailto:{{ $contact->email }}" class="text-decoration-none">
                {{ $contact->email }}
            </a>
        </td>
        <td>
            <a href="tel:{{ $contact->phone }}" class="text-decoration-none">
                {{ $contact->phone }}
            </a>
        </td>
        <td>{{ $contact->subject ?? 'General Inquiry' }}</td>
        <td>{{ $contact->created_at->format('M d, Y H:i') }}</td>

        <td>
            @if ($contact->is_read)
                <span class="badge bg-success">Read</span>
            @else
                <span class="badge bg-warning text-dark">Unread</span>
            @endif
        </td>

        <td class="text-center">
            <div class="dropdown">
                <button class="btn btn-sm btn-light border" data-bs-toggle="dropdown">
                    <i class="bi bi-three-dots-vertical"></i>
                </button>

                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li>
                        <a class="dropdown-item" href="{{ route('contacts.show', $contact) }}">
                            <i class="bi bi-eye me-2 text-info"></i>
                            View
                        </a>
                    </li>
                    <li>
                        <form action="{{ route('contacts.destroy', $contact) }}" method="POST" class="d-inline">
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
        <td colspan="8" class="text-center text-muted py-4">
            No contact messages found
        </td>
    </tr>
@endforelse

