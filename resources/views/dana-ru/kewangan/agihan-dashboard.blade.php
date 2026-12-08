@component("layouts.app")
@slot("module") Agihan Program @endslot
@push('custom-css')
<link href="{{ asset('theme/css/dru-dashboard.css') }}?v=8" rel="stylesheet" />
@endpush
@slot("content")
<div class="dru-dash">
    @include('dana-ru.dashboard.partials.header', [
        'eyebrow' => 'Dana RU · Kewangan',
        'title' => 'Agihan Program',
        'subtitle' => 'Allocation, spending and balance of the RU fund, by category.',
        'filter' => false,
        'below' => 'dana-ru.kewangan.partials.agihan-categories',
    ])
    @include('dana-ru.kewangan.partials.agihan-filter')

    {{-- The same four figures as before: allocation, spending, balance, % spent --}}
    <div class="dd-summary dd-summary-accent intro-y">
        <div class="dd-summary-item" style="--dd-accent: #8430CE">
            <span class="dd-summary-label">Agihan</span>
            <span class="dd-summary-value">RM {{ number_format($chart_data['total_allocation'], 2, '.', ',') }}</span>
            <span class="dd-summary-sub">Total allocation</span>
        </div>
        <div class="dd-summary-item" style="--dd-accent: #4AC4D2">
            <span class="dd-summary-label">Belanja</span>
            <span class="dd-summary-value">RM {{ number_format($chart_data['total_expenses'], 2, '.', ',') }}</span>
            <span class="dd-summary-sub">Total spent</span>
        </div>
        <div class="dd-summary-item" style="--dd-accent: #d1ce27">
            <span class="dd-summary-label">Baki</span>
            <span class="dd-summary-value">RM {{ number_format($chart_data['total_balance'], 2, '.', ',') }}</span>
            <span class="dd-summary-sub">Balance</span>
        </div>
        <div class="dd-summary-item" style="--dd-accent: #6e6567">
            <span class="dd-summary-label">Peratus Belanja</span>
            <span class="dd-summary-value">{{ number_format($chart_data['total_expenses_percent'], 2, '.', ',') }} %</span>
            <span class="dd-summary-sub">Share of allocation spent</span>
        </div>
    </div>

    @if ($category == 1)
    <x-dru.infographic.tncpi-bpki-program :chartdata="$chart_data" />
    @elseif ($category == 2)
    <x-dru.infographic.tncpi-ptj :chartdata="$chart_data" />
    @elseif ($category == 3)
    <x-dru.infographic.tncpi-project :chartdata="$chart_data" />
    @elseif ($category == 4)
    <x-dru.infographic.tncpi-sodo :chartdata="$chart_data" />
    @else
    <x-dru.infographic.tncpi-overall :chartdata="$chart_data" />
    @endif
</div>
@endslot
@endcomponent
