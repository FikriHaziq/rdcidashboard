{{-- One component's stat card, accented with the component's chart colour. Same five figures as the old card. --}}
@php($ddShare = max(0, min(100, (float) $card['allocation_share'])))
<div class="dd-kpi" style="--dd-accent: {{ $accent }}; --dd-accent-soft: {{ $soft }};">
    <div class="dd-kpi-head">
        <span class="dd-kpi-code">{{ $component->code }}</span>
        <span class="dd-kpi-name">{{ $component->description_1 }}</span>
    </div>
    <div class="dd-kpi-main">
        <span class="dd-kpi-label">Total allocation</span>
        <span class="dd-kpi-value">RM {{ number_format($card['total_allocation'] / 1000000, 2) }}M</span>
    </div>
    <div class="dd-kpi-share" role="img" aria-label="{{ number_format($card['allocation_share'], 2) }}% of total allocation">
        <span style="width: {{ $ddShare }}%"></span>
    </div>
    <span class="dd-kpi-share-text">{{ number_format($card['allocation_share'], 2) }}% of total allocation</span>
    <dl class="dd-kpi-stats">
        <div><dt>Programmes</dt><dd>{{ $card['total_programmes'] }}</dd></div>
        <div><dt>Share of programmes</dt><dd>{{ number_format($card['programmes_share'], 2) }}%</dd></div>
        <div><dt>Avg per programme</dt><dd>RM {{ number_format($card['avg_allocation_programme'] / 1000000, 2) }}M</dd></div>
    </dl>
</div>
