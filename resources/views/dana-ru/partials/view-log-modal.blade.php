{{--
    Read-only "View Log" modal for Dana RU timelines (Cadangan Agihan, Senarai Agihan, Kewangan/Program).
    Open it from a timeline row with:
        <button type="button" class="js-view-log" data-log-url="{{ route('dana-ru.log.show', $approvalApp->id, false) }}" data-row-no="1">View Log</button>
    Data: GET dana-ru.log.show (JSON). Every value is written with textContent — never innerHTML.
--}}
<div class="modal fade" id="viewLogModal" tabindex="-1" aria-labelledby="viewLogModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewLogModalTitle">Log Timeline</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body view-log">
                <div class="view-log-status" role="status" aria-live="polite"></div>
                <div class="view-log-content" hidden>
                    <section aria-labelledby="viewLogRowHeading">
                        <h6 class="view-log-heading" id="viewLogRowHeading">Maklumat Timeline</h6>
                        <table class="table table-bordered table-sm view-log-meta"><tbody data-slot="row"></tbody></table>
                    </section>

                    <section aria-labelledby="viewLogSnapshotHeading" class="mt-5">
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <h6 class="view-log-heading mb-0" id="viewLogSnapshotHeading">Borang</h6>
                            <span class="view-log-source" data-slot="source"></span>
                        </div>
                        <p class="view-log-note mt-2 mb-0" data-slot="source-note" hidden></p>

                        <div class="view-log-history mt-3" data-slot="history-wrap" hidden>
                            <div class="view-log-label mb-1" id="viewLogHistoryLabel">Sejarah borang (terkini dahulu)</div>
                            <div class="d-flex flex-wrap gap-2" role="group" aria-labelledby="viewLogHistoryLabel" data-slot="history"></div>
                        </div>

                        <table class="table table-bordered table-sm view-log-meta mt-3" data-slot="snapshot-meta-wrap" hidden><tbody data-slot="snapshot-meta"></tbody></table>
                        <div data-slot="changes"></div>
                        <div data-slot="forms"></div>
                    </section>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@once
