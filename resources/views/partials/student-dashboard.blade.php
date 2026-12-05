<section class="card">
    <div class="card-head">
        <div>
            <h2 class="card-title">Request a Document or Item</h2>
            <p class="card-subtitle">Request an academic document or borrow equipment for a student organization event.</p>
        </div>
    </div>

    <div class="tab-header">
        <button class="tab-btn active" data-tab="request-form" type="button">New Request</button>
        <button class="tab-btn" data-tab="my-requests" type="button">My Requests <span class="tab-count">{{ $requests->count() }}</span></button>
    </div>

    <div class="tab-content">
        <div id="request-form" class="tab-pane active">
            <form action="{{ route('document-requests.store') }}" method="POST" class="request-form">
                @csrf


                <div class="form-section-label">Your details</div>
                <div class="account-note">
                    <span><strong>Name:</strong> {{ auth()->user()->name }}</span>
                    <span><strong>Email:</strong> {{ auth()->user()->email }}</span>
                </div>

                <div class="form-section-label">What you need</div>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="item_name">Request type</label>
                        <div class="custom-select is-empty" id="docTypeSelect">
                            <input type="hidden" name="item_name" id="item_name" value="" required>
                            <button type="button" class="dropdown-control custom-select__control" aria-haspopup="listbox" aria-expanded="false" aria-labelledby="item_name">
                                <span class="custom-select__value">Choose a request type</span>
                                <svg class="custom-select__chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>
                            </button>

                            <div class="custom-select__menu" role="listbox" aria-label="Request type">
                                <div class="custom-select__group">
                                    <div class="custom-select__group-label">Equipment and Event Requests</div>
                                    <button type="button" class="custom-select__option" role="option" data-value="Equipment Borrowing Request" aria-selected="false"><span>Equipment Borrowing Request</span><svg class="custom-select__check" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg></button>
                                </div>
                                <div class="custom-select__group">
                                    <div class="custom-select__group-label">Academic Records</div>
                                    <button type="button" class="custom-select__option" role="option" data-value="Transcript of Records" aria-selected="false"><span>Transcript of Records</span><svg class="custom-select__check" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg></button>
                                    <button type="button" class="custom-select__option" role="option" data-value="Certificate of Enrollment" aria-selected="false"><span>Certificate of Enrollment</span><svg class="custom-select__check" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg></button>
                                    <button type="button" class="custom-select__option" role="option" data-value="Certificate of Registration" aria-selected="false"><span>Certificate of Registration</span><svg class="custom-select__check" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg></button>
                                    <button type="button" class="custom-select__option" role="option" data-value="Certificate of Grades" aria-selected="false"><span>Certificate of Grades</span><svg class="custom-select__check" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg></button>
                                    <button type="button" class="custom-select__option" role="option" data-value="Class Schedule" aria-selected="false"><span>Class Schedule</span><svg class="custom-select__check" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg></button>
                                    <button type="button" class="custom-select__option" role="option" data-value="Course Description" aria-selected="false"><span>Course Description</span><svg class="custom-select__check" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg></button>
                                    <button type="button" class="custom-select__option" role="option" data-value="Certificate of Good Standing" aria-selected="false"><span>Certificate of Good Standing</span><svg class="custom-select__check" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg></button>
                                </div>

                                <div class="custom-select__group">
                                    <div class="custom-select__group-label">Clearances</div>
                                    <button type="button" class="custom-select__option" role="option" data-value="Library Clearance" aria-selected="false"><span>Library Clearance</span><svg class="custom-select__check" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg></button>
                                    <button type="button" class="custom-select__option" role="option" data-value="Clinic Clearance" aria-selected="false"><span>Clinic Clearance</span><svg class="custom-select__check" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg></button>
                                    <button type="button" class="custom-select__option" role="option" data-value="Guidance Clearance" aria-selected="false"><span>Guidance Clearance</span><svg class="custom-select__check" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg></button>
                                    <button type="button" class="custom-select__option" role="option" data-value="Cashier Clearance" aria-selected="false"><span>Cashier Clearance</span><svg class="custom-select__check" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg></button>
                                    <button type="button" class="custom-select__option" role="option" data-value="Certificate of No Pending Obligations" aria-selected="false"><span>Certificate of No Pending Obligations</span><svg class="custom-select__check" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg></button>
                                </div>

                                <div class="custom-select__group">
                                    <div class="custom-select__group-label">Enrollment and Graduation</div>
                                    <button type="button" class="custom-select__option" role="option" data-value="Certificate of Graduation" aria-selected="false"><span>Certificate of Graduation</span><svg class="custom-select__check" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg></button>
                                    <button type="button" class="custom-select__option" role="option" data-value="Diploma" aria-selected="false"><span>Diploma</span><svg class="custom-select__check" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg></button>
                                    <button type="button" class="custom-select__option" role="option" data-value="Honorable Dismissal" aria-selected="false"><span>Honorable Dismissal</span><svg class="custom-select__check" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg></button>
                                    <button type="button" class="custom-select__option" role="option" data-value="Transfer Credentials" aria-selected="false"><span>Transfer Credentials</span><svg class="custom-select__check" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg></button>
                                </div>

                                <div class="custom-select__group">
                                    <div class="custom-select__group-label">Other Certifications</div>
                                    <button type="button" class="custom-select__option" role="option" data-value="Certificate of Good Moral Character" aria-selected="false"><span>Certificate of Good Moral Character</span><svg class="custom-select__check" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg></button>
                                    <button type="button" class="custom-select__option" role="option" data-value="Certificate of Scholarship" aria-selected="false"><span>Certificate of Scholarship</span><svg class="custom-select__check" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg></button>
                                    <button type="button" class="custom-select__option" role="option" data-value="Certificate of Internship" aria-selected="false"><span>Certificate of Internship</span><svg class="custom-select__check" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg></button>
                                    <button type="button" class="custom-select__option" role="option" data-value="Student Identification Card" aria-selected="false"><span>Student Identification Card</span><svg class="custom-select__check" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg></button>
                                    <button type="button" class="custom-select__option" role="option" data-value="Certificate of Employment" aria-selected="false"><span>Certificate of Employment</span><svg class="custom-select__check" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg></button>
                                </div>
                            </div>
                        </div>
                        <span class="custom-select__error">Please choose a request type first.</span>
                        <span class="field-hint">Pick a document or equipment borrowing request from the list.</span>
                    </div>
                    <div class="form-group">
                        <label for="quantity">Quantity</label>
                        <input type="number" id="quantity" name="quantity" min="1" value="1" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="purpose">Purpose</label>
                    <textarea id="purpose" name="purpose" rows="3" maxlength="2000" required placeholder="Why do you need this document?"></textarea>
                    <span class="field-hint">Up to 2,000 characters.</span>
                </div>

                <div class="form-actions">
                    <button type="submit" class="button button-submit"><span>Send Request</span><svg class="button-submit__icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></button>
                </div>
            </form>
        </div>

        <div id="my-requests" class="tab-pane">
            <div class="table-head">
                <h3 class="table-title">Requests I've Sent</h3>
            </div>

            @if ($requests->isEmpty())
                <div class="empty-state">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                    </svg>
                    <p>You haven't sent any requests yet.</p>
                    <span>Go to the New Request tab to send your first one.</span>
                </div>
            @else
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Request type</th>
                                <th>Quantity</th>
                                <th>Purpose</th>
                                <th>Status</th>
                                <th>Date Sent</th>
                                <th class="th-action">Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($requests as $documentRequest)
                                <tr>
                                    <td class="row-id">{{ $documentRequest->id }}</td>
                                    <td class="cell-primary">{{ $documentRequest->item_name }}</td>
                                    <td class="cell-num">{{ $documentRequest->quantity }}</td>
                                    <td class="cell-muted cell-purpose">{{ $documentRequest->purpose }}</td>
                                    <td><span class="status {{ $documentRequest->status }}">{{ $documentRequest->status }}</span></td>
                                    <td class="timestamp-col">{{ $documentRequest->created_at->format('M d, Y H:i') }}</td>
                                    <td class="cell-actions">
                                        <a href="{{ route('document-requests.show', $documentRequest) }}" class="button button-secondary action-btn">View</a>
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
