@component("layouts.app")
@slot("module") Dana RU @endslot
@slot("submodule") Label Pengesahan @endslot
@push('custom-css')
<link href="{{ asset('theme/css/dru-dashboard.css') }}?v=37" rel="stylesheet" />
@endpush
@slot('content')
{{-- Maintenance · Label Pengesahan: the verification step labels shown in the Cadangan Agihan (Level 1 → Level 2) and Laporan Perbelanjaan (Level 1) workflows.
     Styled from dru-dashboard.css (.dd-ls + .dd-fcard cards; every field is fillable). form_1 / form_2 (action, method, @csrf, hidden type), field names and the
     named error bags are unchanged. Both forms share the field names, so old() is only used by the form whose type was submitted. <x-dru.set-kpi /> removed:
     nothing on this page opens #kpiModal. --}}
@php
    $oldCa = old('type') === 'cadangan_agihan';
    $oldLp = old('type') === 'laporan_perbelanjaan';
@endphp
<div class="dru-dash dd-ls dd-ls-form">
@include('dana-ru.dashboard.partials.header', [
    'eyebrow' => 'Dana RU · Maintenance',
    'title' => 'Label Pengesahan',
    'subtitle' => 'Tetapkan label bagi setiap peringkat pengesahan yang dipaparkan dalam aliran kerja Cadangan Agihan dan Laporan Perbelanjaan.',
    'filter' => false,
])
    <section class="dd-fcard dd-ls-card intro-y" aria-labelledby="form_1_title">
        <header class="dd-fcard-head">
            <span class="dd-fcard-num">1</span>
            <div>
                <h3 class="dd-fcard-title" id="form_1_title">Borang Cadangan Agihan</h3>
                <p class="dd-fcard-sub">Label peringkat pengesahan Level 1 dan Level 2 bagi borang cadangan agihan.</p>
            </div>
        </header>
        <form id="form_1" action="{{ route('dana-ru.maintenance.verification-label.update') }}" method="post">
        @csrf
            <input type="hidden" name="type" value="cadangan_agihan">
            <div class="dd-fcard-body">
                <div class="dd-ls-flow">
                    <div class="dd-ls-level">
                        <label for="cadangan_agihan_level1" class="dd-ls-levelname"><span class="dd-ls-step">1</span>Level 1</label>
                        <input type="text" id="cadangan_agihan_level1" name="level1" class="form-control @error('level1', 'cadangan_agihan') border-theme-6 @enderror" placeholder="Masukkan label level 1" value="{{ $oldCa ? old('level1', $cadangan_agihan->level1) : $cadangan_agihan->level1 }}">
                        @error('level1', 'cadangan_agihan')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
                    </div>
                    <div class="dd-ls-arrow" aria-hidden="true"><i data-feather="arrow-right" class="w-6 h-6"></i></div>
                    <div class="dd-ls-level">
                        <label for="cadangan_agihan_level2" class="dd-ls-levelname"><span class="dd-ls-step">2</span>Level 2</label>
                        <input type="text" id="cadangan_agihan_level2" name="level2" class="form-control @error('level2', 'cadangan_agihan') border-theme-6 @enderror" placeholder="Masukkan label level 2" value="{{ $oldCa ? old('level2', $cadangan_agihan->level2) : $cadangan_agihan->level2 }}">
                        @error('level2', 'cadangan_agihan')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
            <div class="dd-ls-foot">
                <button type="submit" form="form_1" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </section>
    <section class="dd-fcard dd-ls-card intro-y" aria-labelledby="form_2_title">
        <header class="dd-fcard-head">
            <span class="dd-fcard-num">2</span>
            <div>
                <h3 class="dd-fcard-title" id="form_2_title">Laporan Perbelanjaan</h3>
                <p class="dd-fcard-sub">Label peringkat pengesahan Level 1 bagi laporan perbelanjaan.</p>
            </div>
        </header>
        <form id="form_2" action="{{ route('dana-ru.maintenance.verification-label.update') }}" method="post">
        @csrf
            <input type="hidden" name="type" value="laporan_perbelanjaan">
            <div class="dd-fcard-body">
                <div class="dd-ls-flow dd-ls-flow--single">
                    <div class="dd-ls-level">
                        <label for="laporan_perbelanjaan_level1" class="dd-ls-levelname"><span class="dd-ls-step">1</span>Level 1</label>
                        <input type="text" id="laporan_perbelanjaan_level1" name="level1" class="form-control @error('level1', 'laporan_perbelanjaan') border-theme-6 @enderror" placeholder="Masukkan label level 1" value="{{ $oldLp ? old('level1', $laporan_perbelanjaan->level1) : $laporan_perbelanjaan->level1 }}">
                        @error('level1', 'laporan_perbelanjaan')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
            <div class="dd-ls-foot">
                <button type="submit" form="form_2" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </section>
</div>
@endslot
@push('custom-js')
<script src="https://code.jquery.com/jquery-3.6.0.js" integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk=" crossorigin="anonymous"></script>
<script>

</script>
@endpush
@endcomponent