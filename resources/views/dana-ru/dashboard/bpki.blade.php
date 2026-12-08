@component('layouts.app')
    @slot('module')
        RU Fund Allocation
    @endslot
    @push('custom-css')
        <link href="{{ asset('theme/css/dashboard.css') }}?v=5" rel="stylesheet" />
        <link href="{{ asset('theme/css/dru-dashboard.css') }}?v=2" rel="stylesheet" />
    @endpush
    @slot('content')
        <div class="dru-dash">
            @include('dana-ru.dashboard.partials.header', [
                'route' => 'dana-ru.dashboard.bpki',
                'title' => 'RU Fund Allocation by BPKI Component',
                'subtitle' => 'How the RU fund is split across the BPKI components (GP, DO, PP) against the 60/20/20 guideline.',
            ])
            @include('dana-ru.dashboard.partials.summary', ['componentLabel' => 'BPKI components'])

            {{-- Components --}}
            <h3 class="dd-section">By component</h3>
            <div class="grid grid-cols-12 gap-4 intro-y">
                @foreach ($components as $comp)
                    <div class="g-col-12 g-col-md-6 g-col-xl-4 d-flex">
                        @include('dana-ru.dashboard.partials.kpi-card', [
                            'component' => $comp,
                            'card' => $dashboard['cards'][$comp->code],
                            'accent' => $styles[$comp->code]['line'] ?? '#1597a5',
                            'soft' => ($styles[$comp->code]['bar'] ?? '#25d1e3') . '22',
                        ])
                    </div>
                @endforeach
            </div>

            {{-- Overview --}}
            <h3 class="dd-section">Overview</h3>
            <div class="grid grid-cols-12 gap-4 intro-y">
                <div class="g-col-12 g-col-xl-4 d-flex">
                    <x-dru.dash-card title="Total allocation by year" subtitle="Bars: no. of programmes · Line: allocation (RM)">
                        <x-dru.chart type="mixed" chart-id="total_allocation_by_year" :colors="[
                            'bar' => '#25d1e3',
                            'line' => '#1597a5',
                        ]" :infos="$dashboard['total_by_year']" :labels="$dashboard['years']" />
                    </x-dru.dash-card>
                </div>
                <div class="g-col-12 g-col-md-6 g-col-xl-4 d-flex">
                    <x-dru.dash-card title="Allocation composition by year (%)" subtitle="Each component's share of the year's allocation">
                        <x-dru.chart type="stacked" chart-id="allocation_composition_by_year" :colors="$chart_colors"
                            :infos="$dashboard['composition']" :labels="$dashboard['years']" />
                    </x-dru.dash-card>
                </div>
                <div class="g-col-12 g-col-md-6 g-col-xl-4 d-flex">
                    <x-dru.dash-card title="Variance from guideline" subtitle="Actual share (%) minus target share (%), in percentage points">
                        <x-dru.chart type="column" chart-id="variance_from_guideline" :colors="$chart_colors"
                            :infos="$dashboard['variance']" :labels="$dashboard['years']" />
                    </x-dru.dash-card>
                </div>
            </div>

            {{-- Trend per component --}}
            <h3 class="dd-section">Programmes &amp; allocation trend</h3>
            <div class="grid grid-cols-12 gap-4 intro-y">
                @foreach ($components as $comp)
                    <div class="g-col-12 g-col-md-6 g-col-xl-4 d-flex">
                        <x-dru.dash-card :title="$comp->code . ' · ' . $comp->description_1"
                            subtitle="Bars: no. of programmes · Line: allocation (RM)"
                            :dot="$styles[$comp->code]['line'] ?? '#1597a5'">
                            <x-dru.chart type="mixed"
                                :chart-id="strtolower($comp->code) . '_allocation'" :colors="[
                                    'bar' => $styles[$comp->code]['bar'] ?? '#25d1e3',
                                    'line' => $styles[$comp->code]['line'] ?? '#1597a5',
                                ]"
                                :infos="$dashboard['trends'][$comp->code]" :labels="$dashboard['years']" />
                        </x-dru.dash-card>
                    </div>
                @endforeach
            </div>

            {{-- Top 10 --}}
            <h3 class="dd-section">Top 10</h3>
            <div class="grid grid-cols-12 gap-4 intro-y">
                <div class="g-col-12 g-col-xl-6 d-flex">
                    <x-dru.dash-card title="Top 10 funding programmes by allocation" subtitle="Total allocation in the selected years">
                        <x-dru.chart type="basic_bar" chart-id="top_10_fund" :colors="['#1597a5']" :infos="$dashboard['top_programmes']" />
                    </x-dru.dash-card>
                </div>
                <div class="g-col-12 g-col-xl-6 d-flex">
                    <x-dru.dash-card title="Top 10 PTJ by allocation" subtitle="Total allocation in the selected years">
                        <x-dru.chart type="basic_bar" chart-id="top_10_ptj" :colors="['#1597a5']" :infos="$dashboard['top_ptj']" />
                    </x-dru.dash-card>
                </div>
            </div>
        </div>
    @endslot
    @push('custom-js')
    @endpush
@endcomponent
