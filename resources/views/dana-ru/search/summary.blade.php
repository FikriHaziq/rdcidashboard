{{-- Summary strip + BPKI split, filled by renderSummary() from the datatable response (json.summary). Element ids are what renderSummary() writes to. --}}
<div class="dd-summary dd-summary-icons intro-y">
    <div class="dd-summary-item">
        <span class="dd-summary-icon stat-icon-teal" aria-hidden="true"><i data-feather="dollar-sign" class="w-5 h-5"></i></span>
        <div class="dd-summary-body">
            <span class="dd-summary-label">{{ $total_label }}</span>
            <span class="dd-summary-value" id="summary_total">—</span>
            <span class="dd-summary-sub" id="summary_years">&nbsp;</span>
        </div>
    </div>
    <div class="dd-summary-item">
        <span class="dd-summary-icon stat-icon-navy" aria-hidden="true"><i data-feather="list" class="w-5 h-5"></i></span>
        <div class="dd-summary-body">
            <span class="dd-summary-label">RECORDS</span>
            <span class="dd-summary-value" id="summary_records">—</span>
            <span class="dd-summary-sub">{{ $records_sub }}</span>
        </div>
    </div>
    <div class="dd-summary-item">
        <span class="dd-summary-icon stat-icon-purple" aria-hidden="true"><i data-feather="home" class="w-5 h-5"></i></span>
        <div class="dd-summary-body">
            <span class="dd-summary-label">PTJ</span>
            <span class="dd-summary-value" id="summary_ptj">—</span>
            <span class="dd-summary-sub">{{ $ptj_sub }}</span>
        </div>
    </div>
    <div class="dd-summary-item">
        <span class="dd-summary-icon stat-icon-orange" aria-hidden="true"><i data-feather="layers" class="w-5 h-5"></i></span>
        <div class="dd-summary-body">
            <span class="dd-summary-label">{{ $programmes_label ?? 'JENIS AGIHAN' }}</span>
            <span class="dd-summary-value" id="summary_programmes">—</span>
            <span class="dd-summary-sub">{{ $programmes_sub ?? 'distinct programmes' }}</span>
        </div>
    </div>
</div>

<section class="dd-card dd-split-card intro-y" aria-label="{{ $split_title }}">
    <header class="dd-card-head dd-split-head">
        <h3 class="dd-card-title">{{ $split_title }}</h3>
        <div class="dd-split-legend" id="bpki_legend"></div>
    </header>
    <div class="dd-card-body">
        <div class="bpki-split" id="bpki_split"></div>
    </div>
</section>

@push('custom-js')
<script>
    var bpkiColors = {GP: '#119c58', DO: '#0f4db8', PP: '#ff9811'};

    function formatRm(value) {
        return 'RM ' + Number(value).toLocaleString('en-MY', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    }

    function renderSummary(summary) {
        if (!summary) return;
        $('#summary_total').text(formatRm(summary.total));
        $('#summary_years').text(summary.min_year ? (summary.min_year == summary.max_year ? summary.min_year : summary.min_year + ' – ' + summary.max_year) : 'No data');
        $('#summary_records').text(Number(summary.records).toLocaleString('en-MY'));
        $('#summary_ptj').text(summary.ptj);
        $('#summary_programmes').text(summary.programmes);

        // Split bar uses positive totals only, net negatives are shown in the legend
        var positive = summary.by_bpki.reduce(function(sum, item) { return sum + Math.max(Number(item.total), 0); }, 0);
        var bar = '', legend = '';
        summary.by_bpki.forEach(function(item) {
            var color = bpkiColors[item.code] || '#a0aec0';
            var percent = positive > 0 ? Math.max(Number(item.total), 0) / positive * 100 : 0;
            if (percent > 0) {
                bar += '<div class="bpki-segment" style="width:' + percent + '%;background-color:' + color + '" title="' + item.code + ': ' + formatRm(item.total) + '">' + (percent >= 8 ? item.code + ' ' + percent.toFixed(1) + '%' : '') + '</div>';
            }
            legend += '<span class="bpki-legend"><span class="bpki-chip" style="background-color:' + color + '">' + item.code + '</span><span class="bpki-amount">' + formatRm(item.total) + '</span></span>';
        });
        $('#bpki_split').html(bar || '<div class="text-gray-500 text-center w-full">No data</div>');
        $('#bpki_legend').html(legend);
    }
</script>
@endpush
