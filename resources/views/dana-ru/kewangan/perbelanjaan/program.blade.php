@component("layouts.app")
@slot("module") Dana RU @endslot
@slot("submodule") Cadangan Agihan @endslot
@push('custom-css')
<link href="{{ asset('theme/css/dru-dashboard.css') }}?v=29" rel="stylesheet" />
<link href="https://unpkg.com/filepond/dist/filepond.css" rel="stylesheet">
<style>
    td.highlight {
        background-color: whitesmoke !important;
    }
</style>
@endpush
@slot('content')
{{-- Perincian Perbelanjaan (program list). Styled from dru-dashboard.css ("Perincian Perbelanjaan", .dd-pp, on top of .dd-pa/.dd-sa). Layout, classes and labels only:
     the year switch keeps x-title's select/onchange; #agihan_id/#agihan_semula_id, the plan selects and their onchange, the Senarai Penggal onclick, the penggal report
     controls (ids passed as elemId, generateReport), tbody ids and the list-body/as_list-body/d-none classes the script toggles, links and every @if/@forelse are unchanged. --}}
<div class="dru-dash dd-pa dd-sa dd-pp">
@include('dana-ru.dashboard.partials.header', [
    'eyebrow' => 'Dana RU · Perincian Perbelanjaan',
    'title' => 'Perbelanjaan Mengikut Program ' . $year,
    'subtitle' => 'Peruntukan, perbelanjaan, komitmen dan baki setiap program, serta status laporan penggal.',
    'filter' => 'dana-ru.kewangan.perbelanjaan.partials.year-switch',
])
<div class="grid columns-12 gap-6">
    <div class="g-col-12">
        <div class="grid columns-12 gap-6">
            <input type="hidden" id="agihan_id" value="">
            <input type="hidden" id="agihan_semula_id" value="">
            <section class="g-col-12 mt-6 dd-pa-card intro-y">
                <header class="dd-pa-card-head">
                    <div class="dd-pa-card-title">
                        <h2>Senarai Program</h2>
                        <p>Pilih tarikh agihan, kemudian semak program atau jana laporan perbelanjaan mengikut penggal.</p>
                    </div>
                </header>
                <div class="dd-pa-tabsbar">
                    <ul class="nav nav-pills dd-segment" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link py-1.5 px-4 active" id="agihan-tab" data-bs-toggle="pill" data-bs-target="#agihan" type="button" role="tab" aria-controls="agihan" aria-selected="true">Senarai Agihan</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link py-1.5 px-4" id="agihan-semula-tab" data-bs-toggle="pill" data-bs-target="#agihan-semula" type="button" role="tab" aria-controls="agihan-semula" aria-selected="true">Senarai Agihan Semula</button>
                        </li>
                    </ul>
                </div>
                <div class="tab-content" id="pills-tabContent">
                    <div class="tab-pane fade show active" id="agihan" role="tabpanel" aria-labelledby="agihan-tab">
                        <div class="dd-pp-toolbar">
                            @if (count($agihan_lists) > 0)
                            <div class="input-group dd-pp-pick">
                                <div class="input-group-text">Agihan</div>
                                <select id="agihan_list" class="form-select" aria-label="Tarikh agihan" onchange="changeAgihan($(this).val())">
                                    @foreach ($agihan_lists as $key => $list)
                                        <option value="{{ $list->plan_id }}" @if($key == 0) selected @endif>{{ $list->plan_date }}</option>
                                    @endforeach
                                </select>
                                <btn class="btn dd-pp-termbtn" onclick="penggal($('#agihan_id').val())"><i data-feather="calendar" class="w-4 h-4 me-2"></i> Senarai Penggal</btn>
                            </div>
                            @forelse ($agihan_lists as $i=>$list)
                            <x-dru.term-selection-report-generation :planId="$list->plan_id" :terms="$list->terms" elemId="agihan_id" report_type="a" />
                            @empty
                            @endforelse
                            @endif
                        </div>
                        <div class="dd-pa-tablewrap">
                            <table class="table dd-pa-table dd-sa-table">
                                <thead>
                                    <tr>
                                        <th class="text-nowrap">No.</th>
                                        <th class="text-nowrap">PROGRAM UTAMA</th>
                                        <th class="text-nowrap">BPKI</th>
                                        <th class="text-nowrap">KOD PROGRAM</th>
                                        <th class="text-nowrap">TITLE</th>
                                        <th class="text-nowrap text-end">ALLOCATION (RM)</th>
                                        <th class="text-nowrap text-end">EXPENSES (RM)</th>
                                        <th class="text-nowrap text-end">COMMITMENT (RM)</th>
                                        <th class="text-nowrap text-end">BALANCES (RM)</th>
                                        <th class="text-center dd-sa-statuscol">REPORT STATUS</th>
                                        <th class="text-nowrap text-center"><span class="visually-hidden">Tindakan</span></th>
                                    </tr>
                                </thead>
                                @forelse ($agihan_lists as $i=>$list)
                                <tbody id="list_{{ $list->plan_id }}" class="list-body d-none">
                                    @forelse ($list->plan_forms as $i=>$plan_form)
                                    <tr>
                                        <td class="text-nowrap dd-pa-no">{{$i}}</td>
                                        <td class="text-nowrap"><span class="dd-pa-code">{{ $plan_form->mrun_code }}</span></td>
                                        <td class="text-nowrap"><span class="dd-pa-code">{{ $plan_form->bpki_code }}</span></td>
                                        <td class="text-nowrap dd-pa-mono">
                                            @if($plan_form->ddf_status == 'active')
                                            Q.{{ getAppendedPtjCode($plan_form->ptj_code, 7) }}.{{ $plan_form->ddf_code }}.{{ getProjectSecondCode($plan_form->ddf_code_2) }}
                                            @endif
                                        </td>
                                        <td class="dd-pp-title">{{ $plan_form->ddf_title }}</td>
                                        <td class="text-nowrap text-end dd-pa-amount">RM {{ number_format($plan_form->plan_form_amount, 2, '.', ',') }}</td>
                                        @php
                                            $total_expenses = $plan_form->total_expenses ?? 0;
                                            $commitment = $plan_form->plan_form_commitment ?? 0;
                                            $balance = $plan_form->plan_form_amount - $total_expenses - $commitment;
                                            $total_expenses_percent = $total_expenses/$plan_form->plan_form_amount*100;
                                            $commitment_percent = $commitment/$plan_form->plan_form_amount*100;
                                            $balance_percent = $balance/$plan_form->plan_form_amount*100;
                                        @endphp
                                        <td class="text-nowrap text-end">
                                            <div class="dd-sa-money">
                                                <div class="dd-pa-amount">RM {{ number_format(($total_expenses), 2, '.', ',') }}</div>
                                                <div class="dd-sa-pct dd-sa-pct--{{ $total_expenses_percent > 100 ? 'over': 'info' }}">{{ number_format($total_expenses_percent, 2, '.', ',') }} %</div>
                                            </div>
                                        </td>
                                        <td class="text-nowrap text-end">
                                            <div class="dd-sa-money">
                                                <div class="dd-pa-amount">RM {{ number_format(($commitment), 2, '.', ',') }}</div>
                                                <div class="dd-sa-pct dd-sa-pct--{{ $commitment_percent > 100 ? 'over': 'info' }}">{{ number_format($commitment_percent, 2, '.', ',') }} %</div>
                                            </div>
                                        </td>
                                        <td class="text-nowrap text-end">
                                            <div class="dd-sa-money">
                                                <div class="dd-pa-amount {{ $balance < 0 ? 'dd-sa-neg' : 'dd-sa-pos' }}">RM {{ number_format(($balance), 2, '.', ',') }}</div>
                                                <div class="dd-sa-pct dd-sa-pct--{{ $balance_percent > 100 ? 'over': 'ok' }}">{{ number_format($balance_percent, 2, '.', ',') }} %</div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            @if($plan_form->plan_form_pic_submission_status == 7)<span class="dd-pill dd-pill--muted">{{ strtoupper($plan_form->pic_submission_status_label) }}</span>
                                            @elseif($plan_form->plan_form_pic_submission_status == 8)<span class="dd-pill dd-sa-pill--info">{{ strtoupper($plan_form->pic_submission_status_label) }}</span>
                                            @elseif($plan_form->plan_form_pic_submission_status == 9)<span class="dd-pill dd-sa-pill--info">{{ strtoupper($plan_form->pic_submission_status_label) }}</span>
                                            @elseif($plan_form->plan_form_pic_submission_status == 10)<span class="dd-pill dd-sa-pill--warn">{{ strtoupper($plan_form->pic_submission_status_label) }}</span>
                                            @elseif($plan_form->plan_form_pic_submission_status == 12)<span class="dd-pill dd-pill--ok">{{ strtoupper($plan_form->pic_submission_status_label) }}</span>
                                            @elseif($plan_form->plan_form_pic_submission_status == 11)<span class="dd-pill dd-sa-pill--bad">{{ strtoupper($plan_form->pic_submission_status_label) }}</span>
                                            @else <span class="dd-pill dd-sa-pill--na">N/A</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('dana-ru.kewangan.perbelanjaan.program.show', $plan_form->plan_form_id) }}" class="btn dd-pa-icon dd-pa-icon--primary" data-toggle="tooltip" data-tippy-content="Lihat borang program" aria-label="Lihat borang program"><i data-feather="eye" class="w-4 h-4"></i></a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr class="dd-pa-emptyrow">
                                        <td class="text-center" colspan="10">Tiada rekod.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                                @empty
                                <tbody>
                                    <tr class="dd-pa-emptyrow">
                                        <td class="text-center" colspan="10">Tiada rekod.</td>
                                    </tr>
                                </tbody>
                                @endforelse
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane fade show" id="agihan-semula" role="tabpanel" aria-labelledby="agihan-semula-tab">
                        <div class="dd-pp-toolbar">
                            @if (count($agihan_semula_lists) > 0)
                            <div class="input-group dd-pp-pick">
                                <div class="input-group-text">Agihan Semula</div>
                                <select id="agihan_semula_list" class="form-select" aria-label="Tarikh agihan semula" onchange="changeAgihanSemula($(this).val())">
                                    @foreach ($agihan_semula_lists as $key => $list)
                                        <option value="{{ $list->plan_id }}" @if($key == 0) selected @endif>{{ $list->plan_date }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @forelse ($agihan_semula_lists as $i=>$list)
                            <x-dru.term-selection-report-generation :planId="$list->plan_id" :terms="$list->terms" elemId="agihan_semula_id" report_type="as" />
                            @empty
                            @endforelse
                            <div class="input-group dd-pp-report">
                                <div class="input-group-text">Laporan</div>
                                <select id="jana_laporan" class="form-select" aria-label="Penggal laporan">
                                    <option value="1" selected>PENGGAL 1</option>
                                    <option value="2">PENGGAL 2</option>
                                </select>
                                <button type="button" form="submission-form" class="btn btn-primary" onclick="generateReport($('#agihan_semula_id').val())"><i data-feather="file-text" class="w-4 h-4 me-1"></i> Jana</button>
                            </div>
                            @endif
                        </div>
                        <div class="dd-pa-tablewrap">
                            <table class="table dd-pa-table dd-sa-table">
                                <thead>
                                    <tr>
                                        <th class="text-nowrap">No.</th>
                                        <th class="text-nowrap">PROGRAM UTAMA</th>
                                        <th class="text-nowrap">BPKI</th>
                                        <th class="text-nowrap">KOD PROGRAM</th>
                                        <th class="text-nowrap">TITLE</th>
                                        <th class="text-nowrap text-end">ALLOCATION (RM)</th>
                                        <th class="text-nowrap text-end">EXPENSES (RM)</th>
                                        <th class="text-nowrap text-end">COMMITMENT (RM)</th>
                                        <th class="text-nowrap text-end">BALANCES (RM)</th>
                                        <th class="text-center dd-sa-statuscol">REPORT STATUS</th>
                                        <th class="text-nowrap text-center"><span class="visually-hidden">Tindakan</span></th>
                                    </tr>
                                </thead>
                                @forelse ($agihan_semula_lists as $i=>$list)
                                <tbody id="as_list_{{ $list->plan_id }}" class="as_list-body d-none">
                                    @forelse ($list->plan_forms as $i=>$plan_form)
                                    <tr>
                                        <td class="text-nowrap dd-pa-no">{{$i}}</td>
                                        <td class="text-nowrap"><span class="dd-pa-code">{{ $plan_form->mrun_code }}</span></td>
                                        <td class="text-nowrap"><span class="dd-pa-code">{{ $plan_form->bpki_code }}</span></td>
                                        <td class="text-nowrap dd-pa-mono">
                                            @if($plan_form->ddf_status == 'active')
                                            Q.{{ getAppendedPtjCode($plan_form->ptj_code, 7) }}.{{ $plan_form->ddf_code }}.{{ getProjectSecondCode($plan_form->ddf_code_2) }}
                                            @endif
                                        </td>
                                        <td class="dd-pp-title">{{ $plan_form->ddf_title }}</td>
                                        <td class="text-nowrap text-end dd-pa-amount">RM {{ number_format($plan_form->plan_form_amount, 2, '.', ',') }}</td>
                                        @php
                                            $total_expenses = $plan_form->total_expenses ?? 0;
                                            $commitment = $plan_form->plan_form_commitment ?? 0;
                                            $balance = $plan_form->plan_form_amount - $total_expenses - $commitment;
                                            $total_expenses_percent = $total_expenses/$plan_form->plan_form_amount*100;
                                            $commitment_percent = $commitment/$plan_form->plan_form_amount*100;
                                            $balance_percent = $balance/$plan_form->plan_form_amount*100;
                                        @endphp
                                        <td class="text-nowrap text-end">
                                            <div class="dd-sa-money">
                                                <div class="dd-pa-amount">RM {{ number_format(($total_expenses), 2, '.', ',') }}</div>
                                                <div class="dd-sa-pct dd-sa-pct--{{ $total_expenses_percent > 100 ? 'over': 'info' }}">{{ number_format($total_expenses_percent, 2, '.', ',') }} %</div>
                                            </div>
                                        </td>
                                        <td class="text-nowrap text-end">
                                            <div class="dd-sa-money">
                                                <div class="dd-pa-amount">RM {{ number_format(($commitment), 2, '.', ',') }}</div>
                                                <div class="dd-sa-pct dd-sa-pct--{{ $commitment_percent > 100 ? 'over': 'info' }}">{{ number_format($commitment_percent, 2, '.', ',') }} %</div>
                                            </div>
                                        </td>
                                        <td class="text-nowrap text-end">
                                            <div class="dd-sa-money">
                                                <div class="dd-pa-amount {{ $balance < 0 ? 'dd-sa-neg' : 'dd-sa-pos' }}">RM {{ number_format(($balance), 2, '.', ',') }}</div>
                                                <div class="dd-sa-pct dd-sa-pct--{{ $balance_percent > 100 ? 'over': 'ok' }}">{{ number_format($balance_percent, 2, '.', ',') }} %</div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            @if($plan_form->plan_form_pic_submission_status == 7)<span class="dd-pill dd-pill--muted">{{ strtoupper($plan_form->pic_submission_status_label) }}</span>
                                            @elseif($plan_form->plan_form_pic_submission_status == 8)<span class="dd-pill dd-sa-pill--info">{{ strtoupper($plan_form->pic_submission_status_label) }}</span>
                                            @elseif($plan_form->plan_form_pic_submission_status == 9)<span class="dd-pill dd-sa-pill--info">{{ strtoupper($plan_form->pic_submission_status_label) }}</span>
                                            @elseif($plan_form->plan_form_pic_submission_status == 10)<span class="dd-pill dd-sa-pill--warn">{{ strtoupper($plan_form->pic_submission_status_label) }}</span>
                                            @elseif($plan_form->plan_form_pic_submission_status == 12)<span class="dd-pill dd-pill--ok">{{ strtoupper($plan_form->pic_submission_status_label) }}</span>
                                            @elseif($plan_form->plan_form_pic_submission_status == 11)<span class="dd-pill dd-sa-pill--bad">{{ strtoupper($plan_form->pic_submission_status_label) }}</span>
                                            @else <span class="dd-pill dd-sa-pill--na">N/A</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('dana-ru.kewangan.perbelanjaan.program.show', $plan_form->plan_form_id) }}" class="btn dd-pa-icon dd-pa-icon--primary" data-toggle="tooltip" data-tippy-content="Lihat borang program" aria-label="Lihat borang program"><i data-feather="eye" class="w-4 h-4"></i></a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr class="dd-pa-emptyrow">
                                        <td class="text-center" colspan="10">Tiada rekod.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                                @empty
                                <tbody>
                                    <tr class="dd-pa-emptyrow">
                                        <td class="text-center" colspan="10">Tiada rekod.</td>
                                    </tr>
                                </tbody>
                                @endforelse
                            </table>
                        </div>
                    </div>
                </div>
            </section>
            {{-- <div class="g-col-12 mt-6 box">
                <div class="p-5">
                    
                </div>
            </div> --}}
        </div>
    </div>
</div>
</div>
@endslot
@push('custom-js')
<script>

    $('#agihan_semula_list').trigger('change');
    $('#agihan_list').trigger('change');

    function penggal(plan_id) {
        window.location = window.location.origin + '/dana-ru/kewangan/perbelanjaan/program/term/' + plan_id + '/';
    }

    function changeAgihan(plan_id) {
        $(".list-body").addClass('d-none');
        $("#term_"+plan_id).removeClass('d-none');
        $("#list_"+plan_id).removeClass('d-none');
        $("#agihan_id").val(plan_id);
    }

    function changeAgihanSemula(plan_id) {
        $(".as-list-body").addClass('d-none');
        $("#as_list_"+plan_id).removeClass('d-none');
        $("#agihan_semula_id").val(plan_id);
    }
</script>
@endpush
@endcomponent