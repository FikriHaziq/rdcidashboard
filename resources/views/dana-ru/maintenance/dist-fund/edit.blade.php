@component("layouts.app")
@slot("module") Maintenance @endslot
@slot("submodule") Tabung Agihan @endslot
@push('custom-css')
<link href="{{ asset('theme/css/dru-dashboard.css') }}?v=35" rel="stylesheet" />
@endpush
@slot('content')
{{-- Maintenance · Kemas Kini Tabung Agihan. Styled from dru-dashboard.css (.dd-ta-form + the .dd-borang card/action bar and the shared fillable field styles; every field is fillable).
     #form_1 (action, method, @csrf), field ids/names, option values, @error blocks, the Cancel link and both submit buttons (submit_btn 1 = draft, 0 = save) are unchanged.
     Edit uses old() on every field and has no stray Active pre-select. --}}
<div class="dru-dash dd-borang dd-ti dd-ti-form dd-ta dd-ta-form">
@include('dana-ru.dashboard.partials.header', [
    'eyebrow' => '← Dana RU · Maintenance · Tabung Agihan',
    'eyebrowHref' => route('dana-ru.maintenance.tabung-agihan'),
    'title' => 'Kemas Kini Tabung Agihan',
    'subtitle' => trim(($dist_fund->code ?? '') . ' ' . ($dist_fund->code_2 ?? '') . ' · ' . ($dist_fund->title ?? ''), ' ·') ?: 'Kemas kini maklumat tabung agihan.',
    'filter' => false,
])
<form id="form_1" action="{{ route('dana-ru.maintenance.tabung-agihan.update', $dist_fund->id) }}" method="post">
@csrf
    <section class="dd-fcard intro-y">
        <header class="dd-fcard-head">
            <span class="dd-fcard-num"><i data-feather="share-2" class="w-4 h-4"></i></span>
            <div>
                <h3 class="dd-fcard-title">Maklumat Tabung Agihan</h3>
                <p class="dd-fcard-sub">Fakulti, kod projek, kod subprojek, nama projek dan status. Medan bertanda * wajib diisi.</p>
            </div>
        </header>
        <div class="dd-fcard-body dd-fgrid">
        <div class="dd-fld">
            <label for="faculty_code" class="dd-label">FAKULTI <span class="dd-req" aria-hidden="true">*</span></label>
            <select id="faculty_code" name="faculty_code" class="form-select @error('faculty_code') border-theme-6 @enderror">
                <option value="">--Sila pilih--</option>
                @foreach (getFaculty2(true, true) as $faculty)
                    <option value="{{ $faculty->original_code }}" @if(old('faculty_code', $dist_fund->faculty_code) == $faculty->original_code) selected @endif>[{{ $faculty->code }}] {{ $faculty->description_1 }}</option>
                @endforeach
            </select>
            @error('faculty_code')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
        </div>
        <div class="dd-fld">
            <label for="code" class="dd-label">KOD PROJEK <span class="dd-req" aria-hidden="true">*</span></label>
            <input id="code" name="code" type="text" value="{{ old('code', $dist_fund->code) }}" class="form-control @error('code') border-theme-6 @enderror" placeholder="Kod" aria-describedby="code">
            @error('code')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
        </div>
        <div class="dd-fld">
            <label for="code_2" class="dd-label">KOD SUBPROJEK <span class="dd-req" aria-hidden="true">*</span></label>
            <input id="code_2" name="code_2" type="text" value="{{ old('code_2', $dist_fund->code_2) }}" class="form-control @error('code_2') border-theme-6 @enderror" placeholder="Kod" aria-describedby="code_2">
            @error('code_2')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
        </div>
        <div class="dd-fld">
            <label for="title" class="dd-label">NAMA PROJEK <span class="dd-req" aria-hidden="true">*</span></label>
            <input id="title" name="title" type="text" value="{{ old('title', $dist_fund->title) }}" class="form-control @error('title') border-theme-6 @enderror" placeholder="Nama Projek" aria-describedby="title">
            @error('title')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
        </div>
        <div class="dd-fld">
            <label for="status" class="dd-label">STATUS <span class="dd-req" aria-hidden="true">*</span></label>
            <select id="status" name="status" class="form-select @error('status') border-theme-6 @enderror">
                <option value="">--Sila pilih--</option>
                <option value="active" @if(old('status', $dist_fund->status) == "active") selected @endif>Active</option>
                <option value="not-active" @if(old('status', $dist_fund->status) == "not-active") selected @endif>Not Active</option>
                <option value="temp" @if(old('status', $dist_fund->status) == "temp") selected @endif>Temporary</option>
            </select>
            @error('status')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
        </div>
        </div>
    </section>
    <div class="dd-actionbar">
        <span class="dd-actionbar-hint">Simpan Draf untuk sambung kemudian; Simpan untuk selesai.</span>
        <div class="dd-actionbar-btns">
            <a href="{{ route('dana-ru.maintenance.tabung-agihan') }}" class="btn btn-light dd-sa-back">Batal</a>
            <button type="submit" form="form_1" class="btn btn-primary-soft dd-ti-draft" name="submit_btn" value="1">Simpan Draf</button>
            <button type="submit" form="form_1" class="btn btn-primary" name="submit_btn" value="0">Simpan</button>
        </div>
    </div>
</form>
</div>
@endslot
@push('custom-js')
@endpush
@endcomponent