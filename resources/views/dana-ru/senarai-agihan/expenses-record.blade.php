@component("layouts.app")
@slot("module") Dana RU @endslot
@slot("submodule") Rekod Perbelanjaan @endslot
@include('dana-ru.partials.datatables')
@push('custom-css')
<link href="{{ asset('theme/css/dru-dashboard.css') }}?v=27" rel="stylesheet" />
<style>
.ts-control {
    -moz-padding-start: calc(.75rem - 3px);
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    background-color: transparent;
    background-image: url(data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath fill='none' stroke='%232d3748' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3E%3C/svg%3E);
    background-position: right 0.75rem center;
    background-repeat: no-repeat;
    background-size: 16px 12px;
    border: 1px solid #e2e8f0;
    border-radius: 0.375rem;
    color: #2d3748;
    display: block;
    font-size: .875rem;
    font-weight: 400;
    line-height: 1.429;
    padding: 0.5rem 2.25rem 0.5rem 0.75rem;
    transition: border-color .15s ease-in-out,box-shadow .15s ease-in-out;
    width: 100%;
}
.ts-control input::placeholder{font-size: .875rem; color: #A0AEC0;opacity: 1; /* Firefox */}
.ts-control input::-ms-input-placeholderr{font-size: .875rem; color: #A0AEC0;}
.ts-dropdown {z-index: 100;}
</style>

@endpush
@slot('content')
{{-- Rekod Perbelanjaan (senarai-agihan/expenses-record). Styled from dru-dashboard.css ("Senarai Agihan", .dd-sa, DataTable like the Carian results).
     Layout and labels only: table#datatable, its columns and the initDruTable() call below are unchanged. --}}
@php
    $ddPaTitle = $plan_form->ddf_status == 'active'
        ? 'Q.' . getAppendedPtjCode($plan_form->ptj_code, 7) . '.' . $plan_form->ddf_code . '.' . getProjectSecondCode($plan_form->ddf_code_2) . ' - ' . strtoupper($plan_form->ddf_title)
        : strtoupper($plan_form->ddf_title);
@endphp
<div class="dru-dash dd-sa dd-sa-exp">
@include('dana-ru.dashboard.partials.header', [
    'eyebrow' => 'Dana RU · Senarai Agihan',
    'title' => trim($ddPaTitle) !== '' ? $ddPaTitle : 'Rekod Perbelanjaan', {{-- this controller passes the plan form model, which has no ddf_* fields, so the old x-title was blank --}}
    'subtitle' => 'Transaksi perbelanjaan yang direkodkan bagi chargeline ini.',
    'filter' => false,
])
<div class="dd-summary dd-sa-expsummary intro-y">
    <div class="dd-summary-item">
        <span class="dd-summary-label">Jumlah Perbelanjaan</span>
        <span class="dd-summary-value">RM {{ number_format($total, 2, '.', ',') }}</span>
    </div>
</div>
<x-dru.dash-card class="dd-results intro-y" title="Rekod Perbelanjaan" subtitle="Senarai transaksi mengikut pusat kos, SODO dan bulan.">
    <div class="dd-results-wrap">
        <table class="table table-hover compact w-full" id="datatable">
            <thead>
                <tr>
                    <th class="whitespace-nowrap">#</th>
                    <th class="whitespace-nowrap">PUSAT KOS</th>
                    <th class="whitespace-nowrap">SODO</th>
                    <th class="whitespace-nowrap">BULAN</th>
                    <th class="whitespace-nowrap">JUMLAH (RM)</th>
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
<script src="https://code.jquery.com/jquery-3.6.0.js" integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk=" crossorigin="anonymous"></script>
<script>
    initDruTable('#datatable', {
        processing: true,
        serverSide: true,
        ajax: {
            "url": "/dana-ru/senarai-agihan/expenses-record/"+{!! $plan_form->id !!},
            "type": "GET",
            "headers": {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
        },
        columns: [
            {data: 'DT_RowIndex',name: 'DT_RowIndex'},
            {data: 'pusat_kos',name: 'pusat_kos'},
            {data: 'sodo',name: 'sodo'},
            {data: 'month',name: 'month'},
            {data: 'mde_amount',name: 'amount'},
        ],
        columnDefs: [
            {className: "text-center", targets: [0,1,2,3,4]}
        ],
    });
</script>
@endpush
@endcomponent