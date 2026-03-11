import '../css/app.css';
import './bootstrap';
import * as bootstrap from 'bootstrap';
import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';
import ApexCharts from 'apexcharts';

window.bootstrap = bootstrap;
window.Alpine = Alpine;
window.Chart = Chart;
window.ApexCharts = ApexCharts;

Alpine.start();

function normalizeText(value) {
    return (value || '')
        .toString()
        .trim()
        .replace(/\s+/g, ' ')
        .toLowerCase();
}

function escapeCsv(value) {
    const text = (value ?? '').toString().replace(/\r?\n|\r/g, ' ').trim();
    const escaped = text.replace(/"/g, '""');
    return `"${escaped}"`;
}

function exportTableToCsv(table, filename) {
    const headerCells = Array.from(table.querySelectorAll('thead th'));
    const rows = Array.from(table.querySelectorAll('tbody tr')).filter((row) => row.style.display !== 'none');
    const lines = [];

    lines.push(headerCells.map((th) => escapeCsv(th.innerText)).join(','));

    rows.forEach((row) => {
        const cols = Array.from(row.querySelectorAll('td')).map((td) => escapeCsv(td.innerText));
        if (cols.length > 0) {
            lines.push(cols.join(','));
        }
    });

    const blob = new Blob(["\uFEFF" + lines.join('\n')], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = `${filename}.csv`;
    link.click();
    URL.revokeObjectURL(link.href);
}

function exportTableToExcel(table, filename) {
    const clone = table.cloneNode(true);
    clone.querySelectorAll('tbody tr').forEach((row) => {
        if (row.style.display === 'none') {
            row.remove();
        }
    });

    const html = `
        <html xmlns:o="urn:schemas-microsoft-com:office:office"
              xmlns:x="urn:schemas-microsoft-com:office:excel"
              xmlns="http://www.w3.org/TR/REC-html40">
        <head><meta charset="utf-8"></head>
        <body>${clone.outerHTML}</body></html>
    `;

    const blob = new Blob([html], { type: 'application/vnd.ms-excel;charset=utf-8;' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = `${filename}.xls`;
    link.click();
    URL.revokeObjectURL(link.href);
}

function decorateStatusCells(table) {
    const headers = Array.from(table.querySelectorAll('thead th'));
    const statusIndex = headers.findIndex((th) => normalizeText(th.innerText) === 'statut');
    if (statusIndex < 0) {
        return;
    }

    const mapping = {
        draft: { label: 'Brouillon', cls: 'bg-secondary' },
        brouillon: { label: 'Brouillon', cls: 'bg-secondary' },
        submitted: { label: 'Soumise', cls: 'bg-warning text-dark' },
        soumise: { label: 'Soumise', cls: 'bg-warning text-dark' },
        approved: { label: 'Approuvee', cls: 'bg-success' },
        approuvee: { label: 'Approuvee', cls: 'bg-success' },
        rejected: { label: 'Rejetee', cls: 'bg-danger' },
        rejetee: { label: 'Rejetee', cls: 'bg-danger' },
        active: { label: 'Active', cls: 'bg-primary' },
        inactive: { label: 'Inactive', cls: 'bg-dark' },
        pending: { label: 'En attente', cls: 'bg-info text-dark' },
        completed: { label: 'Terminee', cls: 'bg-success' },
        delayed: { label: 'En retard', cls: 'bg-danger' },
    };

    table.querySelectorAll('tbody tr').forEach((row) => {
        const cells = row.querySelectorAll('td');
        const cell = cells[statusIndex];
        if (!cell) {
            return;
        }

        if (cell.querySelector('.badge, .badge-status, .x-status-badge')) {
            return;
        }

        const raw = cell.innerText || '';
        const key = normalizeText(raw);
        const cfg = mapping[key];
        if (!cfg) {
            return;
        }

        cell.innerHTML = `<span class="badge ${cfg.cls}">${cfg.label}</span>`;
    });
}

function initIndexEnhancements() {
    const path = window.location.pathname;
    if (!path.startsWith('/admin/') || path.includes('/create') || path.includes('/edit') || path.includes('/reports')) {
        return;
    }

    if (path.includes('/validations')) {
        return;
    }

    const table = document.querySelector('.table-responsive table');
    if (!table || table.dataset.indexEnhanced === '1') {
        return;
    }
    table.dataset.indexEnhanced = '1';

    decorateStatusCells(table);

    const rows = Array.from(table.querySelectorAll('tbody tr'));
    const hasDataRows = rows.some((row) => row.querySelectorAll('td').length > 1);
    if (!hasDataRows) {
        return;
    }

    const block = document.createElement('div');
    block.className = 'mb-3';
    block.innerHTML = `
        <div class="row g-3 mb-3">
            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm h-100"><div class="card-body">
                    <div class="text-secondary small">Total</div>
                    <div class="h4 mb-0" data-kpi="total">0</div>
                </div></div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm h-100"><div class="card-body">
                    <div class="text-secondary small">Soumises</div>
                    <div class="h4 mb-0 text-warning" data-kpi="submitted">0</div>
                </div></div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm h-100"><div class="card-body">
                    <div class="text-secondary small">En attente de mon approbation</div>
                    <div class="h4 mb-0 text-primary" data-kpi="my_pending">0</div>
                </div></div>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2 mb-2">
            <button type="button" class="btn btn-sm btn-outline-secondary" data-preset="all">Tous</button>
            <button type="button" class="btn btn-sm btn-outline-primary" data-preset="submitted">Soumises</button>
            <button type="button" class="btn btn-sm btn-outline-warning" data-preset="my-pending">En attente de mon approbation</button>
            <button type="button" class="btn btn-sm btn-success ms-auto" data-export="excel">Exporter en Excel</button>
            <button type="button" class="btn btn-sm btn-info text-dark" data-export="csv">Exporter en CSV</button>
        </div>
    `;

    const host = table.closest('.card');
    if (host?.parentNode) {
        host.parentNode.insertBefore(block, host);
    } else {
        table.parentNode?.insertBefore(block, table);
    }

    let preset = 'all';
    const statusHeaders = Array.from(table.querySelectorAll('thead th'));
    const statusIndex = statusHeaders.findIndex((th) => normalizeText(th.innerText) === 'statut');

    const isSubmittedRow = (row) => {
        if (statusIndex < 0) {
            return false;
        }
        const td = row.querySelectorAll('td')[statusIndex];
        return td ? /soumise|submitted/i.test(td.innerText) : false;
    };

    const isMyPendingRow = (row) => /approuver/i.test(row.innerText);

    const recalc = () => {
        const dataRows = Array.from(table.querySelectorAll('tbody tr')).filter((r) => r.querySelectorAll('td').length > 1);
        let total = 0;
        let submitted = 0;
        let myPending = 0;

        dataRows.forEach((row) => {
            const submittedRow = isSubmittedRow(row);
            const pendingRow = isMyPendingRow(row);

            if (preset === 'submitted' && !submittedRow) {
                row.style.display = 'none';
                return;
            }
            if (preset === 'my-pending' && !pendingRow) {
                row.style.display = 'none';
                return;
            }

            row.style.display = '';
            total += 1;
            if (submittedRow) {
                submitted += 1;
            }
            if (pendingRow) {
                myPending += 1;
            }
        });

        block.querySelector('[data-kpi="total"]').textContent = String(total);
        block.querySelector('[data-kpi="submitted"]').textContent = String(submitted);
        block.querySelector('[data-kpi="my_pending"]').textContent = String(myPending);
    };

    block.querySelectorAll('[data-preset]').forEach((btn) => {
        btn.addEventListener('click', () => {
            preset = btn.getAttribute('data-preset') || 'all';
            block.querySelectorAll('[data-preset]').forEach((b) => {
                b.classList.remove('btn-primary', 'btn-warning');
                if (b.getAttribute('data-preset') === 'all') {
                    b.classList.remove('text-white');
                }
                b.classList.add('btn-outline-secondary');
            });

            if (preset === 'submitted') {
                btn.classList.remove('btn-outline-secondary');
                btn.classList.add('btn-primary');
            } else if (preset === 'my-pending') {
                btn.classList.remove('btn-outline-secondary');
                btn.classList.add('btn-warning');
            }

            recalc();
        });
    });

    const pageName = (window.location.pathname.split('/').pop() || 'index').replace(/[^a-z0-9_-]/gi, '');
    const timestamp = new Date().toISOString().slice(0, 10);
    const filename = `${pageName}_${timestamp}`;

    block.querySelector('[data-export="csv"]')?.addEventListener('click', () => exportTableToCsv(table, filename));
    block.querySelector('[data-export="excel"]')?.addEventListener('click', () => exportTableToExcel(table, filename));

    recalc();
}

document.addEventListener('DOMContentLoaded', initIndexEnhancements);