@push('custom-css')
<style>
    @media (min-width: 768px) { #viewLogModal .modal-dialog { max-width: min(1100px, calc(100vw - 3rem)); } }
    .view-log-heading { font-weight: 600; font-size: .95rem; text-transform: uppercase; letter-spacing: .02em; }
    .view-log-label { font-size: .75rem; font-weight: 600; color: #4b5563; text-transform: uppercase; }
    .view-log-meta th { width: 30%; background: #f3f4f6; font-weight: 600; white-space: nowrap; }
    @media (max-width: 575.98px) { .view-log-meta th { width: 42%; white-space: normal; } .view-log-form { padding: .5rem; } }
    .view-log-meta td, .view-log-form td { white-space: pre-line; word-break: break-word; }
    .view-log-source { display: inline-block; border-radius: 999px; padding: .15rem .65rem; font-size: .75rem; font-weight: 600; }
    .view-log-source--exact { background: #dcfce7; color: #166534; }
    .view-log-source--nearest_previous { background: #fef3c7; color: #92400e; }
    .view-log-source--none { background: #e5e7eb; color: #374151; }
    .view-log-note { font-size: .85rem; color: #4b5563; }
    .view-log-form { border: 1px solid #e5e7eb; border-radius: .5rem; padding: .75rem 1rem; margin-top: 1rem; }
    .view-log-form--focus { border: 2px solid #1e40af; background: #eff6ff; }
    .view-log-form-title { font-weight: 600; margin-bottom: .5rem; }
    .view-log-focus-badge { background: #1e40af; color: #fff; border-radius: 999px; padding: .1rem .55rem; font-size: .7rem; margin-left: .5rem; vertical-align: middle; }
    .view-log-history .btn[aria-pressed="true"] { pointer-events: none; }
    .view-log-changes { border: 1px solid #fcd34d; background: #fffbeb; border-radius: .5rem; padding: .75rem 1rem; margin-top: 1rem; }
    .view-log-changes table { background: #fff; }
    .view-log-changes td { white-space: pre-line; word-break: break-word; }
    .view-log-changes th[scope="row"] { width: 24%; background: #f3f4f6; }
    .view-log-changes .view-log-before { color: #991b1b; }
    .view-log-changes .view-log-after { color: #166534; font-weight: 500; }
    .view-log-change-list { margin: .25rem 0 0; padding-left: 1.25rem; }
    .view-log-sr { position: absolute !important; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border: 0; }
    .view-log-empty { color: #6b7280; font-style: italic; }
</style>
@endpush

@push('custom-js')
<script>
(function () {
    var modalEl = document.getElementById('viewLogModal');
    if (!modalEl) return;

    var statusEl = modalEl.querySelector('.view-log-status');
    var contentEl = modalEl.querySelector('.view-log-content');
    var titleEl = document.getElementById('viewLogModalTitle');
    var slot = function (name) { return modalEl.querySelector('[data-slot="' + name + '"]'); };
    var current = { url: null, rowNo: null, request: 0, trigger: null };

    var SOURCE_LABELS = {
        exact: 'Borang pada langkah ini',
        nearest_previous: 'Borang terakhir dihantar',
        none: 'Tiada rekod borang'
    };
    var SOURCE_NOTES = {
        nearest_previous: 'Tiada borang disimpan pada langkah ini. Dipaparkan borang terakhir yang dihantar sebelum langkah ini.',
        none: 'Tiada borang disimpan untuk langkah ini atau mana-mana langkah sebelumnya.'
    };
    var FORM_FIELDS = [
        ['pic_name', 'PIC'],
        ['mrun', 'Program Utama'],
        ['bpki', 'Skop Perbelanjaan'],
        ['ptj', 'PTJ PIC'],
        ['project_title', 'Tajuk Program/Projek'],
        ['chargeline', 'Chargeline'],
        ['amount', 'Jumlah Keseluruhan Agihan (RM)'],
        ['member_name', 'Pegawai Bertanggungjawab'],
        ['main_kpi_details', 'Asas Agihan'],
        ['kpi_details', 'KPI'],
        ['pic_kpi_details', 'KPI Yang Telah Dicapai'],
        ['pic_submission_term', 'Penggal'],
        ['output', 'Output/Impact Program/Project'],
        ['outcome', 'Outcome Program/Project'],
        ['commitment', 'Komitmen (RM)', 'money'],
        ['notes', 'Catatan']
    ];

    function el(tag, className, text) {
        var node = document.createElement(tag);
        if (className) node.className = className;
        if (text !== undefined && text !== null) node.textContent = String(text);
        return node;
    }
    function clear(node) { while (node.firstChild) node.removeChild(node.firstChild); }
    function isBlank(v) { return v === null || v === undefined || v === '' || (Array.isArray(v) && v.length === 0); }
    // Same "YYYY-MM-DD HH:MM:SS" the timeline table shows.
    function formatDate(iso) { return iso ? String(iso).replace('T', ' ').slice(0, 19) : '-'; }
    function formatMoney(v) {
        var n = Number(v);
        if (isBlank(v) || !isFinite(n)) return isBlank(v) ? '-' : String(v);
        return n.toLocaleString('en-MY', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }
    // Arrays stay plain text: one item per line (rendered with white-space: pre-line).
    function toText(v, kind) {
        if (isBlank(v)) return '-';
        if (Array.isArray(v)) return v.map(function (x) { return '• ' + x; }).join('\n');
        return kind === 'money' ? formatMoney(v) : String(v);
    }
    function addRow(tbody, label, value) {
        var tr = el('tr');
        var th = el('th', null, label);
        th.scope = 'row';
        tr.appendChild(th);
        var td = el('td');
        if (value instanceof Node) td.appendChild(value); else td.textContent = value;
        tr.appendChild(td);
        tbody.appendChild(tr);
    }

    function showStatus(kind, message, extra) {
        clear(statusEl);
        if (kind === 'loading') {
            var wrap = el('div', 'd-flex align-items-center gap-2 py-4 justify-content-center');
            var spin = el('div', 'spinner-border spinner-border-sm text-primary');
            spin.setAttribute('aria-hidden', 'true');
            wrap.appendChild(spin);
            wrap.appendChild(el('span', null, message || 'Memuatkan log…'));
            statusEl.appendChild(wrap);
        } else if (kind === 'error') {
            var alert = el('div', 'alert alert-danger-soft d-flex flex-wrap align-items-center gap-3 mb-0');
            alert.setAttribute('role', 'alert');
            alert.appendChild(el('span', null, message));
            if (extra) alert.appendChild(extra);
            statusEl.appendChild(alert);
        }
    }

    function renderRow(approval, rowNo) {
        titleEl.textContent = 'Log Timeline' + (rowNo ? ' — No. ' + rowNo : '');
        var tbody = slot('row');
        clear(tbody);
        addRow(tbody, 'Status', toText(approval.status_label));
        addRow(tbody, 'Disahkan Oleh', toText(approval.by));
        addRow(tbody, 'Tarikh', formatDate(approval.created_at));
        addRow(tbody, 'Catatan', toText(approval.comment));
        var files = approval.files || [];
        if (files.length) {
            var list = el('div', 'd-flex flex-column gap-1');
            files.forEach(function (f) {
                var a = el('a', 'text-primary text-decoration-underline', f.filename);
                a.href = f.download_url;
                list.appendChild(a);
            });
            addRow(tbody, 'Supporting Document', list);
        } else {
            addRow(tbody, 'Supporting Document', '-');
        }
    }

    function renderSnapshot(data) {
        var source = data.snapshot_source || 'none';
        var badge = slot('source');
        badge.className = 'view-log-source view-log-source--' + source;
        badge.textContent = SOURCE_LABELS[source] || source;
        var note = slot('source-note');
        note.textContent = SOURCE_NOTES[source] || '';
        note.hidden = !SOURCE_NOTES[source];

        var snap = data.snapshot;

        // History: newest first; each entry reloads the modal with that log_id.
        var history = data.history || [];
        var historyWrap = slot('history-wrap');
        var historyEl = slot('history');
        clear(historyEl);
        historyWrap.hidden = history.length < 2;
        history.forEach(function (h, i) {
            var active = snap && h.log_id === snap.log_id;
            var btn = el('button', 'btn btn-sm ' + (active ? 'btn-primary' : 'btn-outline-primary'),
                formatDate(h.created_at) + ' · ' + (h.category || h.type || 'Log') + (i === 0 ? ' (terkini)' : ''));
            btn.type = 'button';
            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
            if (!active) btn.addEventListener('click', function () { load(current.url, current.rowNo, h.log_id); });
            historyEl.appendChild(btn);
        });

        var metaWrap = slot('snapshot-meta-wrap');
        var meta = slot('snapshot-meta');
        clear(meta);
        var formsEl = slot('forms');
        clear(formsEl);
        var changesEl = slot('changes');
        clear(changesEl);
        metaWrap.hidden = !snap;
        if (!snap) {
            formsEl.appendChild(el('p', 'view-log-empty mt-3 mb-0', 'Tiada rekod borang untuk dipaparkan.'));
            return;
        }

        addRow(meta, 'Kategori', toText(snap.category));
        addRow(meta, 'Jenis', toText(snap.type));
        addRow(meta, 'Tarikh Borang', formatDate(snap.created_at));
        if (snap.plan) {
            addRow(meta, 'Tahun', toText(snap.plan.year));
            addRow(meta, 'Jumlah Dana (RM)', formatMoney(snap.plan.amount));
            addRow(meta, 'Status Cadangan', toText(snap.plan.status));
        }

        renderChanges(changesEl, snap, data.previous_submission);

        var forms = snap.forms || [];
        if (!forms.length) formsEl.appendChild(el('p', 'view-log-empty mt-3 mb-0', 'Tiada borang dalam rekod ini.'));
        var focusId = snap.focus_plan_form_id;
        forms.forEach(function (form, i) {
            var isFocus = focusId !== null && focusId !== undefined && form.id === focusId && forms.length > 1;
            var card = el('div', 'view-log-form' + (isFocus ? ' view-log-form--focus' : ''));
            var title = el('div', 'view-log-form-title', (forms.length > 1 ? (i + 1) + '. ' : '') + (form.project_title || 'Borang'));
            if (isFocus) title.appendChild(el('span', 'view-log-focus-badge', 'Borang berkaitan'));
            card.appendChild(title);
            var table = el('table', 'table table-bordered table-sm view-log-meta mb-0');
            var tbody = el('tbody');
            FORM_FIELDS.forEach(function (f) { addRow(tbody, f[1], toText(form[f[0]], f[2])); });
            table.appendChild(tbody);
            var scroller = el('div', 'overflow-x-auto');
            scroller.appendChild(table);
            card.appendChild(scroller);
            formsEl.appendChild(card);
        });
    }

    var PLAN_FIELDS = [
        ['year', 'Tahun'],
        ['amount', 'Jumlah Dana (RM)', 'money'],
        ['status', 'Status Cadangan']
    ];

    // Comparable form of a value: money by number, arrays line by line, blanks as one "empty".
    function norm(v, kind) {
        if (isBlank(v)) return '';
        if (Array.isArray(v)) return v.map(function (x) { return String(x).trim(); }).join('\n');
        if (kind === 'money' && isFinite(Number(v))) return Number(v).toFixed(2);
        return String(v).trim();
    }
    function diffFields(before, after, fields) {
        var out = [];
        fields.forEach(function (f) {
            var b = before ? before[f[0]] : null, a = after ? after[f[0]] : null;
            if (norm(b, f[2]) !== norm(a, f[2])) out.push({ label: f[1], before: toText(b, f[2]), after: toText(a, f[2]) });
        });
        return out;
    }
    function changeTable(rows, caption) {
        var wrap = el('div', 'overflow-x-auto mt-2');
        var t = el('table', 'table table-bordered table-sm mb-0');
        if (caption) { var c = el('caption', 'view-log-sr', caption); t.appendChild(c); }
        var head = el('thead', 'table-light');
        var hr = el('tr');
        ['Medan', 'Sebelum', 'Selepas'].forEach(function (h) { var th = el('th', null, h); th.scope = 'col'; hr.appendChild(th); });
        head.appendChild(hr);
        t.appendChild(head);
        var body = el('tbody');
        rows.forEach(function (r) {
            var tr = el('tr');
            var th = el('th', null, r.label);
            th.scope = 'row';
            tr.appendChild(th);
            tr.appendChild(el('td', 'view-log-before', r.before));
            tr.appendChild(el('td', 'view-log-after', r.after));
            body.appendChild(tr);
        });
        t.appendChild(body);
        wrap.appendChild(t);
        return wrap;
    }
    function formName(f) { return (f && f.project_title) || ('Borang #' + (f && f.id !== null && f.id !== undefined ? f.id : '?')); }

    /**
     * Only for a SUBMIT snapshot: what changed since the previous submission of the same row's
     * plan / plan form (previous_submission from the API). Forms are matched by their stable id.
     */
    function renderChanges(target, snap, prev) {
        if (!snap || snap.type !== 'SUBMIT') return; // no comparison for UPDATE logs
        if (!prev || !prev.snapshot) {
            target.appendChild(el('p', 'view-log-note mt-3 mb-0', 'Penghantaran pertama — tiada penghantaran sebelumnya untuk dibandingkan.'));
            return;
        }
        var before = prev.snapshot;
        var box = el('div', 'view-log-changes');
        box.setAttribute('role', 'region');
        box.setAttribute('aria-label', 'Perubahan berbanding penghantaran sebelumnya');
        box.appendChild(el('div', 'view-log-heading', 'Perubahan berbanding penghantaran sebelumnya'));
        box.appendChild(el('p', 'view-log-note mt-1 mb-0',
            'Dibandingkan dengan penghantaran pada ' + formatDate(prev.approval_created_at || before.created_at) +
            (prev.index ? ' (langkah ' + prev.index + ' dalam timeline)' : '') + '. Hanya nilai yang berubah dipaparkan.'));

        var any = false;
        var planRows = diffFields(before.plan || {}, snap.plan || {}, PLAN_FIELDS);
        if (planRows.length) {
            any = true;
            box.appendChild(el('div', 'view-log-label mt-3', 'Maklumat dana'));
            box.appendChild(changeTable(planRows, 'Perubahan maklumat dana'));
        }

        var beforeForms = before.forms || [], afterForms = snap.forms || [];
        var byId = function (list) { var m = {}; list.forEach(function (f) { if (f && f.id !== null && f.id !== undefined) m[f.id] = f; }); return m; };
        var oldById = byId(beforeForms), newById = byId(afterForms);
        var multi = afterForms.length > 1 || beforeForms.length > 1;

        afterForms.forEach(function (f) {
            var old = oldById[f.id];
            if (!old) return;
            var rows = diffFields(old, f, FORM_FIELDS);
            if (!rows.length) return;
            any = true;
            box.appendChild(el('div', 'view-log-label mt-3', multi ? 'Borang: ' + formName(f) : 'Borang'));
            box.appendChild(changeTable(rows, 'Perubahan ' + formName(f)));
        });

        var added = afterForms.filter(function (f) { return !oldById[f.id]; });
        var removed = beforeForms.filter(function (f) { return !newById[f.id]; });
        [['Borang ditambah', added], ['Borang dikeluarkan', removed]].forEach(function (group) {
            if (!group[1].length) return;
            any = true;
            box.appendChild(el('div', 'view-log-label mt-3', group[0] + ' (' + group[1].length + ')'));
            var ul = el('ul', 'view-log-change-list');
            group[1].forEach(function (f) {
                ul.appendChild(el('li', null, formName(f) + (f.chargeline ? ' — ' + f.chargeline : '') + (isBlank(f.amount) ? '' : ' — RM ' + f.amount)));
            });
            box.appendChild(ul);
        });

        if (!any) box.appendChild(el('p', 'view-log-empty mt-2 mb-0', 'Tiada perubahan berbanding penghantaran sebelumnya.'));
        target.appendChild(box);
    }

    function load(url, rowNo, logId) {
        current.url = url;
        current.rowNo = rowNo;
        var requestNo = ++current.request;
        var target = url + (logId ? (url.indexOf('?') === -1 ? '?' : '&') + 'log_id=' + encodeURIComponent(logId) : '');
        contentEl.hidden = true;
        showStatus('loading');

        fetch(target, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' })
            .then(function (res) {
                var type = res.headers.get('content-type') || '';
                // Session expired: the auth middleware redirects to the login page (HTML).
                if (res.status === 401 || res.status === 419 || (res.redirected && type.indexOf('json') === -1)) {
                    var err = new Error('Sesi anda telah tamat. Sila log masuk semula.');
                    err.login = true;
                    throw err;
                }
                return (type.indexOf('json') !== -1 ? res.json() : Promise.resolve(null)).then(function (body) {
                    if (!res.ok || !body) {
                        var fallback = res.status === 403 ? 'Anda tiada kebenaran untuk melihat log ini.'
                            : res.status === 404 ? 'Log tidak dijumpai.'
                            : 'Log tidak dapat dimuatkan. Sila cuba lagi.';
                        var httpErr = new Error((body && body.message) || fallback);
                        httpErr.retry = res.status !== 403 && res.status !== 404; // retrying won't change these
                        throw httpErr;
                    }
                    return body;
                });
            })
            .then(function (data) {
                if (requestNo !== current.request) return; // a newer request replaced this one
                clear(statusEl);
                renderRow(data.approval || {}, rowNo);
                renderSnapshot(data);
                contentEl.hidden = false;
            })
            .catch(function (err) {
                if (requestNo !== current.request) return;
                var extra;
                if (err.login) {
                    extra = el('a', 'btn btn-sm btn-primary', 'Log masuk');
                    extra.href = @json(route('login', [], false));
                } else if (err.retry !== false) { // network errors and 5xx
                    extra = el('button', 'btn btn-sm btn-outline-secondary', 'Cuba lagi');
                    extra.type = 'button';
                    extra.addEventListener('click', function () { load(url, rowNo, logId); });
                }
                // Errors we raised carry a Malay message; anything else is a network/parse failure.
                var message = (err.login || err.retry !== undefined) ? err.message : 'Log tidak dapat dimuatkan. Semak sambungan rangkaian dan cuba lagi.';
                showStatus('error', message, extra);
            });
    }

    document.addEventListener('click', function (e) {
        var btn = e.target.closest ? e.target.closest('.js-view-log') : null;
        if (!btn) return;
        e.preventDefault();
        current.trigger = btn;
        if (window.bootstrap && window.bootstrap.Modal) {
            window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }
        load(btn.getAttribute('data-log-url'), btn.getAttribute('data-row-no'));
    });

    modalEl.addEventListener('hidden.bs.modal', function () {
        current.request++; // ignore any response still in flight
        contentEl.hidden = true;
        clear(statusEl);
        if (current.trigger && document.contains(current.trigger)) current.trigger.focus(); // back to the row's button
    });
})();
</script>
@endpush
@endonce
