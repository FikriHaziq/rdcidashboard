{{-- Dana RU summary cards (Rumusan Dana, Agihan vs Garis Panduan, Agihan Semula, Pengumpulan Dana, Pindahan).
     Used by cadangan-agihan/index, cadangan-agihan/keseluruhan and kewangan/pengesahan-agihan (page="summary").
     Styles: theme/css/dru-dashboard.css, section "Summary cards (.dd-info)". Each column carries .dru-dash so it is styled on every page that loads the stylesheet.
     Bars are visual only: fill = actual % / guideline % (capped at 100), and .dd-over marks a component above its guideline (colour 6). --}}
@php
    $ddBar = function ($pct, $target) { return $target > 0 ? round(max(0, min(100, ((float) $pct) / $target * 100)), 2) : 0; };
@endphp
<!-- BEGIN: General Report -->
@if (in_array($type, [null, 'cadangan_agihan']))
@php
    $ddFundBar = ($infoData['fund'] ?? 0) > 0 ? round(max(0, min(100, $infoData['total'] / $infoData['fund'] * 100)), 2) : 0;
@endphp
<div class="g-col-12 g-col-xl-4 dru-dash dd-info-col">
    <section class="dd-info-card intro-y">
        <header class="dd-info-head">
            <h2 class="dd-info-title">RUMUSAN DANA</h2>
            <div class="dd-info-actions">
                @if($page != "summary")
                @if($plan->status == '1')<span class="dd-status dd-status--grey">{{ $plan->getStatus->description ?? $plan->getStatus->name }}</span>@endif
                @if($plan->status == '2')<span class="dd-status dd-status--indigo">{{ $plan->getStatus->description ?? $plan->getStatus->name }}</span>@endif
                @if($plan->status == '3')<span class="dd-status dd-status--indigo">{{ $plan->getStatus->description ?? $plan->getStatus->name }}</span>@endif
                @if($plan->status == '4')<span class="dd-status dd-status--green">{{ $plan->getStatus->description ?? $plan->getStatus->name }}</span>@endif
                @if($plan->status == '5')<span class="dd-status dd-status--orange">{{ $plan->getStatus->description ?? $plan->getStatus->name }}</span>@endif
                @if($plan->status == '6')<span class="dd-status dd-status--green">{{ $plan->getStatus->description ?? $plan->getStatus->name }}</span>@endif
                @endif
                @if ($page != "summary" && getAccessControl('dru_bca'))
                @if (in_array($plan->status, [1,4,5]))
                <button class="btn btn-sm dd-icon-btn" type="button" data-bs-toggle="modal" data-bs-target="#editFund" title="Edit Dana Diterima" aria-label="Edit Dana Diterima"> <i data-feather="edit" class="w-4 h-4"></i></button>
                @endif
                @endif
            </div>
        </header>
        <div class="dd-info-body">
            <div class="dd-stat">
                <div class="dd-stat-label">DANA DITERIMA</div>
                <div class="dd-stat-value">RM {{ number_format($infoData['fund'], 2, '.', ',') }}</div>
            </div>
            <div class="dd-meter" role="img" aria-label="Dana telah diagih berbanding dana diterima"><span class="dd-meter-fill" style="width: {{ $ddFundBar }}%"></span></div>
            <div class="dd-stat-pair">
                <div class="dd-stat">
                    <div class="dd-stat-label"><span class="dd-dot dd-dot--done"></span>DANA TELAH DIAGIH</div>
                    <div class="dd-stat-sub text-theme-9">RM {{ number_format($infoData['total'], 2, '.', ',') }} </div>
                </div>
                <div class="dd-stat">
                    <div class="dd-stat-label"><span class="dd-dot dd-dot--left"></span>DANA BELUM DIAGIH</div>
                    <div class="dd-stat-sub text-theme-10">RM {{ number_format(($infoData['fund'] - $infoData['total']), 2, '.', ',') }} </div>
                </div>
            </div>
        </div>
    </section>
