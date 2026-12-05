@extends('layouts.app')

@section('title', 'Dashboard - Document Request System')
@section('body-class', 'dashboard-page')

@section('content')
    <main class="container">
        @if (session('success'))
            <div class="success" role="status">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="error request-errors" role="alert">
                <strong>Please fix the following before submitting:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (auth()->user()->isStudent())
            @php
                $total = $requests->count();
                $pending = $requests->where('status', 'pending')->count();
                $approved = $requests->where('status', 'approved')->count();
                $rejected = $requests->where('status', 'rejected')->count();
            @endphp

            <header class="page-header">
                <div>
                    <h1 class="page-title">My Document Requests</h1>
                    <p class="page-subtitle">Send a new request and see how it is going.</p>
                </div>
            </header>

            <section class="stats-grid" aria-label="Request summary">
                <div class="stat-card">
                    <div class="stat-label">
                        <span class="stat-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path>
                                <path d="M14 2v4a2 2 0 0 0 2 2h4"></path>
                                <path d="M10 9H8"></path>
                                <path d="M16 13H8"></path>
                                <path d="M16 17H8"></path>
                            </svg>
                        </span>
                        Total Requests
                    </div>
                    <div class="stat-value">{{ $total }}</div>
                </div>
                <div class="stat-card tone-pending">
                    <div class="stat-label">
                        <span class="stat-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="M12 6v6l4 2"></path>
                            </svg>
                        </span>
                        Pending
                    </div>
                    <div class="stat-value">{{ $pending }}</div>
                </div>
                <div class="stat-card tone-approved">
                    <div class="stat-label">
                        <span class="stat-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="m9 12 2 2 4-4"></path>
                            </svg>
                        </span>
                        Approved
                    </div>
                    <div class="stat-value">{{ $approved }}</div>
                </div>
                <div class="stat-card tone-rejected">
                    <div class="stat-label">
                        <span class="stat-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="m15 9-6 6"></path>
                                <path d="m9 9 6 6"></path>
                            </svg>
                        </span>
                        Rejected
                    </div>
                    <div class="stat-value">{{ $rejected }}</div>
                </div>
            </section>

            @include('partials.student-dashboard')
        @elseif (auth()->user()->isAdministrator())
            @php
                $total = $requests->count();
                $pending = $requests->where('status', 'pending')->count();
                $approved = $requests->where('status', 'approved')->count();
                $rejected = $requests->where('status', 'rejected')->count();
            @endphp

            <header class="page-header">
                <div>
                    <h1 class="page-title">Review Requests</h1>
                    <p class="page-subtitle">Review submitted requests and manage their current status.</p>
                </div>
            </header>

            <section class="stats-grid" aria-label="Request summary">
                <div class="stat-card">
                    <div class="stat-label">
                        <span class="stat-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path>
                                <path d="M14 2v4a2 2 0 0 0 2 2h4"></path>
                                <path d="M10 9H8"></path>
                                <path d="M16 13H8"></path>
                                <path d="M16 17H8"></path>
                            </svg>
                        </span>
                        All Records
                    </div>
                    <div class="stat-value">{{ $total }}</div>
                </div>
                <div class="stat-card tone-pending">
                    <div class="stat-label">
                        <span class="stat-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="M12 6v6l4 2"></path>
                            </svg>
                        </span>
                        Awaiting Review
                    </div>
                    <div class="stat-value">{{ $pending }}</div>
                </div>
                <div class="stat-card tone-approved">
                    <div class="stat-label">
                        <span class="stat-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="m9 12 2 2 4-4"></path>
                            </svg>
                        </span>
                        Approved
                    </div>
                    <div class="stat-value">{{ $approved }}</div>
                </div>
                <div class="stat-card tone-rejected">
                    <div class="stat-label">
                        <span class="stat-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="m15 9-6 6"></path>
                                <path d="m9 9 6 6"></path>
                            </svg>
                        </span>
                        Rejected
                    </div>
                    <div class="stat-value">{{ $rejected }}</div>
                </div>
            </section>

            @include('partials.administrator-dashboard')
        @endif
    </main>
@endsection
