@component("layouts.app")
@slot("module") Maintenance @endslot
@slot("submodule") Asas Agihan @endslot
@push('custom-css')
<link href="{{ asset('theme/css/dru-dashboard.css') }}?v=37" rel="stylesheet" />
@endpush
@slot('content')
{{-- Maintenance · Kemas Kini Asas Agihan. Styled from dru-dashboard.css (.dd-kp-form + the .dd-borang card/action bar and the shared fillable field styles; every field is fillable).
     #form_1 (action, method, @csrf), field ids/names, option values (incl. "--Sila pilih--"), @error blocks, the Cancel link and the submit button (submit_btn = 0) are unchanged.
     Edit uses old() on both fields and has no stray Active pre-select. --}}
<div class="dru-dash dd-borang dd-kp dd-kp-form">
@include('dana-ru.dashboard.partials.header', [
    'eyebrow' => '← Dana RU · Maintenance · Asas Agihan',
    'eyebrowHref' => route('dana-ru.maintenance.asas-agihan'),
    'title' => 'Kemas Kini Asas Agihan',
    'subtitle' => $main_kpi->title ?: 'Kemas kini maklumat asas agihan.',
    'filter' => false,
])
<form id="form_1" action="{{ route('dana-ru.maintenance.asas-agihan.update', $main_kpi->id) }}" method="post">
@csrf
    <section class="dd-fcard intro-y">
        <header class="dd-fcard-head">
            <span class="dd-fcard-num"><i data-feather="percent" class="w-4 h-4"></i></span>
            <div>
                <h3 class="dd-fcard-title">Maklumat Asas Agihan</h3>
                <p class="dd-fcard-sub">Tajuk dan status. Medan bertanda * wajib diisi.</p>
            </div>
        </header>
        <div class="dd-fcard-body dd-fgrid">
            <div class="dd-fld">
                <label for="title" class="dd-label">TAJUK <span class="dd-req" aria-hidden="true">*</span></label>
                <input id="title" name="title" type="text" value="{{ old('title', $main_kpi->title) }}" class="form-control @error('title') border-theme-6 @enderror" placeholder="TITLE" aria-describedby="title">
                @error('title')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
            </div>
            <div class="dd-fld">
                <label for="active" class="dd-label">STATUS <span class="dd-req" aria-hidden="true">*</span></label>
                <select id="active" name="active" class="form-select @error('active') border-theme-6 @enderror">
                    <option value="">--Sila pilih--</option>
                    <option value="Y" @if(old('active', $main_kpi->active) == "Y") selected @endif>Active</option>
                    <option value="N" @if(old('active', $main_kpi->active) == "N") selected @endif>Not Active</option>
                </select>
                @error('active')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
            </div>
        </div>
    </section>
    <div class="dd-actionbar">
        <span class="dd-actionbar-hint">Semak tajuk dan status sebelum simpan.</span>
        <div class="dd-actionbar-btns">
            <a href="{{ route('dana-ru.maintenance.asas-agihan') }}" class="btn btn-light dd-sa-back">Batal</a>
            <button type="submit" form="form_1" class="btn btn-primary" name="submit_btn" value="0">Simpan</button>
        </div>
    </div>
</form>
</div>
@endslot
@push('custom-js')
@endpush
@endcomponent