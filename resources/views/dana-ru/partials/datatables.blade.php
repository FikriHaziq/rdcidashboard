{{--
    Dana RU datatables: DataTables 2 (Bootstrap 5 styling) + Buttons (Excel/PDF) + the initDruTable() helper.
    Include once near the top of a Dana RU view (before its own @push('custom-js')):
        @include('dana-ru.partials.datatables')
    then init each table with initDruTable(selector, dataTablesOptions, { title: '...' }) — see public/js/dana-ru/datatables.js.
--}}
@once
@push('custom-css')
<link href="https://cdn.datatables.net/2.3.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/buttons/3.2.6/css/buttons.bootstrap5.min.css" rel="stylesheet">
<style>
    /* Same look on every Dana RU table */
    div.dt-container { font-size: .875rem; }
    div.dt-container .dt-layout-row { margin: .5rem 0; gap: .5rem; flex-wrap: wrap; }
    div.dt-container .dt-layout-table .dt-layout-cell { overflow-x: auto; max-width: 100%; }
    div.dt-container .dt-search input { min-width: 14rem; }
    div.dt-container .dt-buttons { margin-left: .75rem; gap: .25rem; }
    div.dt-container .dt-buttons { display: inline-flex; width: auto; flex-wrap: nowrap; }
    div.dt-container .dt-buttons .btn { border-radius: .375rem !important; flex: 0 0 auto; width: auto; min-width: 4.5rem; }
    table.dru-dt thead tr.dru-dt-filters th { background: #f1f5f9; padding: .35rem .4rem; font-weight: normal; }
    table.dru-dt thead tr.dru-dt-filters .form-control,
    table.dru-dt thead tr.dru-dt-filters .form-select { min-width: 6rem; font-size: .8rem; padding-top: .2rem; padding-bottom: .2rem; }
    div.dt-container div.dt-processing { z-index: 30; }
    div.dt-container div.dt-processing > div:last-child { display: none; } /* DataTables 2 dots; the Malay text is enough */
</style>
@endpush
@push('custom-js')
<script src="https://cdn.datatables.net/2.3.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.3.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.6/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.6/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.6/js/buttons.html5.min.js"></script>
<script src="{{ asset('js/dana-ru/datatables.js') }}?v=2"></script>
@endpush
@endonce
