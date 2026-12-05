<section class="card">
    <div class="card-head">
        <div>
            <h2 class="card-title">Waiting for Your Decision</h2>
            <p class="card-subtitle">Approve or reject the requests students have sent.</p>
        </div>
        <span class="count-badge tone-pending">{{ $requests->where('status', 'pending')->count() }} to review</span>
    </div>

    @if ($requests->where('status', 'pending')->isEmpty())
        <div class="empty-state">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
            <p>Nothing to review right now.</p>
            <span>New requests will show up here on their own.</span>
        </div>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Student</th>
                        <th>Document</th>
                        <th>Copies</th>
                        <th>Purpose</th>
                        <th>Status</th>
                        <th class="th-action">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($requests as $documentRequest)
                        @if ($documentRequest->status === 'pending')
                            <tr>
                                <td class="row-id">{{ $documentRequest->id }}</td>
                                <td>
                                    <div class="cell-primary">{{ $documentRequest->requester_name }}</div>
                                    <div class="cell-sub">{{ $documentRequest->requester_email }}</div>
                                </td>
                                <td class="cell-primary">{{ $documentRequest->item_name }}</td>
                                <td class="cell-num">{{ $documentRequest->quantity }}</td>
                                <td class="cell-muted cell-purpose">{{ $documentRequest->purpose }}</td>
                                <td><span class="status {{ $documentRequest->status }}">{{ $documentRequest->status }}</span></td>
                                <td class="cell-actions">
                                    <a href="{{ route('document-requests.show', $documentRequest) }}" class="button button-secondary action-btn">View</a>
                                    @can('updateStatus', $documentRequest)
                                        <form action="{{ route('document-requests.update-status', $documentRequest) }}" method="POST" class="status-form">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" class="status-select" aria-label="Change the status for request {{ $documentRequest->id }}">
                                                <option value="approved">Approve</option>
                                                <option value="rejected">Reject</option>
                                            </select>
                                            <button type="submit" class="button action-btn">Save</button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>

<section class="card">
    <div class="card-head">
        <div>
            <h2 class="card-title">All Requests</h2>
            <p class="card-subtitle">Every request, when it was sent, and when it was last changed.</p>
        </div>
        <span class="count-badge">{{ $requests->count() }} total</span>
    </div>

    @if ($requests->isEmpty())
        <div class="empty-state">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                <polyline points="14 2 14 8 20 8"></polyline>
            </svg>
            <p>No requests yet.</p>
            <span>Requests will show up here once students send them.</span>
        </div>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Student</th>
                        <th>Document</th>
                        <th>Copies</th>
                        <th>Purpose</th>
                        <th>Status</th>
                        <th>Date Sent</th>
                        <th>Last Changed</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($requests as $documentRequest)
                        <tr>
                            <td class="row-id">{{ $documentRequest->id }}</td>
                            <td>
                                <div class="cell-primary">{{ $documentRequest->requester_name }}</div>
                                <div class="cell-sub">{{ $documentRequest->requester_email }}</div>
                            </td>
                            <td class="cell-primary">{{ $documentRequest->item_name }}</td>
                            <td class="cell-num">{{ $documentRequest->quantity }}</td>
                            <td class="cell-muted cell-purpose">{{ $documentRequest->purpose }}</td>
                            <td><span class="status {{ $documentRequest->status }}">{{ $documentRequest->status }}</span></td>
                            <td class="timestamp-col">{{ $documentRequest->created_at->format('M d, Y H:i:s') }}</td>
                            <td class="timestamp-col">{{ $documentRequest->updated_at->format('M d, Y H:i:s') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
