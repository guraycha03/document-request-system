// Custom dropdown (replaces the native browser <select> popup)
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.custom-select').forEach(function (root) {
        const control = root.querySelector('.custom-select__control');
        const valueEl = root.querySelector('.custom-select__value');
        const input = root.querySelector('input[type="hidden"]');
        const menu = root.querySelector('.custom-select__menu');
        const options = Array.prototype.slice.call(root.querySelectorAll('.custom-select__option'));
        if (!control || !valueEl || !input || !menu) return;

        function close() {
            root.classList.remove('is-open');
            control.setAttribute('aria-expanded', 'false');
        }

        function open() {
            root.classList.add('is-open');
            control.setAttribute('aria-expanded', 'true');
            const selected = options.find(function (o) { return o.getAttribute('aria-selected') === 'true'; });
            (selected || options[0]).focus();
            if (selected && selected.scrollIntoView) {
                selected.scrollIntoView({ block: 'nearest' });
            }
        }

        function isOpen() {
            return root.classList.contains('is-open');
        }

        function choose(option) {
            const previousValue = input.value;
            options.forEach(function (o) { o.setAttribute('aria-selected', 'false'); });
            option.setAttribute('aria-selected', 'true');
            input.value = option.dataset.value || '';
            valueEl.textContent = option.textContent.trim();
            root.classList.remove('is-empty', 'is-error');
            close();
            control.focus();

            if (previousValue !== input.value) {
                input.dispatchEvent(new CustomEvent('custom-select:changed', {
                    bubbles: true,
                    detail: { previousValue: previousValue }
                }));
            }
        }

        root.addEventListener('custom-select:restore', function (event) {
            const option = options.find(function (o) { return o.dataset.value === event.detail.value; });
            if (!option) return;

            options.forEach(function (o) { o.setAttribute('aria-selected', 'false'); });
            option.setAttribute('aria-selected', 'true');
            input.value = option.dataset.value || '';
            valueEl.textContent = option.textContent.trim();
        });

        control.addEventListener('click', function () {
            isOpen() ? close() : open();
        });

        options.forEach(function (option) {
            option.addEventListener('click', function () { choose(option); });
        });

        root.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                if (isOpen()) { close(); control.focus(); }
                return;
            }

            if (!isOpen()) {
                if (e.key === 'ArrowDown' || e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    open();
                }
                return;
            }

            const i = options.indexOf(document.activeElement);
            if (e.key === 'ArrowDown') {
                e.preventDefault();
                options[Math.min(i + 1, options.length - 1)].focus();
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                if (i <= 0) { control.focus(); close(); } else { options[i - 1].focus(); }
            } else if (e.key === 'Home') {
                e.preventDefault();
                options[0].focus();
            } else if (e.key === 'End') {
                e.preventDefault();
                options[options.length - 1].focus();
            } else if (e.key === 'Tab') {
                close();
            }
        });

        // Click anywhere outside closes the panel
        document.addEventListener('click', function (e) {
            if (isOpen() && !root.contains(e.target)) close();
        });

        // Hidden inputs are exempt from browser validation, so validate on submit
        const form = root.closest('form');
        if (form) {
            form.addEventListener('submit', function (e) {
                if (!input.value) {
                    e.preventDefault();
                    root.classList.add('is-error');
                    root.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    control.focus();
                }
            });
        }
    });
});

