@extends('layouts.app')

@section('title', 'Request #' . $documentRequest->id . ' - Document Request System')
@section('body-class', 'dashboard-page')

@section('content')
    <main class="container">
        <a href="{{ route('dashboard') }}" class="back-link">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            Back to dashboard
        </a>

        <header class="page-header">
            <h1 class="page-title">Request Details</h1>
        </header>

        <section class="card">
            <div class="card-head detail-head">
                <div>
                    <p class="detail-eyebrow">Request #{{ $documentRequest->id }}</p>
                    <h2 class="card-title">{{ $documentRequest->item_name }}</h2>
                    <p class="card-subtitle">Sent on {{ $documentRequest->created_at->format('F d, Y \a\t h:i A') }}</p>
                </div>
                <span class="status {{ $documentRequest->status }}">{{ $documentRequest->status }}</span>
            </div>

            <div class="detail-grid">
                <div class="detail-item">
                    <span class="detail-label">Asked by</span>
                    <span class="detail-value">{{ $documentRequest->requester_name }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Email</span>
                    <span class="detail-value">{{ $documentRequest->requester_email }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Quantity</span>
                    <span class="detail-value">{{ $documentRequest->quantity }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Last changed</span>
                    <span class="detail-value">{{ $documentRequest->updated_at->format('M d, Y H:i:s') }}</span>
                </div>
            </div>

            <div class="detail-purpose">
                <span class="detail-label">Purpose</span>
                <p>{{ $documentRequest->purpose }}</p>
            </div>

            @can('updateStatus', $documentRequest)
                <div class="detail-admin">
                    <div class="detail-admin-head">
                        <span class="detail-label">Change the status</span>
                    </div>
                    <div class="detail-admin-actions">
                        <div class="status-form detail-form">
                            @csrf
                            @method('PATCH')
                            @include('partials.status-select', ['selectedStatus' => $documentRequest->status, 'requestId' => $documentRequest->id])
                        </div>
                        <form action="{{ route('document-requests.destroy', $documentRequest) }}" method="POST" class="delete-form detail-form" data-request-id="{{ $documentRequest->id }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="button action-btn button-delete">Remove</button>
                        </form>
                        <form action="{{ route('document-requests.update-status', $documentRequest) }}" method="POST" class="status-form detail-form">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="button action-btn">Save</button>
                        </form>
                    </div>
                </div>
            @endcan
        </section>
    </main>
@endsection
