@component("layouts.app")
@slot("module") Search @endslot
@push('custom-css')
<link href="{{ asset('theme/css/dru-dashboard.css') }}?v=9" rel="stylesheet" />
@endpush
@slot("content")
@php
    // The three Carian searches (same routes as before).
    $druSearches = [
        ['route' => 'dana-ru.carian.cadangan-agihan', 'icon' => 'file-text', 'title' => 'Cadangan Agihan', 'accent' => '#1c3faa',
            'description' => 'Find allocation proposals by year, plan type, status, programme, BPKI or PTJ.'],
        ['route' => 'dana-ru.carian.allocation', 'icon' => 'pie-chart', 'title' => 'Allocation', 'accent' => '#1597a5',
            'description' => 'Search allocation records by title, year, programme, BPKI, PTJ or type.'],
        ['route' => 'dana-ru.carian.expenses', 'icon' => 'credit-card', 'title' => 'Expenses', 'accent' => '#ff9811',
            'description' => 'Look up expenses records by title, year, month, programme, PTJ or SODO.'],
    ];
@endphp
<div class="dru-dash">
    @include('dana-ru.dashboard.partials.header', [
        'eyebrow' => 'Dana RU · Carian',
        'title' => 'Carian',
        'subtitle' => 'Search Dana RU proposals, allocations and expenses.',
        'filter' => false,
    ])

    <h3 class="dd-section">Choose a search</h3>
    <div class="grid grid-cols-12 gap-4 intro-y">
        @foreach ($druSearches as $search)
            <div class="g-col-12 g-col-md-6 g-col-xl-4 d-flex">
                <a href="{{ route($search['route']) }}" class="dd-shortcut" style="--dd-accent: {{ $search['accent'] }};">
                    <span class="dd-shortcut-icon" aria-hidden="true"><i data-feather="{{ $search['icon'] }}" class="w-6 h-6"></i></span>
                    <span class="dd-shortcut-text">
                        <span class="dd-shortcut-title">{{ $search['title'] }}</span>
                        <span class="dd-shortcut-desc">{{ $search['description'] }}</span>
                    </span>
                    <span class="dd-shortcut-open">Open <i data-feather="arrow-right" class="w-4 h-4" aria-hidden="true"></i></span>
                </a>
            </div>
        @endforeach
    </div>
</div>
@endslot
@endcomponent
