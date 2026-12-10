@component("layouts.app")
@slot("module") Maintenance @endslot
@slot("submodule") User @endslot
@include('dana-ru.partials.datatables')
@push('custom-css')
<link href="{{ asset('theme/css/dru-dashboard.css') }}?v=37" rel="stylesheet" />
@endpush
@slot("content")
{{-- Maintenance · User list. Styled from dru-dashboard.css ("Maintenance User", .dd-us, on top of the Carian results card). Layout, classes and labels only:
     #datatable and its initDruTable (dru.selects filters, ajax, columns, columnDefs, createdRow pending highlight) are unchanged; the status / role pills and the
     edit button come from DatatableController::userList and are restyled in CSS only. --}}
<div class="dru-dash dd-us">
@include('dana-ru.dashboard.partials.header', [
    'eyebrow' => 'Dana RU · Maintenance',
    'title' => 'Pengguna',
    'subtitle' => 'Senarai pengguna Dana RU. Sahkan pengguna baharu dan tetapkan peranan sistem mereka.',
    'filter' => false,
])
<x-dru.dash-card class="dd-results dd-us-results intro-y" title="Senarai Pengguna" subtitle="Cari, Filter mengikut status atau peranan sistem, dan klik butang edit untuk kemas kini pengguna.">
    <div class="dd-us-legend" role="note">
        <span class="bg-warning bg-opacity-20 dd-us-swatch" aria-hidden="true"></span>
        <span>Pengguna yang masih belum disahkan (Pending).</span>
    </div>
    <div class="dd-results-wrap" id="hoverable-table">
        <table class="table table-hover compact w-full" id="datatable">
            <thead>
                <tr>
                    <th class="whitespace-nowrap">#</th>
                    <th class="whitespace-nowrap">NAME</th>
                    <th class="whitespace-nowrap">EMAIL</th>
                    <th class="whitespace-nowrap">STAFF ID</th>
                    <th class="whitespace-nowrap">FACULTY</th>
                    <th class="whitespace-nowrap">ROLE</th>
                    <th class="whitespace-nowrap">SYSTEM ROLE</th>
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
        dru: {selects: {"status_label": [{label: "Verified", value: "^verified$", regex: true}, {label: "Pending", value: "^(?!verified$)", regex: true}], "system_role_label": [{label: "super_admin", value: "^super_admin$", regex: true}, {label: "admin", value: "^admin$", regex: true}, {label: "faculty", value: "^faculty$", regex: true}]}},
        processing: true,
        serverSide: true,
        ajax: {
            "url": "/dana-ru/maintenance/user",
            "type": "GET",
            "headers": {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
        },
        columns: [
            {data: 'DT_RowIndex',name: 'DT_RowIndex'},
            {data: 'name',name: 'name'},
            {data: 'email',name: 'email'},
            {data: 'staff_id',name: 'staff_id'},
            {data: 'faculty_code',name: 'faculty_code'},
            {data: 'role_label',name: 'role_radis'},
            {data: 'system_role_label',name: 'role'},
            {data: 'status_label',name: 'status'},
            {data: 'created_at',name: 'created_at'},
            {data: 'updated_at',name: 'updated_at'},
            {data: 'action',name: 'action', searchable: false},
        ],
        columnDefs: [
            {className: "text-center", targets: [0,1,2,4,5,6,7,8]}
        ],
        createdRow: function (row, data, dataIndex) {
            if (data.status != 'verified'){
                $(row).addClass('bg-warning bg-opacity-20');
            }
        }
    });

</script>
@endpush
@endcomponent