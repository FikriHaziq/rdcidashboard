@component("layouts.app")
@slot("module") Dana RU @endslot
@slot("submodule") Pengesahan Agihan @endslot
@push('custom-css')
<link href="{{ asset('theme/css/dru-dashboard.css') }}?v=29" rel="stylesheet" />
@endpush
@slot("content")
{{-- Senarai Agihan (list). Styled from dru-dashboard.css ("Senarai Agihan", .dd-sa, on top of .dd-pa). Layout, classes and labels only:
     the year switch keeps x-title's select/onchange, and the data, links and every @if/@forelse are unchanged. --}}
<div class="dru-dash dd-pa dd-sa">
@include('dana-ru.dashboard.partials.header', [
    'eyebrow' => 'Dana RU · Senarai Agihan',
    'title' => 'Senarai Agihan ' . $year,
    'subtitle' => 'Agihan yang diterima, status perbelanjaan dan laporan bagi setiap program.',
    'filter' => 'dana-ru.senarai-agihan.partials.year-switch',
])
<div class="grid columns-12 gap-6">
    <div class="g-col-12">
        <div class="grid columns-12 gap-6">
            @if (!$plans)
            <div class="g-col-12 mt-6 intro-y">
                <div class="alert alert-secondary-soft alert-dismissible fade show d-flex align-items-center dd-pa-alert" role="alert">
                    <i data-feather="alert-circle" class="w-5 h-5 me-2"></i>
                    <span>Tiada rekod.</span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"> <i data-feather="x" class="w-4 h-4"></i> </button>
                </div>
            </div>
            @else
            <section class="g-col-12 mt-6 dd-pa-card intro-y">
                <header class="dd-pa-card-head">
                    <div class="dd-pa-card-title">
                        <h2>Senarai Agihan</h2>
                        <p>Klik ikon mata untuk perakuan Lampiran A atau kemas kini laporan perbelanjaan.</p>
                    </div>
                </header>
                <div class="dd-sa-listbody">
                <div class="dd-pa-tablewrap">
                    <table class="table dd-pa-table dd-sa-table">
                        <thead>
                            <tr>
                                <th class="text-nowrap">No.</th>
                                <th class="text-nowrap">MRUN</th>
                                <th class="text-nowrap">BPKI</th>
                                <th class="text-nowrap">KETUA PROGRAM</th>
                                <th class="text-nowrap">PEGAWAI BERTANGGUNGJAWAB</th>
                                <th class="text-nowrap">PTJ PIC</th>
                                <th class="text-nowrap">JENIS AGIHAN</th>
                                <th class="text-nowrap">CHARGELINE</th>
                                <th class="text-nowrap">KPI {{ $year }}</th>
                                <th class="text-nowrap text-end">PERUNTUKAN AGIHAN {{ $year }}</th>
                                <th class="text-nowrap text-end">PERBELANJAAN {{ $year }}</th>
                                <th class="text-nowrap text-end">KOMITMEN {{ $year }}</th>
                                <th class="text-nowrap text-end">BAKI PERUNTUKAN {{ $year }}</th>
                                <th class="text-center dd-sa-statuscol">REPORT STATUS</th>

                                {{-- <th class="text-nowrap">CATATAN</th> --}}
                                {{-- @if (in_array($plan->status,[1, 4, 5, 6])) --}}
                                <th class="text-nowrap text-center"><span class="visually-hidden">Tindakan</span></th>
                                {{-- @endif --}}
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($plan_forms as $i=>$plan_form)
                            <tr>
                                <td class="text-nowrap dd-pa-no">{{ $i+1 }}</td>
                                <td class="text-nowrap"><span class="dd-pa-code">{{ $plan_form->mrun_code }}</span></td>
                                <td class="text-nowrap"><span class="dd-pa-code">{{ $plan_form->bpki_code }}</span></td>
                                <td class="text-nowrap">{{ $plan_form->pic_name }}</td>
                                <td class="text-nowrap dd-pa-members">{!! $plan_form->member_name !!}</td>
                                <td class="text-nowrap">{{ $plan_form->ptj }}</td>
                                <td class="text-nowrap">{{ strtoupper($plan_form->ddf_title) }} </td>
                                <td class="text-nowrap dd-pa-mono">
                                    @if($plan_form->ddf_status == 'active')
                                    Q.{{ getAppendedPtjCode($plan_form->ptj_code, 7) }}.{{ $plan_form->ddf_code }}.{{ getProjectSecondCode($plan_form->ddf_code_2) }}
                                    @endif
                                </td>
                                <td class="text-nowrap dd-sa-kpi">
                                    {!! $plan_form->main_kpi_details !!}
                                    <br />
                                    {!! $plan_form->kpi_details !!}
                                </td>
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
                                <td class="text-nowrap text-center">
                                    <div class="dd-pa-actions">
                                        <a href="{{ $plan_form->plan_form_declaration_date ? route('dana-ru.senarai-agihan.form', ['year'=>$year,'id'=>$plan_form->plan_form_id]) : route('dana-ru.senarai-agihan.show', $plan_form->plan_form_id) }}" class="btn dd-pa-icon dd-pa-icon--primary" data-toggle="tooltip" data-tippy-content="{{ $plan_form->plan_form_declaration_date ? 'Lihat borang agihan' : 'Perakuan Lampiran A' }}" aria-label="{{ $plan_form->plan_form_declaration_date ? 'Lihat borang agihan' : 'Perakuan Lampiran A' }}"><i data-feather="eye" class="w-4 h-4"></i></a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr class="dd-pa-emptyrow">
                                <td class="text-center" colspan="13">Tiada rekod.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                </div>
            </section>
            @endif
        </div>
    </div>
</div>
</div>
@endslot
@push('custom-js')
<script>
    
</script>
@endpush
@endcomponent