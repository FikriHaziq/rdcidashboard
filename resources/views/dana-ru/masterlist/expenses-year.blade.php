@component("layouts.app")
@slot("module") Masterlist @endslot
@slot("submodule") Expenses @endslot
@include('dana-ru.partials.datatables')
@push('custom-css')
<link href="{{ asset('theme/css/dru-dashboard.css') }}?v=36" rel="stylesheet" />
<link href="https://unpkg.com/filepond/dist/filepond.css" rel="stylesheet">
@endpush
@slot("content")
{{-- Masterlist Expenses by year. Same look as the Allocation year page (dru-dashboard.css, .dd-ml). Layout, classes and labels only: the year switch keeps x-title's
     select/options/onchange (partials/year-switch with $yearRoute), #datatable and its initDruTable/ajax/columns/createdRow are unchanged. No button calls
     processData() on this page (as before). The eyebrow links back to the Expenses page. --}}
<div class="dru-dash dd-pa dd-ml dd-ml-yearpage">
@include('dana-ru.dashboard.partials.header', [
    'eyebrow' => '← Dana RU · Masterlist',
    'eyebrowHref' => route('dana-ru.masterlist.expenses'),
    'title' => 'Perbelanjaan ' . $year,
    'subtitle' => 'Data perbelanjaan masterlist bagi tahun ini mengikut pusat kos, PTJ, projek dan bulan.',
    'filter' => 'dana-ru.masterlist.partials.year-switch',
    'yearRoute' => 'dana-ru.masterlist.expenses.year',
])
<x-dru.dash-card class="dd-results dd-ml-results intro-y" title="Data Perbelanjaan {{ $year }}" subtitle="Senarai transaksi perbelanjaan dan tabung induk masing-masing.">
    <div class="dd-ml-legendrow" role="note">
        <span class="dd-ml-legenditem"><span class="bg-theme-6 bg-opacity-20 dd-ml-swatch dd-ml-swatch--bad" aria-hidden="true"></span><span>Tabung induk tidak wujud</span></span>
        <span class="dd-ml-legenditem"><span class="bg-warning bg-opacity-20 dd-ml-swatch" aria-hidden="true"></span><span>Terdapat data fakulti atau tabung induk yang masih belum dikemaskini.</span></span>
    </div>
    <div class="dd-results-wrap" id="hoverable-table">
        <table class="table table-hover compact w-full" id="datatable">
            <thead>
                <tr>
                    <th class="whitespace-nowrap">#</th>
                    <th class="whitespace-nowrap">PUSAT KOS</th>
                    <th class="whitespace-nowrap">JENIS AGIHAN</th>
                    <th class="whitespace-nowrap">PTJ</th>
                    <th class="whitespace-nowrap">PROJECT</th>
                    <th class="whitespace-nowrap">SUB PROJECT</th>
                    <th class="whitespace-nowrap">SODO</th>
                    <th class="whitespace-nowrap">MONTH</th>
                    <th class="whitespace-nowrap">AMOUNT (RM)</th>
                    <th class="whitespace-nowrap">TABUNG INDUK</th>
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
            "url": "/dana-ru/masterlist/expenses/year/"+year,
            "type": "GET",
            "headers": {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
        },
        columns: [
            {data: 'DT_RowIndex',name: 'DT_RowIndex'},
            {data: 'pusat_kos',name: 'pusat_kos'},
            {data: 'jenis_agihan',name: 'jenis_agihan'},
            {data: 'faculty_code',name: 'f_original_code'},
            {data: 'project',name: 'project'},
            {data: 'sub_project',name: 'sub_project'},
            {data: 'sodo',name: 'sodo'},
            {data: 'month',name: 'month'},
            {data: 'mde_amount',name: 'amount'},
            {data: 'tabung_induk',name: 'formula_tabung_induk'},
        ],
        createdRow: function (row, data, dataIndex) {
            if(!data.dmf_id) $(row).addClass('bg-theme-6 bg-opacity-20');
            else if (data.dmf_id && data.dmf_is_draft != 1 && data.dmf_status && data.f_id) {}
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