@php
    $pendingRequests = $requests->where('status', 'pending');
@endphp

<section class="card">
    <div class="card-head">
        <div>
            <h2 class="card-title">Pending Requests</h2>
            <p class="card-subtitle">Review submitted requests and record an outcome.</p>
        </div>
        <span class="count-badge tone-pending">{{ $pendingRequests->count() }} pending</span>
    </div>

    <div class="tab-header">
        <button class="tab-btn active" data-tab="pending-requests" type="button">Pending <span class="tab-count">{{ $pendingRequests->count() }}</span></button>
        <button class="tab-btn" data-tab="all-requests" type="button">All Requests <span class="tab-count">{{ $requests->count() }}</span></button>
    </div>

    <div class="tab-content">
        <div id="pending-requests" class="tab-pane active">
            @if ($pendingRequests->isEmpty())
                <div class="empty-state">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                    <p>No pending requests</p>
                    <span>New requests that require review will appear here.</span>
                </div>
            @else
                <div class="table-wrap admin-table-wrap">
                    <table class="admin-requests-table pending-requests-table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Requester</th>
                                <th>Request type</th>
                                <th>Qty</th>
                                <th>Status</th>
                                <th class="th-action">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pendingRequests as $documentRequest)
                                <tr>
                                    <td class="row-id">{{ $documentRequest->id }}</td>
                                    <td>
                                        <div class="cell-primary">{{ $documentRequest->requester_name }}</div>
                                        <div class="cell-sub">{{ $documentRequest->requester_email }}</div>
                                    </td>
                                    <td class="cell-primary">{{ $documentRequest->item_name }}</td>
                                    <td class="cell-num">{{ $documentRequest->quantity }}</td>
                                    <td><span class="status {{ $documentRequest->status }}">{{ $documentRequest->status }}</span></td>
                                    <td class="cell-actions">
                                        <a href="{{ route('document-requests.show', $documentRequest) }}" class="button button-secondary action-btn">View</a>
                                        @can('updateStatus', $documentRequest)
                                            <form action="{{ route('document-requests.update-status', $documentRequest) }}" method="POST" class="status-form">
                                                @csrf
                                                @method('PATCH')
                                                @include('partials.status-select', ['selectedStatus' => $documentRequest->status, 'requestId' => $documentRequest->id, 'confirmOnChange' => true])
                                            </form>
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div id="all-requests" class="tab-pane">
            @if ($requests->isEmpty())
                <div class="empty-state">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                    </svg>
                    <p>No requests yet</p>
                    <span>Submitted requests will appear here.</span>
                </div>
            @else
                <div class="table-wrap admin-table-wrap">
                    <table class="admin-requests-table all-requests-table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Requester</th>
                                <th>Request type</th>
                                <th>Qty</th>
                                <th>Status</th>
                                <th>Date Sent</th>
                                <th>Last Changed</th>
                                <th class="th-action">Action</th>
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
                                    <td><span class="status {{ $documentRequest->status }}">{{ $documentRequest->status }}</span></td>
                                    <td class="timestamp-col">{{ $documentRequest->created_at->format('M d, Y H:i:s') }}</td>
                                    <td class="timestamp-col">{{ $documentRequest->updated_at->format('M d, Y H:i:s') }}</td>
                                    <td class="cell-actions">
                                        <a href="{{ route('document-requests.show', $documentRequest) }}" class="button button-secondary action-btn">View</a>
                                        @can('updateStatus', $documentRequest)
                                            <form action="{{ route('document-requests.update-status', $documentRequest) }}" method="POST" class="status-form">
                                                @csrf
                                                @method('PATCH')
                                                @include('partials.status-select', ['selectedStatus' => $documentRequest->status, 'requestId' => $documentRequest->id, 'confirmOnChange' => true])
                                            </form>
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</section>
