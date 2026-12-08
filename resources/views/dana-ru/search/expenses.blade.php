@component("layouts.app")
@slot("module") Carian @endslot
@slot("submodule") Expenses @endslot
@include('dana-ru.partials.datatables')
@push('custom-css')
<link href="{{ asset('theme/css/dashboard.css') }}?v=5" rel="stylesheet" />
<link href="{{ asset('theme/css/dru-dashboard.css') }}?v=10" rel="stylesheet" />
@endpush
@slot("content")
<div class="dru-dash">
<a href="{{ route('dana-ru.carian.index') }}" class="dd-back"><i data-feather="arrow-left" class="w-4 h-4" aria-hidden="true"></i> Carian</a>
@include('dana-ru.dashboard.partials.header', [
    'eyebrow' => 'Dana RU · Carian',
    'title' => 'Expenses',
    'subtitle' => 'Search expenses records in the RU fund masterlist.',
    'filter' => false,
])

<form id="search_form" action="{{ route('dana-ru.carian.expenses') }}" method="get">
    <div class="dd-filterbar dd-filterbar-grid intro-y">
        <div class="dd-filterbar-head">
            <span class="dd-filterbar-title"><i data-feather="filter" class="w-4 h-4" aria-hidden="true"></i> Filters</span>
            <span class="dd-badge">{{ $active_filters ? $active_filters.' active filter'.($active_filters > 1 ? 's' : '') : 'All records' }}</span>
        </div>
        <div class="dd-filterbar-body">
            <div class="grid grid-cols-12 gap-3">
                <div class="g-col-12 g-col-xl-6">
                    <label class="dd-field">
                        <span>TITLE</span>
                        <input id="title" name="title" type="text" value="{{ $search_params->title }}" class="form-control" placeholder="Jenis agihan, e.g. Pengukuhan">
                    </label>
                </div>
                <div class="g-col-6 g-col-xl-2">
                    <label class="dd-field">
                        <span>START YEAR</span>
                        <select id="start_year" name="start_year" class="form-select bg-white">
                            <option value="">All</option>
                            @foreach ($options->years as $year)
                            <option value="{{ $year }}" @if((int)$search_params->start_year === (int)$year) selected @endif>{{ $year }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>
                <div class="g-col-6 g-col-xl-2">
                    <label class="dd-field">
                        <span>END YEAR</span>
                        <select id="end_year" name="end_year" class="form-select bg-white">
                            <option value="">All</option>
                            @foreach ($options->years as $year)
                            <option value="{{ $year }}" @if((int)$search_params->end_year === (int)$year) selected @endif>{{ $year }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>
                <div class="g-col-12 g-col-xl-2">
                    <label class="dd-field">
                        <span>MONTH</span>
                        <select id="month" name="month" class="form-select bg-white">
                            <option value="">All</option>
                            @for ($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" @if((int)$search_params->month === $m) selected @endif>{{ date('M', mktime(0, 0, 0, $m, 1)) }}</option>
                            @endfor
                        </select>
                    </label>
                </div>
                <div class="g-col-12 g-col-md-6 g-col-xl-3">
                    <label class="dd-field">
                        <span>PROGRAM</span>
                        <select id="program" name="program" class="form-select bg-white">
                            <option value="">All</option>
                            @foreach (getMrunList() ?? [] as $program)
                            <option value="{{ $program->code }}" @if($search_params->program == $program->code) selected @endif>{{ $program->code }} - {{ $program->description_1 }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>
                <div class="g-col-12 g-col-md-6 g-col-xl-3">
                    <label class="dd-field">
                        <span>BPKI</span>
                        <select id="bpki" name="bpki" class="form-select bg-white">
                            <option value="">All</option>
                            @foreach (getBpkiList() ?? [] as $bpki)
                            <option value="{{ $bpki->code }}" @if($search_params->bpki == $bpki->code) selected @endif>{{ $bpki->code }} - {{ $bpki->description_1 }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>
                <div class="g-col-12 g-col-md-6 g-col-xl-3">
                    <label class="dd-field">
                        <span>PTJ</span>
                        <select id="ptj" name="ptj" class="form-select bg-white">
                            <option value="">All</option>
                            @foreach ($options->ptj as $ptj)
                            <option value="{{ $ptj->ptj }}" @if($search_params->ptj == $ptj->ptj) selected @endif>{{ $ptj->ptj }}{{ $ptj->name ? ' - '.$ptj->name : '' }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>
                <div class="g-col-12 g-col-md-6 g-col-xl-3">
                    <label class="dd-field">
                        <span>SODO</span>
                        <select id="sodo" name="sodo" class="form-select bg-white">
                            <option value="">All</option>
                            @foreach ($options->sodo as $sodo)
                            <option value="{{ $sodo }}" @if($search_params->sodo == $sodo) selected @endif>{{ $sodo }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>
                <div class="g-col-12">
                    <div class="dd-field">
                        <label for="code">CODE</label>
                        <div class="input-group dd-code-group">
                        <input id="code" name="code" type="text" class="form-control" value="{{ $search_params->code }}" placeholder="Project, e.g. 21A1">
                        <div class="input-group-text input-group-dot">.</div>
                        <input id="code2" name="code2" type="text" class="form-control" value="{{ $search_params->code2 }}" placeholder="Sub project, e.g. 00A00">
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="dd-filterbar-foot">
            <a href="{{ route('dana-ru.carian.expenses') }}" class="btn btn-sm btn-outline-secondary"><i data-feather="rotate-ccw" class="w-4 h-4 me-1"></i> Reset</a>
            <button type="submit" form="search_form" class="btn btn-sm btn-primary"><i data-feather="search" class="w-4 h-4 me-1"></i> Search</button>
        </div>
    </div>
</form>

@include('dana-ru.search.summary', ['total_label' => 'TOTAL EXPENSES', 'records_sub' => 'transactions', 'ptj_sub' => 'with expenses', 'split_title' => 'EXPENSES SPLIT BY BPKI', 'programmes_label' => 'TABUNG INDUK', 'programmes_sub' => 'funds with expenses'])

<x-dru.dash-card class="dd-results" title="Results" subtitle="Matching records. Use the filters under each column header to narrow down further.">
        <div class="dd-results-wrap">
            <table class="table table-hover compact allocation-table w-full" id="datatable">
                <thead>
                    <tr>
                        <th class="whitespace-nowrap">#</th>
                        <th class="whitespace-nowrap">PERIOD</th>
                        <th class="whitespace-nowrap">PUSAT KOS</th>
                        <th class="whitespace-nowrap">TABUNG INDUK</th>
                        <th>JENIS AGIHAN</th>
                        <th class="whitespace-nowrap">PROGRAM</th>
                        <th class="whitespace-nowrap">BPKI</th>
                        <th class="whitespace-nowrap">PTJ</th>
                        <th class="whitespace-nowrap">SODO</th>
                        <th class="whitespace-nowrap text-end">AMOUNT (RM)</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
</x-dru.dash-card>
</div>
@endslot
@php
    // Select options for the PROGRAM / BPKI column filters (same lists as the search form above).
    $druProgramOptions = collect(getMrunList() ?? [])->map(fn ($p) => ['label' => $p->code, 'value' => $p->code])->values();
    $druBpkiOptions = collect(getBpkiList() ?? [])->map(fn ($b) => ['label' => $b->code, 'value' => $b->code])->values();
@endphp
@push('custom-js')
<script>
    var searchParams = @json($search_params);
    var table = initDruTable('#datatable', {
        // PROGRAM / BPKI column filters: the codes (sent as plain text, filtered server-side)
        dru: {selects: {program: {{ \Illuminate\Support\Js::from($druProgramOptions) }}, bpki: {{ \Illuminate\Support\Js::from($druBpkiOptions) }}}},
        processing: true,
        serverSide: true,
        order: [[1, 'desc']],
        pageLength: 25,
        ajax: {
            url: @json(route('dana-ru.carian.expenses')),
            type: 'GET',
            data: function(d) {
                return $.extend(d, searchParams);
            },
            dataSrc: function(json) {
                renderSummary(json.summary);
                return json.data;
            },
        },
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'period', name: 'period', searchable: false},
            {data: 'pusat_kos', name: 'pusat_kos'},
            {data: 'tabung_induk_label', name: 'mde.tabung_induk'},
            {data: 'jenis_agihan', name: 'mde.jenis_agihan'},
            {data: 'program', name: 'program', orderable: false},
            {data: 'bpki', name: 'bpki', orderable: false},
            {data: 'faculty_short', name: 'mde.ptj'},
            {data: 'sodo_long', name: 'mde.sodo_long'},
            {data: 'mde_amount', name: 'mde.amount', searchable: false},
        ],
        columnDefs: [
            {className: 'text-center', targets: [0, 1, 2, 3, 5, 6, 7, 8]},
            {className: 'text-end fw-medium whitespace-nowrap', targets: [9]},
        ],
        language: {
            search: '',
            searchPlaceholder: 'Quick search in results...',
        },
    });
</script>
@endpush
@endcomponent