document.addEventListener('DOMContentLoaded', function () {
    const pageSize = 5;

    document.querySelectorAll('.table-wrap table').forEach(function (table) {
        const rows = Array.prototype.slice.call(table.tBodies[0] ? table.tBodies[0].rows : []);
        if (rows.length <= pageSize) return;

        const tableWrap = table.closest('.table-wrap');
        const pagination = document.createElement('nav');
        pagination.className = 'table-pagination';
        pagination.setAttribute('aria-label', 'Table pagination');

        const summary = document.createElement('span');
        summary.className = 'table-pagination__info';

        const actions = document.createElement('div');
        actions.className = 'table-pagination__actions';

        const previous = document.createElement('button');
        previous.type = 'button';
        previous.textContent = 'Previous';

        const next = document.createElement('button');
        next.type = 'button';
        next.textContent = 'Next';

        actions.append(previous, next);
        pagination.append(summary, actions);
        tableWrap.insertAdjacentElement('afterend', pagination);

        let currentPage = 0;
        const pageCount = Math.ceil(rows.length / pageSize);

        function renderPage() {
            const start = currentPage * pageSize;
            const end = Math.min(start + pageSize, rows.length);

            rows.forEach(function (row, index) {
                row.style.display = index >= start && index < end ? '' : 'none';
            });

            summary.textContent = 'Showing ' + (start + 1) + '-' + end + ' of ' + rows.length;
            previous.disabled = currentPage === 0;
            next.disabled = currentPage === pageCount - 1;
        }

        previous.addEventListener('click', function () {
            if (currentPage > 0) {
                currentPage -= 1;
                renderPage();
            }
        });

        next.addEventListener('click', function () {
            if (currentPage < pageCount - 1) {
                currentPage += 1;
                renderPage();
            }
        });

        renderPage();
    });

    const dialog = document.getElementById('status-confirmation-dialog');
    const message = document.getElementById('status-confirmation-message');
    const cancelButton = document.getElementById('cancel-status-update');
    const confirmButton = document.getElementById('confirm-status-update');
    if (!dialog || !message || !cancelButton || !confirmButton) return;

    let pendingForm = null;
    let pendingPreviousStatus = null;

    document.querySelectorAll('form.status-form').forEach(function (form) {
        const statusInput = form.querySelector('input[name="status"]');
        const statusDropdown = form.querySelector('.status-select[data-confirm-on-change="true"]');

        if (statusInput && statusDropdown) {
            statusInput.addEventListener('custom-select:changed', function (event) {
                if (event.detail.previousValue === statusInput.value) return;

                pendingForm = form;
                pendingPreviousStatus = event.detail.previousValue;
                message.textContent = 'Are you sure you want to change this request to ' + statusInput.value.toLowerCase() + '?';
                dialog.showModal();
            });
        }

        form.addEventListener('submit', function (event) {
            if (form.dataset.confirmedStatusUpdate === 'true') {
                delete form.dataset.confirmedStatusUpdate;
                return;
            }

            event.preventDefault();
            if (!statusInput) return;

            pendingForm = form;
            pendingPreviousStatus = statusInput.value;
            const selectedStatus = statusInput.value.trim().toLowerCase();
            message.textContent = 'Are you sure you want to change this request to ' + selectedStatus + '?';
            dialog.showModal();
        });
    });

    function restorePendingSelection() {
        if (pendingForm && pendingPreviousStatus !== null) {
            const statusDropdown = pendingForm.querySelector('.status-select');
            if (statusDropdown) {
                statusDropdown.dispatchEvent(new CustomEvent('custom-select:restore', {
                    detail: { value: pendingPreviousStatus }
                }));
            }
        }

        pendingForm = null;
        pendingPreviousStatus = null;
    }

    cancelButton.addEventListener('click', function () {
        restorePendingSelection();
        dialog.close();
    });

    confirmButton.addEventListener('click', function () {
        if (!pendingForm) return;

        const form = pendingForm;
        pendingForm = null;
        pendingPreviousStatus = null;
        form.dataset.confirmedStatusUpdate = 'true';
        dialog.close();
        form.requestSubmit();
    });

    dialog.addEventListener('cancel', function () {
        restorePendingSelection();
    });

    // Delete confirmation dialog (request removal, admin only)
    const deleteDialog = document.getElementById('delete-confirmation-dialog');
    const deleteMessage = document.getElementById('delete-confirmation-message');
    const cancelDeleteButton = document.getElementById('cancel-delete');
    const confirmDeleteButton = document.getElementById('confirm-delete');
    if (!deleteDialog || !deleteMessage || !cancelDeleteButton || !confirmDeleteButton) return;

    let pendingDeleteForm = null;

    document.querySelectorAll('form.delete-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (form.dataset.confirmedDelete === 'true') {
                delete form.dataset.confirmedDelete;
                return;
            }

            event.preventDefault();
            pendingDeleteForm = form;
            const requestId = form.dataset.requestId || '';
            deleteMessage.textContent = 'Remove request #' + requestId + '? This cannot be undone.';
            deleteDialog.showModal();
        });
    });

    cancelDeleteButton.addEventListener('click', function () {
        pendingDeleteForm = null;
        deleteDialog.close();
    });

    confirmDeleteButton.addEventListener('click', function () {
        if (!pendingDeleteForm) return;

        const form = pendingDeleteForm;
        pendingDeleteForm = null;
        form.dataset.confirmedDelete = 'true';
        deleteDialog.close();
        form.requestSubmit();
    });

    deleteDialog.addEventListener('cancel', function () {
        pendingDeleteForm = null;
    });
});
