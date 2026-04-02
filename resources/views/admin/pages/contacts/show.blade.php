<x-admin-layout title="Contact Message Detail">

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">
                        Message from {{ $contact->name }}
                        <span class="badge bg-success ms-2">Read</span>
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.contacts.index') }}" class="btn btn-sm btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i>
                            Back to List
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="info-box bg-light">
                                <h5 class="info-box-title mb-3">Contact Information</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>Name:</strong></td>
                                        <td>{{ $contact->name }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Email:</strong></td>
                                        <td><a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Phone:</strong></td>
                                        <td><a href="tel:{{ $contact->phone }}">{{ $contact->phone }}</a></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Subject:</strong></td>
                                        <td>{{ $contact->subject ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Date:</strong></td>
                                        <td>{{ $contact->created_at->format('M d, Y H:i') }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box bg-light">
                                <h5 class="info-box-title mb-3">Technical Info</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>IP Address:</strong></td>
                                        <td>{{ $contact->ip_address ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>User Agent:</strong></td>
                                        <td>
                                            <small class="text-muted">{{ Str::limit($contact->user_agent ?? 'N/A', 100) }}</small>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="card card-primary card-outline">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Message</h5>
                                </div>
                                <div class="card-body p-4">
                                    <p class="lead text-dark">{{ $contact->message }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-admin-layout>

