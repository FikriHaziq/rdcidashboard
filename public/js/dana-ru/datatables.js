/*
 * Dana RU datatables: one setup for every list table in the module.
 * Loaded by resources/views/dana-ru/partials/datatables.blade.php (DataTables 2 + Bootstrap 5 + Buttons).
 *
 *   initDruTable('#datatable', { ...normal DataTables options... }, { title: 'Tabung Agihan', filters: true });
 *
 * Extra settings (3rd argument, or options.dru): title (export title + file name), filters (false = no filter row),
 * noFilter (column indexes), selects ({ columnIndexOrData: ['A', 'B'] or [{ label, value, regex }] }).
 * On server-side tables a select option with regex: true is sent as an exact pattern (e.g. '^active$').
 *
 * Adds: Malay texts, one layout (page length + Excel/PDF on the left, search on the right),
 * horizontal scroll, a per-column filter row under the header, and exports that skip action columns.
 * Server-side tables export ALL filtered rows (re-requests with start=0, length=-1, same filters/order).
 * Page options always win over these defaults.
 */
(function (window, $) {
    'use strict';
    if (!$ || !$.fn || !$.fn.dataTable) return;
    var DataTable = $.fn.dataTable;

    var LANGUAGE = {
        decimal: '.',
        thousands: ',',
        emptyTable: 'Tiada rekod.',
        zeroRecords: 'Tiada rekod yang sepadan.',
        info: 'Paparan _START_ hingga _END_ daripada _TOTAL_ rekod',
        infoEmpty: 'Paparan 0 hingga 0 daripada 0 rekod',
        infoFiltered: '(filter daripada _MAX_ rekod)',
        lengthMenu: 'Papar _MENU_ rekod',
        loadingRecords: 'Memuatkan…',
        processing: 'Memuatkan…',
        search: 'Cari:',
        searchPlaceholder: '',
        paginate: { first: '«', last: '»', next: '›', previous: '‹' },
        aria: { orderable: 'Susun mengikut lajur ini', orderableReverse: 'Susun terbalik' },
        buttons: { excel: 'Excel', pdf: 'PDF' },
    };

    // Columns that are not data: row actions, checkboxes, buttons, the running number.
    var ACTION_TITLE = /^(|tindakan|action|actions|aksi|operasi)$/i;
    var INDEX_TITLE = /^(#|no\.?|bil\.?|bil)$/i;

    function colInfo(api, idx) {
        var s = api.settings()[0].aoColumns[idx];
        var title = $.trim($(api.column(idx).header()).text());
        var data = typeof s.mData === 'string' ? s.mData : null;
        var cls = (s.sClass || '') + ' ' + (s.className || '');
        var isAction = /\bno-export\b/.test(cls) || data === 'action' || data === 'checkbox' ||
            (ACTION_TITLE.test(title) && data !== 'DT_RowIndex');
        var isIndex = data === 'DT_RowIndex' || INDEX_TITLE.test(title);
        return { title: title, data: data, action: isAction, index: isIndex, searchable: s.bSearchable !== false };
    }

    function slug(text) {
        return $.trim(String(text || 'Senarai')).replace(/[\\/:*?"<>|]+/g, '').replace(/\s+/g, ' ').slice(0, 80);
    }
    function today() {
        var d = new Date(), p = function (n) { return (n < 10 ? '0' : '') + n; };
        return d.getFullYear() + '-' + p(d.getMonth() + 1) + '-' + p(d.getDate());
    }
    function pageTitle($table) {
        var h = $table.closest('.box, .card, .intro-y').prevAll().find('h2').last().text() ||
            $('.content h2').first().text() || document.title.split('|')[0];
        return $.trim(h);
    }

    function fmt(n) { return Number(n || 0).toLocaleString('en-MY'); }

    // Tell the user the file only holds the first rows the server allowed.
    function warnCapped(c) {
        var text = 'Hanya ' + fmt(c.cap) + ' pertama daripada ' + fmt(c.total) + ' rekod dieksport. Sila filter carian.';
        if (typeof window.swal === 'function') window.swal({ title: 'Eksport dihadkan', text: text, type: 'warning' });
        else window.alert(text);
    }

    // Above this many filtered rows, ask before a full server-side export.
    var LARGE_EXPORT = 20000;

    // Server-side tables: fetch every filtered row once, export, then put the table back on its page.
    function exportAllAction(baseAction) {
        return function (e, dt, button, config, cb) {
            var self = this;
            if (!dt.settings()[0].oFeatures.bServerSide) return baseAction.call(self, e, dt, button, config, cb);
            var settings = dt.settings()[0];
            var total = dt.page.info().recordsDisplay;
            if (total > LARGE_EXPORT && !window.confirm('Eksport ' + total.toLocaleString('en-MY') +
                ' rekod mungkin mengambil masa yang lama. Filter dahulu untuk eksport yang lebih kecil.\n\nTeruskan juga?')) return;
            var oldStart = settings._iDisplayStart;
            dt.one('preXhr', function (e2, s, data) {
                data.start = 0;
                data.length = -1;
                var capped = null;
                // Endpoints may cut an export-all short: { capped: true, cap: 50000, recordsFiltered: N }.
                dt.one('xhr', function (e4, s4, json) {
                    if (json && json.capped === true) capped = { cap: json.cap, total: json.recordsFiltered };
                });
                dt.one('preDraw', function () {
                    baseAction.call(self, e, dt, button, config, cb);
                    if (capped) warnCapped(capped);
                    dt.one('preXhr', function (e3, s3, data3) {
                        settings._iDisplayStart = oldStart;
                        data3.start = oldStart;
                    });
                    setTimeout(function () { dt.ajax.reload(null, false); }, 0);
                    return false;
                });
            });
            dt.ajax.reload(null, false);
        };
    }

    function buildButtons(title, colCount) {
        var file = slug(title) + ' ' + today();
        var excel = {
            extend: 'excelHtml5', text: LANGUAGE.buttons.excel, className: 'btn btn-sm btn-outline-success',
            title: title, filename: file, exportOptions: { columns: ':visible.dru-export' },
        };
        var pdf = {
            extend: 'pdfHtml5', text: LANGUAGE.buttons.pdf, className: 'btn btn-sm btn-outline-danger',
            title: title, filename: file, orientation: 'landscape', pageSize: colCount > 9 ? 'A3' : 'A4',
            exportOptions: { columns: ':visible.dru-export' },
            customize: function (doc) {
                doc.defaultStyle.fontSize = colCount > 9 ? 7 : 8;
                doc.styles.tableHeader.fontSize = colCount > 9 ? 7 : 8;
                doc.styles.tableHeader.fillColor = '#4a5568';
                doc.pageMargins = [20, 30, 20, 30];
            },
        };
        excel.action = exportAllAction(DataTable.ext.buttons.excelHtml5.action);
        pdf.action = exportAllAction(DataTable.ext.buttons.pdfHtml5.action);
        return [excel, pdf];
    }

    function debounce(fn, ms) {
        var t;
        return function () { var a = arguments, s = this; clearTimeout(t); t = setTimeout(function () { fn.apply(s, a); }, ms); };
    }

    // Filter row under the header: a text box per data column, or a select where the values are a short list.
    function addFilterRow(api, extra) {
        var $thead = $(api.table().header());
        if ($thead.find('tr.dru-dt-filters').length) return;
        var serverSide = api.settings()[0].oFeatures.bServerSide;
        var selects = extra.selects || {};
        var $row = $('<tr class="dru-dt-filters"></tr>');

        api.columns().every(function (idx) {
            var column = this;
            if (!column.visible()) return;
            var info = colInfo(api, idx);
            var $cell = $('<th></th>');
            $row.append($cell);
            if (info.action || info.index || !info.searchable || extra.noFilter && extra.noFilter.indexOf(idx) !== -1) return;

            var options = selects[idx] || (info.data && selects[info.data]);
            if (!options && !serverSide) {
                // Client-side: a short fixed list of values gets a select.
                var seen = {};
                column.data().each(function (v) {
                    var t = $.trim(new DOMParser().parseFromString(v == null ? '' : String(v), 'text/html').body.textContent || '');
                    if (t !== '') seen[t] = true;
                });
                var values = Object.keys(seen);
                var rows = api.rows().count();
                if (values.length > 1 && values.length <= 8 && rows > values.length) options = values.sort();
            }

            var label = 'Filter ' + (info.title || 'lajur');
            if (options) {
                var $sel = $('<select class="form-select form-select-sm dru-dt-filter"></select>').attr('aria-label', label);
                $sel.append($('<option value=""></option>').text('Semua'));
                $.each(options, function (i, o) {
                    var value = typeof o === 'object' ? o.value : o;
                    var text = typeof o === 'object' ? o.label : o;
                    $sel.append($('<option></option>').attr('value', value).attr('data-regex', o && o.regex ? '1' : '').text(text));
                });
                $sel.on('change', function () {
                    var v = $(this).val();
                    // Server-side: options marked regex are sent as columns[i][search][regex]=true (exact matches like ^active$).
                    if (serverSide) column.search(v, $(this).find(':selected').attr('data-regex') === '1', false).draw();
                    else column.search(v ? '^' + DataTable.util.escapeRegex(v) + '$' : '', true, false).draw();
                });
                $cell.append($sel);
            } else {
                var $in = $('<input type="search" class="form-control form-control-sm dru-dt-filter" placeholder="Filter…">').attr('aria-label', label);
                $in.on('input', debounce(function () {
                    if (column.search() !== this.value) column.search(this.value).draw();
                }, serverSide ? 450 : 150));
                $cell.append($in);
            }
        });

        // Clicks in the filter row must not sort the column.
        $row.on('click keydown', 'th, input, select', function (e) { e.stopPropagation(); });
        $thead.append($row);
    }

    function markExportColumns(api) {
        api.columns().every(function (idx) {
            var info = colInfo(api, idx);
            var $h = $(api.column(idx).header());
            $h.toggleClass('dru-export', !info.action);
        });
    }

    window.initDruTable = function (selector, options, extra) {
        options = $.extend({}, options || {});
        // Extra settings can also sit in options.dru (handy when editing an existing options object).
        extra = $.extend({}, options.dru || {}, extra || {});
        delete options.dru;
        var $table = $(selector);
        if (!$table.length) return null;
        var title = extra.title || pageTitle($table);
        var userInit = options.initComplete;
        var colCount = $table.find('thead tr').first().children().length;
        var searching = options.searching !== false && options.bFilter !== false;

        var defaults = {
            language: LANGUAGE,
            processing: true,
            autoWidth: false,
            pageLength: 25,
            lengthMenu: [10, 25, 50, 100],
            layout: {
                topStart: ['pageLength', 'buttons'],
                topEnd: searching ? 'search' : null,
                bottomStart: 'info',
                bottomEnd: 'paging',
            },
            buttons: buildButtons(title, colCount),
        };
        // Old pages hid parts with bLengthChange/bInfo: keep that, still offer export.
        if (options.bLengthChange === false || options.lengthChange === false) defaults.layout.topStart = ['buttons'];
        if (options.bInfo === false || options.info === false) defaults.layout.bottomStart = null;

        var settings = $.extend(true, {}, defaults, options);
        settings.language = $.extend(true, {}, LANGUAGE, options.language || {});
        if (options.language && options.language.search === '') settings.language.search = LANGUAGE.search;
        settings.initComplete = function (s, json) {
            var api = this.api();
            markExportColumns(api);
            if (searching && extra.filters !== false) addFilterRow(api, extra);
            if (typeof userInit === 'function') userInit.call(this, s, json);
        };

        $table.addClass('dru-dt');
        return $table.DataTable(settings);
    };
})(window, window.jQuery);
