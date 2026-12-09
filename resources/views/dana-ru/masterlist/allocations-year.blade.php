@component("layouts.app")
@slot("module") Masterlist @endslot
@slot("submodule") Allocation @endslot
@include('dana-ru.partials.datatables')
@push('custom-css')
<link href="{{ asset('theme/css/dru-dashboard.css') }}?v=30" rel="stylesheet" />
<link href="https://unpkg.com/filepond/dist/filepond.css" rel="stylesheet">
@endpush
@slot("content")
{{-- Masterlist Allocation by year. Styled from dru-dashboard.css ("Masterlist", .dd-ml). Layout, classes and labels only: the year switch keeps x-title's
     select/options/onchange (partials/year-switch), the processData onclicks (partials/year-actions), #datatable and its initDruTable/ajax/columns/createdRow,
     and both @if alerts are unchanged. The eyebrow links back to the Allocation page. --}}
<div class="dru-dash dd-pa dd-ml dd-ml-yearpage">
@include('dana-ru.dashboard.partials.header', [
    'eyebrow' => '← Dana RU · Masterlist',
    'eyebrowHref' => route('dana-ru.masterlist.allocation'),
    'title' => 'Allocation ' . $year,
    'subtitle' => 'Data peruntukan masterlist bagi tahun ini. Proses tabung induk dan tabung agihan selepas import.',
    'filter' => 'dana-ru.masterlist.partials.year-switch',
    'below' => 'dana-ru.masterlist.partials.year-actions',
])
<div class="dd-ml-alerts">
    @if(!optional($allocations_year)->allocation_main_fund_status)
    <div class="intro-y">
        <div class="alert dd-pa-alert dd-pa-alert--warn alert-dismissible fade show d-flex align-items-center" role="alert">
            <i data-feather="archive" class="w-5 h-5 me-2"></i>
            <span>Terdapat beberapa data untuk tabung induk yang belum diproses.</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"> <i data-feather="x" class="w-4 h-4"></i> </button>
        </div>
    </div>
    @endif
    @if(!optional($allocations_year)->allocation_dist_fund_status)
    <div class="intro-y">
        <div class="alert dd-pa-alert dd-ml-alert--info alert-dismissible fade show d-flex align-items-center" role="alert">
            <i data-feather="briefcase" class="w-5 h-5 me-2"></i>
            <span>Terdapat beberapa tabung agihan yang belum diproses.</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"> <i data-feather="x" class="w-4 h-4"></i> </button>
        </div>
    </div>
    @endif
</div>
<x-dru.dash-card class="dd-results dd-ml-results intro-y" title="Data Allocation {{ $year }}" subtitle="Senarai peruntukan mengikut tabung induk, PTJ dan projek.">
    <div class="dd-ml-legendrow" role="note">
        <span class="bg-warning bg-opacity-20 dd-ml-swatch" aria-hidden="true"></span>
        <span>Terdapat beberapa data yang masih belum dikemaskini.</span>
    </div>
    <div class="dd-results-wrap" id="hoverable-table">
        <table class="table table-hover compact w-full" id="datatable">
            <thead>
                <tr>
                    <th class="whitespace-nowrap">#</th>
                    <th class="whitespace-nowrap">YEAR</th>
                    <th class="whitespace-nowrap">TABUNG INDUK</th>
                    <th class="whitespace-nowrap">PROGRAM</th>
                    <th class="whitespace-nowrap">BPKI</th>
                    <th class="whitespace-nowrap">PTJ</th>
                    <th class="whitespace-nowrap">KOD PTJ</th>
                    <th class="whitespace-nowrap">PROJECT</th>
                    <th class="whitespace-nowrap">SUB PROJECT</th>
                    <th class="whitespace-nowrap">JENIS AGIHAN</th>
                    <th class="whitespace-nowrap">EXPENDITURE TYPE</th>
                    <th class="whitespace-nowrap">AMOUNT (RM)</th>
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
    let year = {!! $year !!};
    initDruTable('#datatable', {
        processing: true,
        serverSide: true,
        ajax: {
            "url": "/dana-ru/masterlist/allocation/year/"+year,
            "type": "GET",
            "headers": {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
        },
        columns: [
            {data: 'DT_RowIndex',name: 'DT_RowIndex'},
            {data: 'year',name: 'year'},
            {data: 'dmf_code',name: 'tabung_induk'},
            {data: 'program',name: 'program'},
            {data: 'bpki',name: 'bpki'},
            {data: 'faculty_short',name: 'ptj'},
            {data: 'faculty_code',name: 'f_original_code'},
            {data: 'project',name: 'project'},
            {data: 'sub_project',name: 'sub_project'},
            {data: 'jenis_agihan',name: 'jenis_agihan'},
            {data: 'expenditure_type',name: 'expenditure_type'},
            {data: 'mda_amount',name: 'amount'},
        ],
        createdRow: function (row, data, dataIndex) {
            if (data.dmf_id && data.dmf_is_draft != 1 && data.dmf_status && data.f_id) {}
            else $(row).addClass('bg-warning bg-opacity-20');          
        }
    });

    function processData(fund_type, type, year) {
        swal({
            title: 'Confirm?',
            text: "Are you sure to process the data?",
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, process it!'
            }).then((result) => {
                if (result.value) {
                    window.location.href = window.location.origin + '/dana-ru/masterlist/process/'+ fund_type +'/' + type +'/' + year;
                    swal({
                        title: 'Processing',
                        text: "It might take a few minutes to process.",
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