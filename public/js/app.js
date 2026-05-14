/* ── 0. Alternador de tema ─────────────────────────────────────────────── */
(function () {
    var KEY = 'eficaz-theme';
    var html = document.documentElement;
    var btn  = document.getElementById('theme-toggle');
    if (!btn) return;

    function label() { return html.dataset.theme === 'dark' ? 'Claro' : 'Escuro'; }
    btn.textContent = label();

    btn.addEventListener('click', function () {
        var next = html.dataset.theme === 'dark' ? 'light' : 'dark';
        html.dataset.theme = next;
        localStorage.setItem(KEY, next);
        btn.textContent = label();
    });
}());

/* ── 1. Modal de confirmação ───────────────────────────────────────────── */
(function () {
    const overlay = document.getElementById('confirm-modal');
    if (!overlay) return;

    const msgEl   = overlay.querySelector('#confirm-modal-message');
    const btnOk   = overlay.querySelector('#confirm-modal-ok');
    const btnCancel = overlay.querySelector('#confirm-modal-cancel');

    let pendingForm = null;

    document.addEventListener('submit', function (e) {
        const form = e.target;
        const msg  = form.dataset.confirm;
        if (!msg) return;

        e.preventDefault();
        pendingForm = form;
        if (msgEl) msgEl.textContent = msg;
        overlay.classList.add('open');
    });

    btnOk && btnOk.addEventListener('click', function () {
        overlay.classList.remove('open');
        if (pendingForm) {
            pendingForm.removeAttribute('data-confirm');
            pendingForm.submit();
            pendingForm = null;
        }
    });

    btnCancel && btnCancel.addEventListener('click', function () {
        overlay.classList.remove('open');
        pendingForm = null;
    });

    overlay.addEventListener('click', function (e) {
        if (e.target === overlay) {
            overlay.classList.remove('open');
            pendingForm = null;
        }
    });
}());

/* ── 2. Filtro client-side de eventos ─────────────────────────────────── */
(function () {
    const input = document.getElementById('event-filter');
    if (!input) return;

    input.addEventListener('input', function () {
        const term = this.value.toLowerCase().trim();
        document.querySelectorAll('[data-filter]').forEach(function (el) {
            const match = !term || el.dataset.filter.includes(term);
            el.style.display = match ? '' : 'none';
        });
    });
}());

/* ── 3. Validação front-end ────────────────────────────────────────────── */
(function () {
    document.querySelectorAll('form[data-validate]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            clearErrors(form);
            const errors = [];

            form.querySelectorAll('[required]').forEach(function (field) {
                if (!field.value.trim()) {
                    showError(field, 'Campo obrigatório.');
                    errors.push(field);
                }
            });

            const startsAt = form.querySelector('[name="starts_at"]');
            if (startsAt && startsAt.value) {
                if (new Date(startsAt.value) <= new Date()) {
                    showError(startsAt, 'A data deve ser futura.');
                    errors.push(startsAt);
                }
            }

            const capacity = form.querySelector('[name="capacity"]');
            if (capacity && capacity.value !== '' && parseInt(capacity.value) < 1) {
                showError(capacity, 'Capacidade mínima é 1. Deixe em branco para ilimitado.');
                errors.push(capacity);
            }

            if (errors.length) {
                e.preventDefault();
                errors[0].focus();
            }
        });
    });

    function showError(field, msg) {
        let span = field.parentElement.querySelector('.field-error');
        if (!span) {
            span = document.createElement('span');
            span.className = 'field-error';
            field.insertAdjacentElement('afterend', span);
        }
        span.textContent = msg;
    }

    function clearErrors(form) {
        form.querySelectorAll('.field-error').forEach(function (el) { el.remove(); });
    }
}());
