@extends('admin.layouts.app')

@section('title', 'Users & Inquiries')
@section('page_title', 'Users (Newsletter & Contact Records)')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h2 class="h4 fw-bold mb-1">Users &amp; Inquiries</h2>
            <p class="text-muted small mb-0">Manage newsletter subscribers and contact inquiries.</p>
        </div>
    </div>

    <div class="admin-panel-card">
        <div class="card-body p-3">
            <div class="table-responsive">
                <table id="usersTable" class="table table-hover align-middle mb-0 w-100">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Type</th>
                            <th>Name &amp; Email</th>
                            <th>Subject / Message</th>
                            <th>Status</th>
                            <th>Received</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $record)
                            <tr id="userRow{{ $record->id }}">
                                <td class="small text-muted">{{ $record->id }}</td>
                                <td>
                                    @if ($record->type === 'newsletter')
                                        <span class="badge bg-info-subtle text-info rounded-pill px-3">Newsletter</span>
                                    @else
                                        <span class="badge bg-dark-subtle text-dark rounded-pill px-3">Contact</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold small">{{ $record->name ?: 'Subscriber' }}</div>
                                    <div class="text-muted" style="font-size: 12px;">{{ $record->email }}</div>
                                    @if ($record->phone)
                                        <div class="text-muted" style="font-size: 11.5px;">{{ $record->phone }}</div>
                                    @endif
                                </td>
                                <td class="small">
                                    @if ($record->subject)
                                        <div class="fw-semibold">{{ $record->subject }}</div>
                                    @endif
                                    <div class="text-muted text-truncate" style="max-width: 260px;">
                                        {{ $record->message ?: 'Newsletter subscription' }}
                                    </div>
                                </td>
                                <td class="status-cell">
                                    @if ($record->replied_at)
                                        <span class="badge bg-success-subtle text-success rounded-pill px-3">Replied</span>
                                    @elseif ($record->is_read)
                                        <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3">Read</span>
                                    @else
                                        <span class="badge bg-warning-subtle text-warning rounded-pill px-3">Unread</span>
                                    @endif
                                </td>
                                <td class="small text-muted">{{ $record->created_at?->format('M d, Y H:i') }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-dark view-user-btn"
                                            data-id="{{ $record->id }}"
                                            data-url="{{ route('admin.users.show', $record) }}"
                                            title="View"
                                        >
                                            <i class="bi bi-eye"></i>
                                        </button>

                                        @if (! $record->is_read)
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-secondary mark-read-btn"
                                                data-id="{{ $record->id }}"
                                                data-url="{{ route('admin.users.mark-read', $record) }}"
                                                title="Mark as Read"
                                            >
                                                <i class="bi bi-check2"></i>
                                            </button>
                                        @endif

                                        <button
                                            type="button"
                                            class="btn btn-sm btn-primary reply-user-btn"
                                            data-id="{{ $record->id }}"
                                            data-email="{{ $record->email }}"
                                            data-name="{{ $record->name ?: $record->email }}"
                                            data-url="{{ route('admin.users.reply', $record) }}"
                                            title="Reply"
                                        >
                                            <i class="bi bi-reply"></i>
                                        </button>

                                        <button
                                            type="button"
                                            class="btn btn-sm btn-danger"
                                            onclick="confirmDelete({{ $record->id }}, '{{ route('admin.users.destroy', $record) }}')"
                                            title="Delete"
                                        >
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- View Record Modal -->
    <div class="modal fade" id="viewUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold">Record Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-2"><span class="text-muted small">Type:</span> <span id="viewType" class="fw-semibold small text-uppercase"></span></div>
                    <div class="mb-2"><span class="text-muted small">Name:</span> <span id="viewName" class="fw-semibold small"></span></div>
                    <div class="mb-2"><span class="text-muted small">Email:</span> <span id="viewEmail" class="fw-semibold small"></span></div>
                    <div class="mb-2"><span class="text-muted small">Phone:</span> <span id="viewPhone" class="small"></span></div>
                    <div class="mb-2"><span class="text-muted small">Subject:</span> <span id="viewSubject" class="small fw-semibold"></span></div>
                    <div class="mt-3">
                        <div class="text-muted small mb-1">Message:</div>
                        <div id="viewMessage" class="p-3 bg-light rounded-3 small"></div>
                    </div>
                    <div id="viewPreviousReplyWrap" class="mt-3 d-none">
                        <div class="text-muted small mb-1">Last Reply Sent:</div>
                        <div id="viewPreviousReply" class="p-3 bg-success-subtle text-success rounded-3 small"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Reply Modal -->
    <div class="modal fade" id="replyUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <form id="replyUserForm">
                    @csrf
                    <div class="modal-header border-bottom">
                        <h5 class="modal-title fw-bold">Send Email Reply</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="mb-3 small text-muted">
                            Replying to: <strong id="replyRecipientLabel" class="text-dark"></strong>
                        </div>
                        <div class="mb-0">
                            <label for="reply_message" class="form-label fw-semibold small">Reply Message <span class="text-danger">*</span></label>
                            <textarea id="reply_message" name="reply_message" rows="5" class="form-control" placeholder="Write your reply..." required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-top">
                        <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-n7-gold rounded-pill px-4" id="sendReplyBtn">Send Reply</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        let usersDataTable;

        $(function () {
            usersDataTable = $('#usersTable').DataTable({
                order: [[0, 'desc']],
                pageLength: 10
            });

            const csrfToken = $('meta[name="csrf-token"]').attr('content');
            const viewModal = new bootstrap.Modal(document.getElementById('viewUserModal'));
            const replyModal = new bootstrap.Modal(document.getElementById('replyUserModal'));
            let activeReplyUrl = null;
            let activeReplyId = null;

            $(document).on('click', '.view-user-btn', function () {
                const id = $(this).data('id');
                const url = $(this).data('url');

                $.getJSON(url, function (res) {
                    if (!res.success || !res.user) return;
                    const u = res.user;
                    $('#viewType').text(u.type || 'contact');
                    $('#viewName').text(u.name || 'Subscriber');
                    $('#viewEmail').text(u.email || '—');
                    $('#viewPhone').text(u.phone || '—');
                    $('#viewSubject').text(u.subject || '—');
                    $('#viewMessage').text(u.message || 'Newsletter subscription');

                    if (u.reply_message) {
                        $('#viewPreviousReply').text(u.reply_message);
                        $('#viewPreviousReplyWrap').removeClass('d-none');
                    } else {
                        $('#viewPreviousReplyWrap').addClass('d-none');
                    }

                    const $row = $('#userRow' + id);
                    if (!u.replied_at) {
                        $row.find('.status-cell').html('<span class="badge bg-secondary-subtle text-secondary rounded-pill px-3">Read</span>');
                    }
                    $row.find('.mark-read-btn').remove();
                    viewModal.show();
                });
            });

            $(document).on('click', '.mark-read-btn', function () {
                const $btn = $(this);
                const id = $btn.data('id');
                const url = $btn.data('url');

                $.post(url, { _token: csrfToken }, function (res) {
                    if (res.success) {
                        const $row = $('#userRow' + id);
                        $row.find('.status-cell').html('<span class="badge bg-secondary-subtle text-secondary rounded-pill px-3">Read</span>');
                        $btn.remove();
                    }
                });
            });

            $(document).on('click', '.reply-user-btn', function () {
                activeReplyId = $(this).data('id');
                activeReplyUrl = $(this).data('url');
                $('#replyRecipientLabel').text($(this).data('name') + ' (' + $(this).data('email') + ')');
                $('#reply_message').val('');
                replyModal.show();
            });

            $('#replyUserForm').on('submit', function (e) {
                e.preventDefault();
                if (!activeReplyUrl) return;

                const $btn = $('#sendReplyBtn');
                $btn.prop('disabled', true).text('Sending...');

                $.ajax({
                    url: activeReplyUrl,
                    type: 'POST',
                    data: {
                        _token: csrfToken,
                        reply_message: $('#reply_message').val()
                    },
                    success: function (res) {
                        replyModal.hide();
                        const $row = $('#userRow' + activeReplyId);
                        $row.find('.status-cell').html('<span class="badge bg-success-subtle text-success rounded-pill px-3">Replied</span>');
                        $row.find('.mark-read-btn').remove();
                        Swal.fire({
                            icon: 'success',
                            title: 'Sent!',
                            text: res.message || 'Reply email sent successfully.',
                            timer: 2500,
                            showConfirmButton: false
                        });
                    },
                    error: function (xhr) {
                        const msg = xhr.responseJSON?.message || 'Failed to send reply.';
                        Swal.fire({ icon: 'error', title: 'Error', text: msg });
                    },
                    complete: function () {
                        $btn.prop('disabled', false).text('Send Reply');
                    }
                });
            });
        });

        function confirmDelete(id, url) {
            const csrfToken = $('meta[name="csrf-token"]').attr('content');
            Swal.fire({
                title: 'Delete this record?',
                text: 'This action cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                confirmButtonText: 'Yes, delete'
            }).then(function (result) {
                if (!result.isConfirmed) return;

                $.ajax({
                    url: url,
                    type: 'DELETE',
                    data: { _token: csrfToken },
                    success: function (res) {
                        usersDataTable.row($('#userRow' + id)).remove().draw(false);
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: res.message || 'Record deleted successfully.',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    },
                    error: function () {
                        Swal.fire({ icon: 'error', title: 'Error', text: 'Could not delete record.' });
                    }
                });
            });
        }
    </script>
@endpush

