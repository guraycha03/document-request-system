<div class="custom-select status-select" @if ($confirmOnChange ?? false) data-confirm-on-change="true" @endif>
    <input type="hidden" name="status" value="{{ $selectedStatus }}">
    <button type="button" class="dropdown-control custom-select__control" aria-haspopup="listbox" aria-expanded="false" aria-label="Change the status for request {{ $requestId }}">
        <span class="custom-select__value">{{ ucfirst($selectedStatus) }}</span>
        <svg class="custom-select__chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>
    </button>
    <div class="custom-select__menu" role="listbox" aria-label="Request status">
        @foreach (['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $value => $label)
            <button type="button" class="custom-select__option" role="option" data-value="{{ $value }}" aria-selected="{{ $selectedStatus === $value ? 'true' : 'false' }}">
                <span>{{ $label }}</span>
                <svg class="custom-select__check" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
            </button>
        @endforeach
    </div>
</div>