</div>
<!-- END: General Report -->
<!-- BEGIN: Visitors -->
<div class="g-col-12 g-col-xl-8 dru-dash dd-info-col">
    <section class="dd-info-card intro-y">
        <header class="dd-info-head dd-cmp-head">
            <h2 class="dd-info-title">AGIHAN (20%-60%-20%)</h2>
            <span class="dd-info-vs">vs</span>
            <h2 class="dd-info-title dd-info-title--guide">GARIS PANDUAN AGIHAN (20%-60%-20%)</h2>
        </header>
        <div class="dd-info-body dd-cmp">
            <div class="dd-cmp-row dd-cmp--do @if($infoData['do_color'] == 6) dd-over @endif">
                <div class="dd-cmp-name"><span class="dd-dot"></span><span>DANA OPERASI (20%)</span></div>
                <div class="dd-cmp-actual">
                    <div class="dd-cmp-amt">RM {{ number_format($infoData['do'], 2, '.', ',') }}</div>
                    <div class="bg-theme-{{$infoData['do_color']}} rounded-pill dd-pct">{{ number_format($infoData['do_percent'], 2, '.', ',') }}%</div>
                    <div class="text-theme-{{$infoData['do_color']}} d-flex align-items-center dd-gap tooltip cursor-pointer" title="2% Lower than last month"> {{ number_format(abs(20 - $infoData['do_percent']), 2, '.', ',') }}% <i data-feather="chevron-up" class="w-4 h-4 ms-0.5"></i> </div>
                </div>
                <div class="dd-cmp-bar"><span class="dd-cmp-fill" style="width: {{ $ddBar($infoData['do_percent'], 20) }}%"></span></div>
                <div class="dd-cmp-guide">
                    <div class="dd-cmp-amt">RM {{ number_format(baselineCost($infoData['fund'], 20), 2, '.', ',') }}</div>
                    <div class="dd-pct dd-pct--guide">20%</div>
                </div>
            </div>
            <div class="dd-cmp-row dd-cmp--gp @if($infoData['gp_color'] == 6) dd-over @endif">
                <div class="dd-cmp-name"><span class="dd-dot"></span><span>GERAN PENYELIDIKAN (60%)</span></div>
                <div class="dd-cmp-actual">
                    <div class="dd-cmp-amt">RM {{ number_format($infoData['gp'], 2, '.', ',') }}</div>
                    <div class="bg-theme-{{$infoData['gp_color']}} rounded-pill dd-pct">{{ number_format($infoData['gp_percent'], 2, '.', ',') }}%</div>
                    <div class="text-theme-{{$infoData['gp_color']}} d-flex align-items-center dd-gap tooltip cursor-pointer" title="2% Lower than last month"> {{ number_format(abs(60 - $infoData['gp_percent']), 2, '.', ',') }}% <i data-feather="chevron-down" class="w-4 h-4 ms-0.5"></i> </div>
                </div>
                <div class="dd-cmp-bar"><span class="dd-cmp-fill" style="width: {{ $ddBar($infoData['gp_percent'], 60) }}%"></span></div>
                <div class="dd-cmp-guide">
                    <div class="dd-cmp-amt">RM {{ number_format(baselineCost($infoData['fund'], 60), 2, '.', ',') }}</div>
                    <div class="dd-pct dd-pct--guide">60%</div>
                </div>
            </div>
            <div class="dd-cmp-row dd-cmp--pp @if($infoData['pp_color'] == 6) dd-over @endif">
                <div class="dd-cmp-name"><span class="dd-dot"></span><span>PEMBELIAN & PENYELENGGARAAN<br /> ALATAN PENYELIDIKAN (20%)</span></div>
                <div class="dd-cmp-actual">
                    <div class="dd-cmp-amt">RM {{ number_format($infoData['pp'], 2, '.', ',') }}</div>
                    <div class="bg-theme-{{$infoData['pp_color']}} rounded-pill dd-pct">{{ number_format($infoData['pp_percent'], 2, '.', ',') }}%</div>
                    <div class="text-theme-{{$infoData['pp_color']}} d-flex align-items-center dd-gap tooltip cursor-pointer" title="2% Lower than last month"> {{ number_format(abs(20 - $infoData['pp_percent']), 2, '.', ',') }}% <i data-feather="chevron-down" class="w-4 h-4 ms-0.5"></i> </div>
                </div>
                <div class="dd-cmp-bar"><span class="dd-cmp-fill" style="width: {{ $ddBar($infoData['pp_percent'], 20) }}%"></span></div>
                <div class="dd-cmp-guide">
                    <div class="dd-cmp-amt">RM {{ number_format(baselineCost($infoData['fund'], 20), 2, '.', ',') }}</div>
                    <div class="dd-pct dd-pct--guide">20%</div>
                </div>
            </div>
        </div>
    </section>
