import 'bootstrap/dist/js/bootstrap.bundle.min.js';

window.aaToast = function (message, type = 'success') {
    let box = document.getElementById('aa-toast-box');
    if (!box) {
        box = document.createElement('div');
        box.id = 'aa-toast-box';
        document.body.appendChild(box);
    }
    const el = document.createElement('div');
    el.className = 'toast-aa fade-in mb-2';
    el.style.borderLeftColor = type === 'error' ? '#c0392b' : '#9b5d42';
    el.textContent = message;
    box.appendChild(el);
    setTimeout(() => el.remove(), 3600);
};

window.aaRequest = async function (url, options = {}) {
    const opts = Object.assign({ headers: { 'X-Requested-With': 'XMLHttpRequest' } }, options);
    if (opts.body && !(opts.body instanceof FormData) && typeof opts.body === 'object') {
        opts.headers['Content-Type'] = 'application/json';
        opts.body = JSON.stringify(opts.body);
    }
    const res = await fetch(url, opts);
    const data = await res.json().catch(() => ({}));
    if (!res.ok) throw data;
    return data;
};

document.addEventListener('DOMContentLoaded', () => {
    // Quantity +/- controls
    document.querySelectorAll('[data-qty-control]').forEach((wrap) => {
        const input = wrap.querySelector('input');
        wrap.querySelectorAll('[data-qty-step]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const min = parseInt(input.min || '1');
                const max = parseInt(input.max || '9999');
                let val = parseInt(input.value || '1') + parseInt(btn.dataset.qtyStep);
                val = Math.min(max, Math.max(min, val));
                input.value = val;
                input.dispatchEvent(new Event('change'));
            });
        });
    });

    // Sidebar toggle on mobile admin
    const toggle = document.getElementById('adminSidebarToggle');
    if (toggle) toggle.addEventListener('click', () => document.getElementById('adminSidebar')?.classList.toggle('open'));

    // Confirm delete
    document.querySelectorAll('[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (!confirm(form.dataset.confirm || 'Are you sure?')) e.preventDefault();
        });
    });
});
