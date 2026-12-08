{{-- Overall figures for the selected years. Totals come from $dashboard['total_by_year'] (no extra queries):
     its line sums to the grand total allocation and its bars sum to the programme count used by the cards' shares. --}}
@php
    $ddTotal = array_sum($dashboard['total_by_year']['line'] ?? []);
    $ddProgrammes = array_sum($dashboard['total_by_year']['bar'] ?? []);
    $ddYears = $year_to - $year_from + 1;
@endphp
<div class="dd-summary intro-y">
    <div class="dd-summary-item">
        <span class="dd-summary-label">Total allocation</span>
        <span class="dd-summary-value">RM {{ number_format($ddTotal / 1000000, 2) }}M</span>
        <span class="dd-summary-sub">RM {{ number_format($ddTotal, 2) }}</span>
    </div>
    <div class="dd-summary-item">
        <span class="dd-summary-label">Programmes</span>
        <span class="dd-summary-value">{{ number_format($ddProgrammes) }}</span>
        <span class="dd-summary-sub">across {{ count($components) }} {{ $componentLabel }}</span>
    </div>
    <div class="dd-summary-item">
        <span class="dd-summary-label">Avg per programme</span>
        <span class="dd-summary-value">RM {{ number_format($ddProgrammes > 0 ? $ddTotal / $ddProgrammes / 1000000 : 0, 2) }}M</span>
        <span class="dd-summary-sub">allocation ÷ programmes</span>
    </div>
    <div class="dd-summary-item">
        <span class="dd-summary-label">Period</span>
        <span class="dd-summary-value">{{ $year_from }}–{{ $year_to }}</span>
        <span class="dd-summary-sub">{{ $ddYears }} {{ $ddYears === 1 ? 'year' : 'years' }}</span>
    </div>
</div>
