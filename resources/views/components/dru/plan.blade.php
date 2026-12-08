{{-- Plan bar + the three plan modals (Cadangan Agihan, Agihan Semula, Pindahan). Used by cadangan-agihan/index and keseluruhan.
     The shared x-modal is unchanged: each modal body holds a .dd-plan-modal wrapper (the theme moves open modals to <body>, so the scope travels inside the modal) and is styled from dru-dashboard.css ("Plan modals"). --}}
@php
    $ddOpenPlan = request('plan_id');
    $ddStatus = function ($p) { $s = optional($p->getStatus); return $s->description ?? $s->name; };
    $ddStatusTone = function ($p) { return [1 => 'grey', 2 => 'indigo', 3 => 'indigo', 4 => 'green', 5 => 'orange', 6 => 'green'][(int) $p->status] ?? 'grey'; };
@endphp
<div class="g-col-12">
    <div class="intro-y d-block d-sm-flex align-items-center h-10">
        <a href="{{ route('dana-ru.cadangan-agihan.index', ["year"=>$year]) }}" class="btn @if(!$type) btn-dark @else btn-primary @endif me-2">Keseluruhan</a>
        <button type="button" class="btn @if($type == 'cadangan_agihan') btn-dark @else btn-primary @endif me-2" data-bs-toggle="modal" data-bs-target="#agihanTambahan">Cadangan Agihan</button>
        <button type="button" class="btn @if($type == 'agihan_semula') btn-dark @else btn-primary @endif me-2" data-bs-toggle="modal" data-bs-target="#agihanSemula">Agihan Semula</button>
        <button type="button" class="btn @if($type == 'pindahan') btn-dark @else btn-primary @endif" data-bs-toggle="modal" data-bs-target="#pindahan">Pindahan</button>
    </div>
</div>
<x-modal modal-id="agihanTambahan" title="Cadangan Agihan" :footerFlag="false">
    <div class="dru-dash dd-plan-modal">
    <p class="dd-pm-intro">Pilih agihan asal atau tambahan untuk dilihat.</p>
    <div class="dd-pm-list">
    @foreach ($plans->whereIn('type', [1,2]) as $plan)
    <a href="{{ route('dana-ru.cadangan-agihan.index', ['year'=> $year, 'type' => 'cadangan_agihan', 'plan_id' => $plan->id]) }}" class="dd-pm-row @if($type == 'cadangan_agihan' && $ddOpenPlan == $plan->id) is-current @endif" @if($type == 'cadangan_agihan' && $ddOpenPlan == $plan->id) aria-current="page" @endif>
        <div class="dd-pm-main">
            <div class="dd-pm-top">
                <span class="dd-pm-label">Agihan [ {{ $plan->created_at }} ]</span>
                @if($plan->type == 1)<span class="dd-pm-tag dd-pm-tag--asal">Asal</span>
                @else <span class="dd-pm-tag dd-pm-tag--tambahan">Tambahan</span>
                @endif
            </div>
            <div class="dd-pm-amount">RM {{ number_format($plan->amount, 2, '.', ',') }}</div>
            @if($ddStatus($plan))<span class="dd-status dd-status--{{ $ddStatusTone($plan) }}">{{ $ddStatus($plan) }}</span>@endif
        </div>
        <i data-feather="chevron-right" class="dd-pm-chevron w-5 h-5"></i>
    </a>
    @endforeach
    @if($plans->whereIn('type', [1,2])->isEmpty())
    <div class="dd-pm-empty"><i data-feather="inbox" class="w-6 h-6"></i><span>Tiada Agihan</span></div>
    @endif
    </div>
    @if($plans->where('status', '!=', 6)->count() == 0)
    <div class="dd-pm-create">
        <form id="agihanTambahanForm" action="{{ route('dana-ru.cadangan-agihan.store-additional-plan') }}" method="post">
            @csrf
            <input type="hidden" name="type" value="store">
            <input type="hidden" name="year" value="{{ $year }}">
        </form>
        <button type="submit" form="agihanTambahanForm" class="btn btn-primary dd-pm-add"><i data-feather="plus" class="w-4 h-4 me-2"></i>Tambah Cadangan Agihan</button>
    </div>
    @endif
    </div>
