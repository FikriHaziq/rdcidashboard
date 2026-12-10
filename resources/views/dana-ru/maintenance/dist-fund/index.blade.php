@component("layouts.app")
@slot("module") Maintenance @endslot
@slot("submodule") Tabung Agihan @endslot
@include('dana-ru.partials.datatables')
@push('custom-css')
<link href="{{ asset('theme/css/dru-dashboard.css') }}?v=35" rel="stylesheet" />
@endpush
@slot("content")
{{-- Maintenance · Tabung Agihan list. Styled from dru-dashboard.css: reuses the Maintenance User/Faculty/Tabung Induk list styles (.dd-us pills + edit button,
     .dd-fa delete button and links, .dd-ti legend and red/amber rows) plus .dd-ta for the Temporary pill and the missing faculty / tabung induk links.
     #datatable and its initDruTable (dru.selects Draft/Done and Active/Not Active/Temporary filters, ajax, columns, columnDefs, createdRow) are unchanged;
     activate() / deleteData() keep their URLs (text in Malay). Pills and buttons come from DatatableController::distFund and are restyled in CSS only. --}}
<div class="dru-dash dd-us dd-fa dd-ti dd-ta">
@include('dana-ru.dashboard.partials.header', [
    'eyebrow' => 'Dana RU · Maintenance',
    'title' => 'Tabung Agihan',
    'subtitle' => 'Senarai tabung agihan mengikut fakulti, projek dan tabung induk, termasuk status migrasi (Draft / Done) dan status aktif.',
    'filter' => false,
    'below' => 'dana-ru.maintenance.dist-fund.partials.index-actions',
])
<x-dru.dash-card class="dd-results dd-us-results dd-fa-results dd-ti-results dd-ta-results intro-y" title="Senarai Tabung Agihan" subtitle="Cari, Filter mengikut status migrasi atau status aktif, dan klik butang edit atau padam pada setiap baris.">
    <div class="dd-ti-legend" role="note">
        <span class="dd-ti-legenditem"><span class="bg-theme-6 bg-opacity-20 dd-ti-swatch dd-ti-swatch--bad" aria-hidden="true"></span><span>Tabung agihan masih belum mempunyai fakulti atau tabung induk.</span></span>
        <span class="dd-ti-legenditem"><span class="bg-warning bg-opacity-20 dd-ti-swatch" aria-hidden="true"></span><span>Tabung agihan masih berstatus draft.</span></span>
    </div>
    <div class="dd-results-wrap" id="hoverable-table">
        <table class="table table-hover compact w-full" id="datatable">
            <thead>
                <tr>
                    <th class="whitespace-nowrap">#</th>
                    <th class="whitespace-nowrap">TITLE</th>
                    <th class="whitespace-nowrap">PROGRAM</th>
                    <th class="whitespace-nowrap">BPKI</th>
                    <th class="whitespace-nowrap">FAKULTY</th>
                    <th class="whitespace-nowrap">PROJECT</th>
                    <th class="whitespace-nowrap">SUBPROJECT</th>
                    <th class="whitespace-nowrap">TABUNG INDUK</th>
                    <th class="whitespace-nowrap">MIGRATION STATUS</th>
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
        dru: {selects: {"draft": [{label: "Draft", value: "^1$", regex: true}, {label: "Done", value: "^0$", regex: true}], "status_label": [{label: "Active", value: "^active$", regex: true}, {label: "Not Active", value: "^not-active$", regex: true}, {label: "Temporary", value: "^temp$", regex: true}]}},
        processing: true,
        serverSide: true,
        ajax: {
            "url": "/dana-ru/maintenance/tabung-agihan",
            "type": "GET",
            "headers": {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
        },
        columns: [
            {data: 'DT_RowIndex',name: 'DT_RowIndex'},
            {data: 'title',name: 'title'},
            {data: 'program',name: 'program'},
            {data: 'bpki',name: 'bpki'},
            {data: 'faculty',name: 'f_original_code'},
            {data: 'ddf_code',name: 'ddf_code'},
            {data: 'ddf_code_2',name: 'ddf_code_2'},
            {data: 'tabung_induk',name: 'dmf_code'},
            {data: 'draft',name: 'ddf_is_draft'},
            {data: 'status_label',name: 'ddf_status'},
            {data: 'ddf_created_at',name: 'ddf_created_at'},
            {data: 'ddf_updated_at',name: 'ddf_updated_at'},
            {data: 'action',name: 'action', searchable: false},
            //hidden column
            {data: 'ddf_is_draft',name: 'ddf_is_draft', visible: false},
        ],
        columnDefs: [
            {className: "text-center", targets: [0,1,3,4,5,6,7,8,9]}
        ],
        createdRow: function (row, data, dataIndex) {
            if (!data.f_code || !data.dmf_code){
                $(row).addClass('bg-theme-6 bg-opacity-20');
            }
            else if (data.ddf_is_draft == 1) {
                $(row).addClass('bg-warning bg-opacity-20');
            }
        }
    });

    function activate() {
        swal({
            title: 'Aktifkan semua?',
            text: "Semua tabung agihan akan diaktifkan.",
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, aktifkan',
            cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.value) {
                    window.location.href = window.location.origin + '/dana-ru/maintenance/tabung-agihan/activate-all';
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

    function deleteData(id) {
        swal({
            title: 'Padam tabung agihan ini?',
            text: "Data tabung agihan ini akan dipadam.",
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, padam',
            cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.value) {
                    window.location.href = window.location.origin + '/dana-ru/maintenance/tabung-agihan/delete/'+id;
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