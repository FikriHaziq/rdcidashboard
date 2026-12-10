@component("layouts.app")
@slot("module") Dana RU @endslot
@slot("submodule") Status @endslot
@push('custom-css')
<link href="{{ asset('theme/css/dru-dashboard.css') }}?v=37" rel="stylesheet" />
@endpush
@slot('content')
{{-- Maintenance · Status: the name and label of each workflow status (after Draft) for Cadangan Agihan and Laporan Perbelanjaan.
     Styled from dru-dashboard.css (.dd-ls + .dd-fcard cards, responsive status grid; every field is fillable). form_1 / form_2 (action, method, @csrf, hidden type,
     sort[]), field names (name[], label[]) and the named error bags/keys are unchanged. Both forms share the field names, so old() is only used by the form whose
     type was submitted. <x-dru.set-kpi /> removed: nothing on this page opens #kpiModal. --}}
@php
    $oldCa = old('type') === 'cadangan_agihan';
    $oldLp = old('type') === 'laporan_perbelanjaan';
@endphp
<div class="dru-dash dd-ls dd-ls-form">
@include('dana-ru.dashboard.partials.header', [
    'eyebrow' => 'Dana RU · Maintenance',
    'title' => 'Status',
    'subtitle' => 'Tetapkan nama dan label bagi setiap status aliran kerja Cadangan Agihan dan Laporan Perbelanjaan.',
    'filter' => false,
])
    <section class="dd-fcard dd-ls-card intro-y" aria-labelledby="form_1_title">
        <header class="dd-fcard-head">
            <span class="dd-fcard-num">1</span>
            <div>
                <h3 class="dd-fcard-title" id="form_1_title">Borang Cadangan Agihan</h3>
                <p class="dd-fcard-sub">Nama dan label setiap status bagi borang cadangan agihan.</p>
            </div>
        </header>
        <form id="form_1" action="{{ route('dana-ru.maintenance.status.update') }}" method="post">
        @csrf
            <input type="hidden" name="type" value="cadangan_agihan">
            <div class="dd-fcard-body">
                <div class="dd-ls-grid">
                    @foreach ($cadangan_agihan as $key => $status)
                    <input type="hidden" name="sort[]" value="{{ $status->sort }}">
                    <div class="dd-ls-status">
                        <div class="dd-ls-statusname">{{ getStatusBySort('cadangan_agihan', $status->sort) }}</div>
                        <label for="cadangan_agihan_name_{{ $key }}" class="dd-label">NAMA</label>
                        <input type="text" id="cadangan_agihan_name_{{ $key }}" name="name[]" class="form-control @error('name.' . $key, 'cadangan_agihan') border-theme-6 @enderror" placeholder="Masukkan nama status" value="{{ $oldCa ? old('name.' . $key, $status->name) : $status->name }}">
                        @error('name.' . $key, 'cadangan_agihan')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
                        <label for="cadangan_agihan_label_{{ $key }}" class="dd-label mt-3">LABEL</label>
                        <input type="text" id="cadangan_agihan_label_{{ $key }}" name="label[]" class="form-control @error('label.' . $key, 'cadangan_agihan') border-theme-6 @enderror" placeholder="Masukkan label status" value="{{ $oldCa ? old('label.' . $key, $status->description) : $status->description }}">
                        @error('label.' . $key, 'cadangan_agihan')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
                    </div>
                    @endforeach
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
                <p class="dd-fcard-sub">Nama dan label setiap status bagi laporan perbelanjaan.</p>
            </div>
        </header>
        <form id="form_2" action="{{ route('dana-ru.maintenance.status.update') }}" method="post">
        @csrf
            <input type="hidden" name="type" value="laporan_perbelanjaan">
            <div class="dd-fcard-body">
                <div class="dd-ls-grid">
                    @foreach ($laporan_perbelanjaan as $key => $status)
                    <input type="hidden" name="sort[]" value="{{ $status->sort }}">
                    <div class="dd-ls-status">
                        <div class="dd-ls-statusname">{{ getStatusBySort('laporan_perbelanjaan', $status->sort) }}</div>
                        <label for="laporan_perbelanjaan_name_{{ $key }}" class="dd-label">NAMA</label>
                        <input type="text" id="laporan_perbelanjaan_name_{{ $key }}" name="name[]" class="form-control @error('name.' . $key, 'laporan_perbelanjaan') border-theme-6 @enderror" placeholder="Masukkan nama status" value="{{ $oldLp ? old('name.' . $key, $status->name) : $status->name }}">
                        @error('name.' . $key, 'laporan_perbelanjaan')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
                        <label for="laporan_perbelanjaan_label_{{ $key }}" class="dd-label mt-3">LABEL</label>
                        <input type="text" id="laporan_perbelanjaan_label_{{ $key }}" name="label[]" class="form-control @error('label.' . $key, 'laporan_perbelanjaan') border-theme-6 @enderror" placeholder="Masukkan label status" value="{{ $oldLp ? old('label.' . $key, $status->description) : $status->description }}">
                        @error('label.' . $key, 'laporan_perbelanjaan')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
                    </div>
                    @endforeach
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