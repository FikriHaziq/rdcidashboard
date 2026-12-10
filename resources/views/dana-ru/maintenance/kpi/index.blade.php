@component("layouts.app")
@slot("module") Maintenance @endslot
@slot("submodule") KPI @endslot
@include('dana-ru.partials.datatables')
@push('custom-css')
<link href="{{ asset('theme/css/dru-dashboard.css') }}?v=36" rel="stylesheet" />
@endpush
@slot("content")
{{-- Maintenance · KPI list. Styled from dru-dashboard.css: reuses the Maintenance User/Faculty list styles (.dd-us pills + edit button, .dd-fa delete button)
     under .dd-kp. #datatable and its initDruTable (dru.selects Active/Not Active filter, ajax, columns, columnDefs) are unchanged; deleteData()
     keep their URLs (text in Malay). Pills and buttons come from DatatableController::kpi and are restyled in CSS only. --}}
<div class="dru-dash dd-us dd-fa dd-kp dd-kp-kpi">
@include('dana-ru.dashboard.partials.header', [
    'eyebrow' => 'Dana RU · Maintenance',
    'title' => 'KPI',
    'subtitle' => 'Senarai KPI yang digunakan dalam Dana RU, termasuk status aktif.',
    'filter' => false,
    'below' => 'dana-ru.maintenance.kpi.partials.index-actions',
])
<x-dru.dash-card class="dd-results dd-us-results dd-fa-results dd-kp-results intro-y" title="Senarai KPI" subtitle="Cari, Filter mengikut status aktif, dan klik butang edit atau padam pada setiap baris.">
    <div class="dd-results-wrap" id="hoverable-table">
        <table class="table table-hover compact w-full" id="datatable">
            <thead>
                <tr>
                    <th class="whitespace-nowrap">#</th>
                    <th class="whitespace-nowrap">TITLE</th>
                    <th class="whitespace-nowrap">STATUS</th>
                    <th class="whitespace-nowrap">CREATED AT</th>
                    <th class="whitespace-nowrap">UPDATED AT</th>
                    <th class="whitespace-nowrap"><span class="visually-hidden">Tindakan</span></th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>
</x-dru.dash-card>
</div>
@endslot
@push('custom-js')
<script>
    initDruTable('#datatable', {
        dru: {selects: {"status_label": [{label: "Active", value: "^Y$", regex: true}, {label: "Not Active", value: "^N$", regex: true}]}},
        processing: true,
        serverSide: true,
        ajax: {
            "url": "/dana-ru/maintenance/kpi",
            "type": "GET",
            "headers": {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
        },
        columns: [
            {data: 'DT_RowIndex',name: 'DT_RowIndex'},
            {data: 'title',name: 'title'},
            {data: 'status_label',name: 'active'},
            {data: 'created_at',name: 'created_at'},
            {data: 'updated_at',name: 'updated_at'},
            {data: 'action',name: 'action', searchable: false},
        ],
        columnDefs: [
            {className: "text-center", targets: [0,2,5]}
        ]
    });

    function deleteData(id) {
        swal({
            title: 'Padam KPI ini?',
            text: "Data KPI ini akan dipadam.",
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, padam',
            cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.value) {
                    window.location.href = window.location.origin + '/dana-ru/maintenance/kpi/delete/'+id;
                    swal({
                        title: 'Memproses',
                        text: "Proses ini mungkin mengambil masa beberapa minit.",
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        allowEnterKey: false,
                    });
                    swal.showLoading();
                }
        })
    }
</script>
@endpush
@endcomponent