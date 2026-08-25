import * as bootstrap from 'bootstrap';
import { Chart, registerables } from 'chart.js';
import TomSelect from 'tom-select';
import './bootstrap';

Chart.register(...registerables);

window.bootstrap = bootstrap;
window.Chart = Chart;
window.TomSelect = TomSelect;

document.addEventListener('DOMContentLoaded', () => {
    initSidebarToggle();
    initConfirmDialogs();
    initToasts();
    initCountUp();
    initSearchableSelects();
});

/**
 * Upgrades any <select class="ts-select"> into a searchable/filterable
 * dropdown. Native <option> markup (incl. optgroups, data-* attrs) is kept
 * as the single source of truth — Tom Select just reads it on init, so
 * server-rendered @foreach loops and old()-selected values work unchanged.
 */
function initSearchableSelects() {
    document.querySelectorAll('select.ts-select').forEach((el) => {
        if (el.tomselect) return;

        new TomSelect(el, {
            create: false,
            allowEmptyOption: true,
            placeholder: el.dataset.placeholder || 'Search...',
            plugins: el.multiple ? ['remove_button'] : [],
            maxOptions: null,
        });
    });
}

// Re-run for dynamically inserted selects (e.g. quotation builder item rows).
window.initSearchableSelects = initSearchableSelects;

function initSidebarToggle() {
    const shell = document.querySelector('.app-shell');
    const desktopToggle = document.querySelector('[data-toggle="sidebar-collapse"]');
    const mobileToggle = document.querySelector('[data-toggle="sidebar-mobile"]');
    const backdrop = document.querySelector('.sidebar-backdrop');

    if (!shell) return;

    const collapsed = localStorage.getItem('sidebar-collapsed') === '1';
    if (collapsed) shell.classList.add('sidebar-collapsed');

    desktopToggle?.addEventListener('click', () => {
        shell.classList.toggle('sidebar-collapsed');
        localStorage.setItem('sidebar-collapsed', shell.classList.contains('sidebar-collapsed') ? '1' : '0');
    });

    mobileToggle?.addEventListener('click', () => {
        shell.classList.toggle('sidebar-mobile-open');
    });

    backdrop?.addEventListener('click', () => {
        shell.classList.remove('sidebar-mobile-open');
    });
}

function initConfirmDialogs() {
    const modalEl = document.getElementById('confirm-modal');
    if (!modalEl) return;

    const modal = new bootstrap.Modal(modalEl);
    const messageEl = modalEl.querySelector('[data-confirm-message]');
    const confirmBtn = modalEl.querySelector('[data-confirm-accept]');
    let pendingForm = null;

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (form.dataset.confirmed === '1') return;
            event.preventDefault();
            pendingForm = form;
            messageEl.textContent = form.getAttribute('data-confirm') || 'Are you sure?';
            modal.show();
        });
    });

    confirmBtn?.addEventListener('click', () => {
        modal.hide();
        if (pendingForm) {
            pendingForm.dataset.confirmed = '1';
            pendingForm.requestSubmit();
        }
    });
}

function initToasts() {
    document.querySelectorAll('.toast').forEach((el) => {
        new bootstrap.Toast(el, { delay: 4500 }).show();
    });
}

function animateCount(el, target, duration = 800) {
    const prefix = el.dataset.countPrefix || '';
    const suffix = el.dataset.countSuffix || '';
    const formatter = (n) => prefix + Math.round(n).toLocaleString('en-IN') + suffix;

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        el.textContent = formatter(target);
        return;
    }

    const start = performance.now();

    function tick(now) {
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        el.textContent = formatter(target * eased);
        if (progress < 1) requestAnimationFrame(tick);
    }

    requestAnimationFrame(tick);
}

function initCountUp() {
    document.querySelectorAll('.js-count-up, .stat-value[data-count-to]').forEach((el) => {
        const target = parseFloat(el.dataset.countTo || '0');
        animateCount(el, target);
    });
}

window.showToast = function (message, variant = 'success') {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const wrapper = document.createElement('div');
    wrapper.className = `toast align-items-center text-bg-${variant} border-0`;
    wrapper.setAttribute('role', 'alert');
    wrapper.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">${message}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>`;
    container.appendChild(wrapper);
    new bootstrap.Toast(wrapper, { delay: 4500 }).show();
    wrapper.addEventListener('hidden.bs.toast', () => wrapper.remove());
};