</div>
@endif
@if (in_array($type, ['pengumpulan_dana']))
<div class="g-col-12 g-col-xl-4 dru-dash dd-info-col">
    <section class="dd-info-card intro-y">
        <header class="dd-info-head">
            <h2 class="dd-info-title">PENGUMPULAN DANA</h2>
            <div class="dd-info-actions">
                @if($plan->status == '1')<span class="dd-status dd-status--grey">{{ $plan->getStatus->description ?? $plan->getStatus->name }}</span>@endif
                @if($plan->status == '2')<span class="dd-status dd-status--indigo">{{ $plan->getStatus->description ?? $plan->getStatus->name }}</span>@endif
                @if($plan->status == '3')<span class="dd-status dd-status--indigo">{{ $plan->getStatus->description ?? $plan->getStatus->name }}</span>@endif
                @if($plan->status == '4')<span class="dd-status dd-status--green">{{ $plan->getStatus->description ?? $plan->getStatus->name }}</span>@endif
                @if($plan->status == '5')<span class="dd-status dd-status--orange">{{ $plan->getStatus->description ?? $plan->getStatus->name }}</span>@endif
                @if($plan->status == '6')<span class="dd-status dd-status--green">{{ $plan->getStatus->description ?? $plan->getStatus->name }}</span>@endif
            </div>
        </header>
        <div class="dd-info-body">
            <div class="dd-stat">
                <div class="dd-stat-label">DANA TERKUMPUL</div>
                <div class="dd-stat-value text-theme-10">RM {{ number_format($plan->amount, 2, '.', ',') }} </div>
            </div>
            <div class="dd-info-foot">
                <a href="{{ route('dana-ru.cadangan-agihan.index', ['year'=> $year, 'type' => 'agihan_semula', 'plan_id' => $plan->parent_id]) }}" class="btn btn-sm dd-back-btn"><i data-feather="arrow-left" class="d-none d-sm-block w-4 h-4 me-2"></i>Agihan Semula</a>
            </div>
        </div>
    </section>
</div>
@endif
@php
    $agihan_semula_list_count = count($infoData['agihan_semula_lists']);
@endphp
@if (in_array($type, [null, 'agihan_semula']) && $agihan_semula_list_count > 0)
@php
    $ddAs = $infoData['agihan_semula_lists'][$agihan_semula_list_count-1];
