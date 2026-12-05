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
            options.forEach(function (o) { o.setAttribute('aria-selected', 'false'); });
            option.setAttribute('aria-selected', 'true');
            input.value = option.dataset.value || '';
            valueEl.textContent = option.textContent.trim();
            root.classList.remove('is-empty', 'is-error');
            close();
            control.focus();
        }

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
