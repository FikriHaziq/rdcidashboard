@component("layouts.app")
@slot("module") Carian @endslot
@slot("submodule") Allocation @endslot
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
    'title' => 'Allocation',
    'subtitle' => 'Search allocation records in the RU fund masterlist.',
    'filter' => false,
])

<form id="search_form" action="{{ route('dana-ru.carian.allocation') }}" method="get">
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
                        <input id="title" name="title" type="text" value="{{ $search_params->title }}" class="form-control" placeholder="Jenis agihan, e.g. Zamalah">
                    </label>
                </div>
                <div class="g-col-6 g-col-xl-3">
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
                <div class="g-col-6 g-col-xl-3">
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
                            <option value="{{ $ptj }}" @if($search_params->ptj == $ptj) selected @endif>{{ $ptj }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>
                <div class="g-col-12 g-col-md-6 g-col-xl-3">
                    <label class="dd-field">
                        <span>TYPE</span>
                        <select id="type" name="type" class="form-select bg-white">
                            <option value="">All</option>
                            @foreach ($options->types as $type => $label)
                            <option value="{{ $type }}" @if((string)$search_params->type === (string)$type) selected @endif>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>
                <div class="g-col-12 g-col-xl-4">
                    <label class="dd-field">
                        <span>EXPENDITURE</span>
                        <select id="expenditure_type" name="expenditure_type" class="form-select bg-white">
                            <option value="">All</option>
                            @foreach ($options->expenditure_types as $expenditure_type)
                            <option value="{{ $expenditure_type }}" @if($search_params->expenditure_type == $expenditure_type) selected @endif>{{ $expenditure_type }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>
                <div class="g-col-12 g-col-xl-8">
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
            <a href="{{ route('dana-ru.carian.allocation') }}" class="btn btn-sm btn-outline-secondary"><i data-feather="rotate-ccw" class="w-4 h-4 me-1"></i> Reset</a>
            <button type="submit" form="search_form" class="btn btn-sm btn-primary"><i data-feather="search" class="w-4 h-4 me-1"></i> Search</button>
        </div>
    </div>
</form>

@include('dana-ru.search.summary', ['total_label' => 'TOTAL ALLOCATION', 'records_sub' => 'allocation rows', 'ptj_sub' => 'receiving allocation', 'split_title' => 'ALLOCATION SPLIT BY BPKI'])

<x-dru.dash-card class="dd-results" title="Results" subtitle="Matching records. Use the filters under each column header to narrow down further.">
        <div class="dd-results-wrap">
            <table class="table table-hover compact allocation-table w-full" id="datatable">
                <thead>
                    <tr>
                        <th class="whitespace-nowrap">#</th>
                        <th class="whitespace-nowrap">YEAR</th>
                        <th class="whitespace-nowrap">TABUNG INDUK</th>
                        <th class="whitespace-nowrap">CODE</th>
                        <th>JENIS AGIHAN</th>
                        <th class="whitespace-nowrap">PROGRAM</th>
                        <th class="whitespace-nowrap">BPKI</th>
                        <th class="whitespace-nowrap">PTJ</th>
                        <th class="whitespace-nowrap">TYPE</th>
                        <th class="whitespace-nowrap">EXPENDITURE</th>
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
    // Select options for the JENIS column filter: exact labels, sent as ^Label$.
    $druTypeOptions = collect(allocationTypes())->values()->map(fn ($label) => ['label' => $label, 'value' => '^'.$label.'$', 'regex' => true]);
@endphp
@push('custom-js')
<script>
    var searchParams = @json($search_params);
    var table = initDruTable('#datatable', {
        // JENIS: exact label sent as ^Label$ (backend filterColumn on mda.type matches label or code)
        dru: {selects: {type_label: {{ \Illuminate\Support\Js::from($druTypeOptions) }}}},
        processing: true,
        serverSide: true,
        order: [[1, 'desc']],
        pageLength: 25,
        ajax: {
            url: @json(route('dana-ru.carian.allocation')),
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
            {data: 'year', name: 'mda.year'},
            {data: 'tabung_induk', name: 'mda.project', orderable: false},
            {data: 'kod', name: 'kod'},
            {data: 'jenis_agihan', name: 'mda.jenis_agihan'},
            {data: 'program', name: 'p.code'},
            {data: 'bpki', name: 'b.code'},
            {data: 'faculty_short', name: 'mda.ptj'},
            {data: 'type_label', name: 'mda.type'},
            {data: 'expenditure_type', name: 'mda.expenditure_type'},
            {data: 'mda_amount', name: 'mda.amount', searchable: false},
        ],
        columnDefs: [
            {className: 'text-center', targets: [0, 1, 2, 3, 5, 6, 7, 8, 9]},
            {className: 'text-end fw-medium whitespace-nowrap', targets: [10]},
        ],
        language: {
            search: '',
            searchPlaceholder: 'Quick search in results...',
        },
    });
</script>
@endpush
@endcomponent