@endphp
<div class="g-col-12 dru-dash dd-info-col">
    <section class="dd-info-card intro-y">
        <header class="dd-info-head">
            <h2 class="dd-info-title">RUMUSAN AGIHAN SEMULA</h2>
            <div class="dd-info-actions">
                @if($page == "summary")
                <div class="input-group input-group-sm dd-info-select">
                    <div class="input-group-text">AGIHAN</div>
                    <select class="form-select" onchange="setRumusanAgihanSemula(this.value)">
                        @foreach ($infoData['agihan_semula_lists'] as $key => $list)
                        <option value="{{ $key }}" @if (($key+1) == $agihan_semula_list_count) selected @endif>{{ $list['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                @endif
                @if($page != "summary")
                    @if($childPlan && $childPlan->status == 6)
                        @if($plan->status == '1')<span class="dd-status dd-status--grey">{{ $plan->getStatus->description ?? $plan->getStatus->name }}</span>@endif
                        @if($plan->status == '2')<span class="dd-status dd-status--indigo">{{ $plan->getStatus->description ?? $plan->getStatus->name }}</span>@endif
                        @if($plan->status == '3')<span class="dd-status dd-status--indigo">{{ $plan->getStatus->description ?? $plan->getStatus->name }}</span>@endif
                        @if($plan->status == '4')<span class="dd-status dd-status--green">{{ $plan->getStatus->description ?? $plan->getStatus->name }}</span>@endif
                        @if($plan->status == '5')<span class="dd-status dd-status--orange">{{ $plan->getStatus->description ?? $plan->getStatus->name }}</span>@endif
                        @if($plan->status == '6')<span class="dd-status dd-status--green">{{ $plan->getStatus->description ?? $plan->getStatus->name }}</span>@endif
                    @else
                        @if(!$childPlan)
                            <form id="pengumpulanDanaForm" action="{{ route('dana-ru.cadangan-agihan.store-fund-collection') }}" method="post">
                                @csrf
                                <input type="hidden" name="year" value="{{ $year }}">
                                <input type="hidden" name="parent_id" value="{{ $plan->id }}">
                            </form>
                            <button type="submit" form="pengumpulanDanaForm" class="btn btn-sm btn-success-soft"><i data-feather="plus" class="d-none d-sm-block w-4 h-4 me-2"></i> Pengumpulan dana </button>
                        @endif
                    @endif
                @endif
            </div>
        </header>
        <div class="dd-info-body dd-as">
            <div class="dd-as-main">
                @if($page == "summary")
                <div class="dd-stat">
                    <div class="dd-stat-label">DANA AGIHAN SEMULA</div>
                    <div id="as_total" class="dd-stat-value text-theme-10">RM {{ number_format($ddAs['fund'], 2, '.', ',') }} </div>
                </div>
                <div class="dd-stat-pair">
                    <div class="dd-stat">
                        <div class="dd-stat-label"><span class="dd-dot dd-dot--done"></span>DANA TELAH DIAGIH</div>
                        <div class="dd-stat-sub text-theme-9">RM {{ number_format($ddAs['total'], 2, '.', ',') }} </div>
                    </div>
                    <div class="dd-stat">
                        <div class="dd-stat-label"><span class="dd-dot dd-dot--left"></span>DANA BELUM DIAGIH</div>
                        <div class="dd-stat-sub text-theme-10">RM {{ number_format(($ddAs['fund'] - $ddAs['total']), 2, '.', ',') }} </div>
                    </div>
                </div>
                @endif
                @if($page != "summary")
                    @if($childPlan && $childPlan->status == 6)
                        <div class="dd-stat">
                            <div class="dd-stat-label">DANA AGIHAN SEMULA</div>
                            <a href="{{ route('dana-ru.cadangan-agihan.index', ['year'=> $year, 'type' => 'pengumpulan_dana', 'plan_id' => $childPlan->id]) }}" class="btn {{ $childPlanState['btn'] }} dd-linktile">
                                RM {{ number_format($childPlan->amount, 2, '.', ',') }}
                                <span class="dd-linktile-icon {{ $childPlanState['icon_bg'] }}"> <i data-feather="{{ $childPlanState['icon'] }}" class="w-4 h-4"></i> </span>
                            </a>
                        </div>
                        <div class="dd-stat-pair">
                            <div class="dd-stat">
                                <div class="dd-stat-label"><span class="dd-dot dd-dot--done"></span>DANA TELAH DIAGIH</div>
                                <div class="dd-stat-sub text-theme-9">RM {{ number_format($ddAs['total'], 2, '.', ',') }} </div>
                            </div>
                            <div class="dd-stat">
                                <div class="dd-stat-label"><span class="dd-dot dd-dot--left"></span>DANA BELUM DIAGIH</div>
                                <div class="dd-stat-sub text-theme-10">RM {{ number_format(($childPlan->amount - $ddAs['total']), 2, '.', ',') }} </div>
                            </div>
                        </div>
                    @else
                        @if(!$childPlan)
                            <p class="dd-info-hint">Mulakan Pengumpulan Dana untuk mengumpul dana bagi agihan semula ini.</p>
                        @else
                            <div class="dd-stat">
                                <div class="dd-stat-label">DANA AGIHAN SEMULA</div>
                                <a href="{{ route('dana-ru.cadangan-agihan.index', ['year'=> $year, 'type' => 'pengumpulan_dana', 'plan_id' => $childPlan->id]) }}" class="btn {{ $childPlanState['btn'] }} dd-linktile tooltip" title="Status: {{ $childPlan->getStatus->description ?? $childPlan->getStatus->name }}">
                                    RM {{ number_format($childPlan->amount, 2, '.', ',') }}
                                    <span class="dd-linktile-icon {{ $childPlanState['icon_bg'] }}"> <i data-feather="{{ $childPlanState['icon'] }}" class="w-4 h-4"></i> </span>
                                </a>
                            </div>
                        @endif
                    @endif
                @endif
            </div>
            <div class="dd-cmp">
                <div class="dd-cmp-cols">
                    <h3 class="dd-info-title">AGIHAN (20%-60%-20%)</h3>
                    <h3 class="dd-info-title dd-info-title--guide">GARIS PANDUAN AGIHAN (20%-60%-20%)</h3>
                </div>
                <div class="dd-cmp-row dd-cmp--do @if($ddAs['do_color'] == 6) dd-over @endif">
                    <div class="dd-cmp-name"><span class="dd-dot"></span><span>DANA OPERASI (20%)</span></div>
                    <div class="dd-cmp-actual">
                        <div id="as_do" class="dd-cmp-amt">RM {{ number_format($ddAs['do'], 2, '.', ',') }}</div>
                        <div id="as_do_percent" class="bg-theme-{{$ddAs['do_color']}} rounded-pill dd-pct">{{ number_format($ddAs['do_percent'], 2, '.', ',') }}%</div>
                        <div id="as_do_percent_balance" class="text-theme-{{$ddAs['do_color']}} d-flex align-items-center dd-gap tooltip cursor-pointer" title="2% Lower than last month"> {{ number_format(abs(20 - $ddAs['do_percent']), 2, '.', ',') }}% </div>
                    </div>
                    <div class="dd-cmp-bar"><span id="as_do_bar" class="dd-cmp-fill" style="width: {{ $ddBar($ddAs['do_percent'], 20) }}%"></span></div>
                    <div class="dd-cmp-guide">
                        <div id="as_do_baseline" class="dd-cmp-amt">RM {{ number_format($ddAs['do_baseline'], 2, '.', ',') }}</div>
                        <div class="dd-pct dd-pct--guide">20%</div>
                    </div>
                </div>
                <div class="dd-cmp-row dd-cmp--gp @if($ddAs['gp_color'] == 6) dd-over @endif">
                    <div class="dd-cmp-name"><span class="dd-dot"></span><span>GERAN PENYELIDIKAN (60%)</span></div>
                    <div class="dd-cmp-actual">
                        <div id="as_gp" class="dd-cmp-amt">RM {{ number_format($infoData['gp'], 2, '.', ',') }}</div>
                        <div id="as_gp_percent" class="bg-theme-{{$ddAs['gp_color']}} rounded-pill dd-pct">{{ number_format($ddAs['gp_percent'], 2, '.', ',') }}%</div>
                        <div id="as_gp_percent_balance" class="text-theme-{{$ddAs['gp_color']}} d-flex align-items-center dd-gap tooltip cursor-pointer" title="2% Lower than last month"> {{ number_format(abs(60 - $ddAs['gp_percent']), 2, '.', ',') }}% </div>
                    </div>
                    <div class="dd-cmp-bar"><span id="as_gp_bar" class="dd-cmp-fill" style="width: {{ $ddBar($ddAs['gp_percent'], 60) }}%"></span></div>
                    <div class="dd-cmp-guide">
                        <div id="as_gp_baseline" class="dd-cmp-amt">RM {{ number_format($ddAs['gp_baseline'], 2, '.', ',') }}</div>
                        <div class="dd-pct dd-pct--guide">60%</div>
                    </div>
                </div>
                <div class="dd-cmp-row dd-cmp--pp @if($ddAs['pp_color'] == 6) dd-over @endif">
                    <div class="dd-cmp-name"><span class="dd-dot"></span><span>PEMBELIAN & PENYELENGGARAAN<br /> ALATAN PENYELIDIKAN (20%)</span></div>
                    <div class="dd-cmp-actual">
                        <div id="as_pp" class="dd-cmp-amt">RM {{ number_format($ddAs['pp'], 2, '.', ',') }}</div>
                        <div id="as_pp_percent" class="bg-theme-{{$ddAs['pp_color']}} rounded-pill dd-pct">{{ number_format($ddAs['pp_percent'], 2, '.', ',') }}%</div>
                        <div id="as_pp_percent_balance" class="text-theme-{{$ddAs['pp_color']}} d-flex align-items-center dd-gap tooltip cursor-pointer" title="2% Lower than last month"> {{ number_format(abs(20 - $ddAs['pp_percent']), 2, '.', ',') }}%</div>
                    </div>
                    <div class="dd-cmp-bar"><span id="as_pp_bar" class="dd-cmp-fill" style="width: {{ $ddBar($ddAs['pp_percent'], 20) }}%"></span></div>
                    <div class="dd-cmp-guide">
                        <div id="as_pp_baseline" class="dd-cmp-amt">RM {{ number_format($ddAs['pp_baseline'], 2, '.', ',') }}</div>
                        <div class="dd-pct dd-pct--guide">20%</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endif
@php
    $pindahan_list_count = count($infoData['pindahan_lists']);
@endphp
@if (in_array($type, [null, 'pindahan']) && $pindahan_list_count > 0)
<div class="g-col-12 g-col-xl-4 dru-dash dd-info-col">
    <section class="dd-info-card intro-y">
        <header class="dd-info-head">
            <h2 class="dd-info-title">RUMUSAN PINDAHAN</h2>
            <div class="dd-info-actions">
                @if($page == "summary")
                <div class="input-group input-group-sm dd-info-select">
                    <div class="input-group-text">PINDAHAN</div>
                    <select class="form-select" onchange="setRumusanPindahan(this.value)">
                        @foreach ($infoData['pindahan_lists'] as $key => $list)
                        <option value="{{ $key }}" @if (($key+1) == $pindahan_list_count) selected @endif>{{ $list['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                @endif
                @if($page != "summary")
                @if($plan->status == '1')<span class="dd-status dd-status--grey">{{ $plan->getStatus->description ?? $plan->getStatus->name }}</span>@endif
                @if($plan->status == '2')<span class="dd-status dd-status--indigo">{{ $plan->getStatus->description ?? $plan->getStatus->name }}</span>@endif
                @if($plan->status == '3')<span class="dd-status dd-status--indigo">{{ $plan->getStatus->description ?? $plan->getStatus->name }}</span>@endif
                @if($plan->status == '4')<span class="dd-status dd-status--green">{{ $plan->getStatus->description ?? $plan->getStatus->name }}</span>@endif
                @if($plan->status == '5')<span class="dd-status dd-status--orange">{{ $plan->getStatus->description ?? $plan->getStatus->name }}</span>@endif
                @if($plan->status == '6')<span class="dd-status dd-status--green">{{ $plan->getStatus->description ?? $plan->getStatus->name }}</span>@endif
                @endif
            </div>
        </header>
        <div class="dd-info-body">
            <div class="dd-stat">
                <div class="dd-stat-label">JUMLAH PINDAHAN</div>
                <div id="p_total" class="dd-stat-value text-theme-10">RM {{ number_format($infoData['pindahan_lists'][$pindahan_list_count-1]['total'], 2, '.', ',') }} </div>
            </div>
        </div>
    </section>
</div>
@endif
<!-- END: Visitors -->
<!-- BEGIN: Users By Age -->
{{-- <div class="g-col-12 g-col-sm-4 mt-2 mt-lg-6 mt-xl-2">
    <div class="intro-y d-flex align-items-center h-10">
        <h2 class="fs-lg fw-medium truncate me-5">
            
        </h2>
    </div>
    <div class="report-box-2 intro-y mt-5">
        <div class="box p-5">
            <div class="tab-content mt-6">
                <div class="tab-pane fade show active" id="active-users" role="tabpanel" aria-labelledby="active-users-tab">
                    <div class="position-relative">
                        <canvas class="mt-3" id="report-donut-chart" height="150"></canvas>
                        <div class="d-flex flex-column justify-content-center align-items-center position-absolute w-full h-full top-0 start-0">
                            <div class="fs-2xl fw-medium">RM 25M</div>
                            <div class="text-gray-600 dark-text-gray-600 mt-0.5">Dana Agihan</div>
                        </div>
                    </div>
                    <div class="mt-5">
                        <div class="d-flex align-items-center">
                            <div class="w-2 h-2 bg-theme-11 rounded-circle me-3"></div>
                            <span class="truncate">TD</span> 
                            <div class="h-px flex-1 border border-end border-dashed border-gray-300 mx-3 d-xl-none"></div>
                            <span class="fw-medium ms-xl-auto">RM 5,170,000.00</span> 
                            <span class="fw-medium ms-xl-auto">21%</span> 
                        </div>
                        <div class="d-flex align-items-center mt-4">
                            <div class="w-2 h-2 bg-theme-1 rounded-circle me-3"></div>
                            <span class="truncate">RP</span> 
                            <div class="h-px flex-1 border border-end border-dashed border-gray-300 mx-3 d-xl-none"></div>
                            <span class="fw-medium ms-xl-auto">RM 19,585,737.94</span> 
                            <span class="fw-medium ms-xl-auto">77%</span> 
                        </div>
                        <div class="d-flex align-items-center mt-4">
                            <div class="w-2 h-2 bg-theme-12 rounded-circle me-3"></div>
                            <span class="truncate">WC</span> 
                            <div class="h-px flex-1 border border-end border-dashed border-gray-300 mx-3 d-xl-none"></div>
                            <span class="fw-medium ms-xl-auto">RM 0.00</span> 
                            <span class="fw-medium ms-xl-auto">0%</span> 
                        </div>
                        <div class="d-flex align-items-center mt-4">
                            <div class="w-2 h-2 bg-theme-6 rounded-circle me-3"></div>
                            <span class="truncate">BGC</span> 
                            <div class="h-px flex-1 border border-end border-dashed border-gray-300 mx-3 d-xl-none"></div>
                            <span class="fw-medium ms-xl-auto">RM 200,000.00</span> 
                            <span class="fw-medium ms-xl-auto">2%</span> 
                        </div>
                        <div class="d-flex align-items-center mt-4">
                            <div class="w-2 h-2 bg-gray-600 rounded-circle me-3"></div>
                            <span class="truncate">Baki Dana</span> 
                            <div class="h-px flex-1 border border-end border-dashed border-gray-300 mx-3 d-xl-none"></div>
                            <span class="fw-medium ms-xl-auto">RM 0.00</span> 
                            <span class="fw-medium ms-xl-auto">0%</span> 
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> --}}
<!-- END: Users By Age -->
@if($page != "summary")
<x-modal modal-id="editFund" title="Dana Diterima" form-id="edit-fund-form">
    <form id="edit-fund-form" action="{{ route('dana-ru.cadangan-agihan.store-additional-plan', $year) }}" method="post">
        @csrf
        <label for="amount" class="form-label">Amaun</label>
        <div class="input-group">
            <div id="fund" class="input-group-text">RM</div> 
            <input type="hidden" name="type" value="set_amount">
            <input type="hidden" name="plan_id" value="{{ $plan->id }}">
            <input type="text" name="fund" class="form-control bg-white input-mask" value="{{ $infoData['fund'] ?? '' }}" data-inputmask="'alias': 'decimal', 'groupSeparator': ',', 'autoGroup': true, 'digits': 2, 'digitsOptional': false, 'placeholder': '0'">
        </div>
    </form>
</x-modal>
@endif

@push('custom-js')
<script>
    const infoData = {!! json_encode($infoData) !!};
    function setRumusanAgihanSemula(key) {
        list = infoData.agihan_semula_lists[key];
        $('#as_total').html('RM ' + list.total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));

        $('#as_do').html('RM ' + list.do.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
        $('#as_do_percent').removeClass('bg-theme-6 bg-theme-10').addClass('bg-theme-'+list.do_color);
        $('#as_do_percent').html(list.do_percent.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + "%");
        $('#as_do_percent_balance').removeClass('text-theme-6 text-theme-10').addClass('text-theme-'+list.do_color);
        $('#as_do_percent_balance').html(Math.abs(20 - list.do_percent).toFixed(2) + "%");

        $('#as_gp').html('RM ' + list.gp.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
        $('#as_gp_percent').removeClass('bg-theme-6 bg-theme-10').addClass('bg-theme-'+list.gp_color);
        $('#as_gp_percent').html(list.gp_percent.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + "%");
        $('#as_gp_percent_balance').removeClass('text-theme-6 text-theme-10').addClass('text-theme-'+list.gp_color);
        $('#as_gp_percent_balance').html(Math.abs(60 - list.gp_percent).toFixed(2) + "%");

        $('#as_pp').html('RM ' + list.pp.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
        $('#as_pp_percent').removeClass('bg-theme-6 bg-theme-10').addClass('bg-theme-'+list.pp_color);
        $('#as_pp_percent').html(list.pp_percent.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + "%");
        $('#as_pp_percent_balance').removeClass('text-theme-6 text-theme-10').addClass('text-theme-'+list.pp_color);
        $('#as_pp_percent_balance').html(Math.abs(20 - list.pp_percent).toFixed(2) + "%");

        $('#as_do_baseline').html("RM " + list.do_baseline.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
        $('#as_gp_baseline').html("RM " + list.gp_baseline.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
        $('#as_pp_baseline').html("RM " + list.pp_baseline.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));

        // compare bars (visual only): actual % against the guideline %, capped at 100; .dd-over when above the guideline
        [['do', 20], ['gp', 60], ['pp', 20]].forEach(function (c) {
            var pct = Number(list[c[0] + '_percent']) || 0;
            $('#as_' + c[0] + '_bar').css('width', Math.max(0, Math.min(100, pct / c[1] * 100)) + '%')
                .closest('.dd-cmp-row').toggleClass('dd-over', Number(list[c[0] + '_color']) === 6);
        });
    }

    function setRumusanPindahan(key) {
        list = infoData.pindahan_lists[key];
        $('#p_total').html('RM ' + list.total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
    }
    
</script>
@endpush

