@component("layouts.app")
@slot("module") Maintenance @endslot
@slot("submodule") Tabung Induk @endslot
@include('dana-ru.partials.datatables')
@push('custom-css')
<link href="{{ asset('theme/css/dru-dashboard.css') }}?v=36" rel="stylesheet" />
@endpush
@slot("content")
{{-- Maintenance · Tabung Induk list. Styled from dru-dashboard.css: reuses the Maintenance User/Faculty list styles (.dd-us .dd-us-results pills + edit button,
     .dd-fa delete button) plus .dd-ti for the two-colour legend and the no-program row. #datatable and its initDruTable (dru.selects Draft/Done and Active/Not Active
     filters, ajax, columns, columnDefs, createdRow) are unchanged; activate() / deleteData() keep their URLs (text in Malay). Pills and buttons come from
     DatatableController::mainFund and are restyled in CSS only. --}}
<div class="dru-dash dd-us dd-fa dd-ti">
@include('dana-ru.dashboard.partials.header', [
    'eyebrow' => 'Dana RU · Maintenance',
    'title' => 'Tabung Induk',
    'subtitle' => 'Senarai tabung induk mengikut program dan BPKI, termasuk status migrasi (Draft / Done) dan status aktif.',
    'filter' => false,
    'below' => 'dana-ru.maintenance.main-fund.partials.index-actions',
])
<x-dru.dash-card class="dd-results dd-us-results dd-fa-results dd-ti-results intro-y" title="Senarai Tabung Induk" subtitle="Cari, Filter mengikut status migrasi atau status aktif, dan klik butang edit atau padam pada setiap baris.">
    <div class="dd-ti-legend" role="note">
        <span class="dd-ti-legenditem"><span class="bg-theme-6 bg-opacity-20 dd-ti-swatch dd-ti-swatch--bad" aria-hidden="true"></span><span>Tabung induk masih belum mempunyai program.</span></span>
        <span class="dd-ti-legenditem"><span class="bg-warning bg-opacity-20 dd-ti-swatch" aria-hidden="true"></span><span>Tabung induk masih berstatus draft.</span></span>
    </div>
    <div class="dd-results-wrap" id="hoverable-table">
        <table class="table table-hover compact w-full" id="datatable">
            <thead>
                <tr>
                    <th class="whitespace-nowrap">#</th>
                    <th class="whitespace-nowrap">PROGRAM</th>
                    <th class="whitespace-nowrap">BPKI</th>
                    <th class="whitespace-nowrap">CODE</th>
                    <th class="whitespace-nowrap">NAME</th>
                    <th class="whitespace-nowrap">YEAR</th>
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
        dru: {selects: {"draft": [{label: "Draft", value: "^1$", regex: true}, {label: "Done", value: "^0$", regex: true}], "status_label": [{label: "Active", value: "^active$", regex: true}, {label: "Not Active", value: "^(?!active$)", regex: true}]}},
        processing: true,
        serverSide: true,
        ajax: {
            "url": "/dana-ru/maintenance/tabung-induk",
            "type": "GET",
            "headers": {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
        },
        columns: [
            {data: 'DT_RowIndex',name: 'DT_RowIndex'},
            {data: 'program',name: 'program'},
            {data: 'bpki',name: 'bpki'},
            {data: 'dmf_code',name: 'dmf_code'},
            {data: 'dmf_name',name: 'dmf_name'},
            {data: 'applied_year',name: 'year'},
            {data: 'draft',name: 'is_draft'},
            {data: 'status_label',name: 'status'},
            {data: 'dmf_created_at',name: 'dmf_created_at'},
            {data: 'dmf_updated_at',name: 'dmf_updated_at'},
            {data: 'action',name: 'action', searchable: false},
            //hidden column
            {data: 'is_draft',name: 'is_draft', visible: false},
        ],
        columnDefs: [
            {className: "text-center", targets: [0,1,2,4,5,6,7,8]}
        ],
        createdRow: function (row, data, dataIndex) {
            if (!data.program){
                $(row).addClass('bg-theme-6 bg-opacity-20');
            }
            else if (data.is_draft == 1) {
                $(row).addClass('bg-warning bg-opacity-20');
            }
        }
    });

    function activate() {
        swal({
            title: 'Aktifkan semua?',
            text: "Semua tabung induk akan diaktifkan.",
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, aktifkan',
            cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.value) {
                    window.location.href = window.location.origin + '/dana-ru/maintenance/tabung-induk/activate-all';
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
            title: 'Padam tabung induk ini?',
            text: "Data tabung induk ini akan dipadam.",
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, padam',
            cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.value) {
                    window.location.href = window.location.origin + '/dana-ru/maintenance/tabung-induk/delete/'+id;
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