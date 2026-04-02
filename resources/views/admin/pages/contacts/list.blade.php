@forelse($contacts as $index => $contact)
<tr>
    <td>{{ $contacts->firstItem() + $index }}</td>
    <td><strong>{{ $contact->name }}</strong></td>
    <td><a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></td>
    <td>{{ $contact->phone ?? '-' }}</td>
    <td>{{ $contact->subject ?? 'General Inquiry' }}</td>
    <td>
        @if($contact->is_read)
            <span class="badge bg-success">Read</span>
        @else
            <span class="badge bg-warning text-dark">Unread</span>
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
                        <form action="{{ route('admin.contacts.restore', $contact->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="dropdown-item text-success">
                                <i class="fas fa-rotate-left me-2"></i>Recover
                            </button>
                        </form>
                    </li>
                    <li>
                        <form action="{{ route('admin.contacts.force-delete', $contact->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="dropdown-item text-danger delete-btn" data-title="Permanent Delete?" data-text="This action cannot be undone. The message will be permanently deleted.">
                                <i class="fas fa-trash me-2"></i>Delete Permanently
                            </button>
                        </form>
                    </li>
                @else
                    <li><a class="dropdown-item" href="{{ route('admin.contacts.show', $contact) }}"><i class="fas fa-eye me-2"></i>View</a></li>
                    <li>
                        <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                        <button type="submit" class="dropdown-item text-danger delete-btn" data-title="Delete Message?" data-text="Are you sure you want to delete this message?">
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
    <td colspan="7" class="text-center text-muted py-4">{{ !empty($showDeleted) ? 'No deleted messages found' : 'No messages found' }}</td>
</tr>
@endforelse