</x-modal>

<x-modal modal-id="agihanSemula" title="Cadangan Agihan Semula" :footerFlag="false">
    <div class="dru-dash dd-plan-modal">
    <p class="dd-pm-intro">Pilih agihan semula untuk dilihat.</p>
    <div class="dd-pm-list">
    @forelse ($plans->whereIn('type', [3]) as $plan)
    <a href="{{ route('dana-ru.cadangan-agihan.index', ['year'=> $year, 'type' => 'agihan_semula', 'plan_id' => $plan->id]) }}" class="dd-pm-row @if($type == 'agihan_semula' && $ddOpenPlan == $plan->id) is-current @endif" @if($type == 'agihan_semula' && $ddOpenPlan == $plan->id) aria-current="page" @endif>
        <div class="dd-pm-main">
            <div class="dd-pm-top">
                <span class="dd-pm-label">Agihan Semula [ {{ $plan->created_at }} ]</span>
            </div>
            <div class="dd-pm-amount">RM {{ number_format($plan->amount, 2, '.', ',') }}</div>
            @if($ddStatus($plan))<span class="dd-status dd-status--{{ $ddStatusTone($plan) }}">{{ $ddStatus($plan) }}</span>@endif
        </div>
        <i data-feather="chevron-right" class="dd-pm-chevron w-5 h-5"></i>
    </a>
    @empty
    <div class="dd-pm-empty"><i data-feather="inbox" class="w-6 h-6"></i><span>Tiada Agihan</span></div>
    @endforelse
    </div>
    @if($plans->where('type', 3)->where('status', '!=', 6)->count() == 0)
    <div class="dd-pm-create">
        <form id="agihanSemulaForm" action="{{ route('dana-ru.cadangan-agihan.store-redist-plan') }}" method="post">
            @csrf
            <input type="hidden" name="type" value="store">
            <input type="hidden" name="year" value="{{ $year }}">
        </form>
        <button type="submit" form="agihanSemulaForm" class="btn btn-primary dd-pm-add"><i data-feather="plus" class="w-4 h-4 me-2"></i>Tambah Agihan Semula</button>
    </div>
    @endif
    </div>
</x-modal>

<x-modal modal-id="pindahan" title="Pindahan" :footerFlag="false">
    <div class="dru-dash dd-plan-modal">
    <p class="dd-pm-intro">Pilih pindahan untuk dilihat.</p>
    <div class="dd-pm-list">
    @forelse ($plans->whereIn('type', [4]) as $plan)
    <a href="{{ route('dana-ru.cadangan-agihan.index', ['year'=> $year, 'type' => 'pindahan', 'plan_id' => $plan->id]) }}" class="dd-pm-row @if($type == 'pindahan' && $ddOpenPlan == $plan->id) is-current @endif" @if($type == 'pindahan' && $ddOpenPlan == $plan->id) aria-current="page" @endif>
        <div class="dd-pm-main">
            <div class="dd-pm-top">
                <span class="dd-pm-label">Pindahan [ {{ $plan->created_at }} ]</span>
            </div>
            <div class="dd-pm-amount">RM {{ number_format($plan->amount, 2, '.', ',') }}</div>
            @if($ddStatus($plan))<span class="dd-status dd-status--{{ $ddStatusTone($plan) }}">{{ $ddStatus($plan) }}</span>@endif
        </div>
        <i data-feather="chevron-right" class="dd-pm-chevron w-5 h-5"></i>
    </a>
    @empty
    <div class="dd-pm-empty"><i data-feather="inbox" class="w-6 h-6"></i><span>Tiada Pindahan</span></div>
    @endforelse
    </div>
    @if($plans->where('status', '!=', 6)->count() == 0)
    <div class="dd-pm-create">
        <form id="pindahanForm" action="{{ route('dana-ru.cadangan-agihan.store-transfer') }}" method="post">
            @csrf
            <input type="hidden" name="type" value="store">
            <input type="hidden" name="year" value="{{ $year }}">
        </form>
        <button type="submit" form="pindahanForm" class="btn btn-primary dd-pm-add"><i data-feather="plus" class="w-4 h-4 me-2"></i>Tambah Pindahan</button>
    </div>
    @endif
    </div>
</x-modal>
