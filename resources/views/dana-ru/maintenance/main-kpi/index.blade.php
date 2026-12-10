@component("layouts.app")
@slot("module") Maintenance @endslot
@slot("submodule") Asas Agihan @endslot
@include('dana-ru.partials.datatables')
@push('custom-css')
<link href="{{ asset('theme/css/dru-dashboard.css') }}?v=36" rel="stylesheet" />
@endpush
@slot("content")
{{-- Maintenance · Asas Agihan list. Styled from dru-dashboard.css: reuses the Maintenance User/Faculty list styles (.dd-us pills + edit button, .dd-fa delete button) + the copy-to-KPI button
     under .dd-kp. #datatable and its initDruTable (dru.selects Active/Not Active filter, ajax, columns, columnDefs, drawCallback) are unchanged; copyToKPI() / deleteData()
     keep their URLs (text in Malay). Pills and buttons come from DatatableController::mainKpi and are restyled in CSS only. --}}
<div class="dru-dash dd-us dd-fa dd-kp dd-kp-aa">
@include('dana-ru.dashboard.partials.header', [
    'eyebrow' => 'Dana RU · Maintenance',
    'title' => 'Asas Agihan',
    'subtitle' => 'Senarai asas agihan yang digunakan untuk pengiraan agihan, termasuk status aktif.',
    'filter' => false,
    'below' => 'dana-ru.maintenance.main-kpi.partials.index-actions',
])
<x-dru.dash-card class="dd-results dd-us-results dd-fa-results dd-kp-results intro-y" title="Senarai Asas Agihan" subtitle="Cari, Filter mengikut status aktif, dan klik butang pada setiap baris untuk simpan sebagai KPI, edit atau padam.">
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
<script src="https://unpkg.com/tippy.js@6"></script>
<script>
    initDruTable('#datatable', {
        dru: {selects: {"status_label": [{label: "Active", value: "^Y$", regex: true}, {label: "Not Active", value: "^N$", regex: true}]}},
        processing: true,
        serverSide: true,
        ajax: {
            "url": "/dana-ru/maintenance/asas-agihan",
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
        ],
        drawCallback: function(settings) {
            // Re-initialize tooltip after table redraw
            tippy('[data-toggle="tooltip"]');
        }
    });

    function copyToKPI(title) {
        var data = new FormData();
        data.append("title", title);
        $.ajax({
            url: "/ajax/copy-to-kpi/",
            cache: false,
            contentType: false,
            processData: false,
            data: data,
            type: "post",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(res) {
                toastr_alert('success', 'KPI telah berjaya disimpan.')
            },
            error: function(data) {
                toastr_alert('error', 'Ralat berlaku. Sila cuba lagi.')
            }
        });
    }

    function deleteData(id) {
        swal({
            title: 'Padam asas agihan ini?',
            text: "Data asas agihan ini akan dipadam.",
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, padam',
            cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.value) {
                    window.location.href = window.location.origin + '/dana-ru/maintenance/asas-agihan/delete/'+id;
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