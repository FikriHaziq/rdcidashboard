@component("layouts.app")
@slot("module") Maintenance @endslot
@slot("submodule") Faculty @endslot
@include('dana-ru.partials.datatables')
@push('custom-css')
<link href="{{ asset('theme/css/dru-dashboard.css') }}?v=33" rel="stylesheet" />
@endpush
@slot("content")
{{-- Maintenance · Faculty list. Styled from dru-dashboard.css: reuses the Maintenance User list styles (.dd-us / .dd-us-results: results card, soft pills,
     compact edit button) plus .dd-fa for the create button, delete button and parent link. #datatable and its initDruTable (dru.selects status filter, ajax,
     columns, columnDefs) are unchanged; the pills and buttons come from DatatableController::faculty and are restyled in CSS only. --}}
<div class="dru-dash dd-us dd-fa">
@include('dana-ru.dashboard.partials.header', [
    'eyebrow' => 'Dana RU · Maintenance',
    'title' => 'Fakulti',
    'subtitle' => 'Senarai fakulti / PTJ yang digunakan dalam Dana RU, termasuk kod asal dan fakulti induk.',
    'filter' => false,
    'below' => 'dana-ru.maintenance.faculty.partials.index-actions',
])
<x-dru.dash-card class="dd-results dd-us-results dd-fa-results intro-y" title="Senarai Fakulti" subtitle="Cari, Filter mengikut status, dan klik butang edit atau padam pada setiap baris.">
    <div class="dd-results-wrap" id="hoverable-table">
        <table class="table table-hover compact w-full" id="datatable">
            <thead>
                <tr>
                    <th class="whitespace-nowrap">#</th>
                    <th class="whitespace-nowrap">KOD FAKULTI</th>
                    <th class="whitespace-nowrap">KOD ASAL FAKULTI</th>
                    <th class="whitespace-nowrap">NAMA</th>
                    <th class="whitespace-nowrap">DESKRIPSI</th>
                    <th class="whitespace-nowrap">FAKULTI INDUK</th>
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
            "url": "/dana-ru/maintenance/faculty",
            "type": "GET",
            "headers": {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
        },
        columns: [
            {data: 'DT_RowIndex',name: 'DT_RowIndex'},
            {data: 'code',name: 'code'},
            {data: 'original_code',name: 'original_code'},
            {data: 'f_name',name: 'f_name'},
            {data: 'f_desc',name: 'f_desc'},
            {data: 'main_faculty',name: 'p_faculty'},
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
            title: 'Padam fakulti ini?',
            text: "Data fakulti ini akan dipadam.",
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, padam',
            cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.value) {
                    window.location.href = window.location.origin + '/dana-ru/maintenance/faculty/delete/'+id;
                    swal({
                        title: 'Memproses',
                        text: "Sila tunggu sebentar.",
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