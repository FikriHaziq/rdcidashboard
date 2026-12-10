@component("layouts.app")
@slot("module") Maintenance @endslot
@slot("submodule") Tabung Induk @endslot
@push('custom-css')
<link href="{{ asset('theme/css/dru-dashboard.css') }}?v=37" rel="stylesheet" />
@endpush
@slot('content')
{{-- Maintenance · Kemas Kini Tabung Induk. Styled from dru-dashboard.css (.dd-ti-form + the .dd-borang card/action bar and the shared fillable field styles; every field is fillable).
     #form_1 (action, method, @csrf), field ids/names, option values, @error blocks, the Cancel link and both submit buttons (submit_btn 1 = draft, 0 = save) are unchanged.
     Edit uses old() on every field and has no stray Active pre-select. --}}
<div class="dru-dash dd-borang dd-ti dd-ti-form">
@include('dana-ru.dashboard.partials.header', [
    'eyebrow' => '← Dana RU · Maintenance · Tabung Induk',
    'eyebrowHref' => route('dana-ru.maintenance.tabung-induk'),
    'title' => 'Kemas Kini Tabung Induk',
    'subtitle' => trim(($main_fund->code ?? '') . ' · ' . ($main_fund->name ?? ''), ' ·') ?: 'Kemas kini maklumat tabung induk.',
    'filter' => false,
])
<form id="form_1" action="{{ route('dana-ru.maintenance.tabung-induk.update', $main_fund->id) }}" method="post">
@csrf
    <section class="dd-fcard intro-y">
        <header class="dd-fcard-head">
            <span class="dd-fcard-num"><i data-feather="archive" class="w-4 h-4"></i></span>
            <div>
                <h3 class="dd-fcard-title">Maklumat Tabung Induk</h3>
                <p class="dd-fcard-sub">Program, jenis perbelanjaan, kod, deskripsi dan status. Medan bertanda * wajib diisi.</p>
            </div>
        </header>
        <div class="dd-fcard-body dd-fgrid">
            <div class="dd-fld">
                <label for="program_id" class="dd-label">PROGRAM UTAMA <span class="dd-req" aria-hidden="true">*</span></label>
                <select id="program_id" name="program_id" class="form-select @error('program_id') border-theme-6 @enderror">
                    <option value="">--Sila pilih--</option>
                    @foreach (getMrunList() as $program)
                        <option value="{{ $program->id }}" @if(old('program_id', $main_fund->program_id) == $program->id) selected @endif>{{ $program->code }} - {{ $program->description_1 }}</option>
                    @endforeach
                </select>
                @error('program_id')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
            </div>
            <div class="dd-fld">
                <label for="bpki_id" class="dd-label">JENIS PERBELANJAAN <span class="dd-req" aria-hidden="true">*</span></label>
                <select id="bpki_id" name="bpki_id" class="form-select @error('bpki_id') border-theme-6 @enderror">
                    <option value="">--Sila pilih--</option>
                    @foreach (getBpkiList() as $bpki)
                        <option value="{{ $bpki->id }}" @if(old('bpki_id', $main_fund->bpki_id) == $bpki->id) selected @endif>{{ $bpki->code }} - {{ $bpki->description_1 }}</option>
                    @endforeach
                </select>
                @error('bpki_id')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
            </div>
            <div class="dd-fld">
                <label for="code" class="dd-label">KOD <span class="dd-req" aria-hidden="true">*</span></label>
                <input id="code" name="code" type="text" value="{{ old('code', $main_fund->code) }}" class="form-control @error('code') border-theme-6 @enderror" placeholder="Kod" aria-describedby="code">
                @error('code')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
            </div>
            <div class="dd-fld">
                <label for="name" class="dd-label">DESKRIPSI <span class="dd-req" aria-hidden="true">*</span></label>
                <input id="name" name="name" type="text" value="{{ old('name', $main_fund->name) }}" class="form-control @error('name') border-theme-6 @enderror" placeholder="Deskripsi" aria-describedby="name">
                @error('name')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
            </div>
            <div class="dd-fld">
                <label for="status" class="dd-label">STATUS <span class="dd-req" aria-hidden="true">*</span></label>
                <select id="status" name="status" class="form-select @error('status') border-theme-6 @enderror">
                    <option value="">--Sila pilih--</option>
                    <option value="active" @if(old('status', $main_fund->status) == "active") selected @endif>Active</option>
                    <option value="not-active" @if(old('status', $main_fund->status) == "not-active") selected @endif>Not Active</option>
                </select>
                @error('status')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
            </div>
        </div>
    </section>
    <div class="dd-actionbar">
        <span class="dd-actionbar-hint">Simpan Draf untuk sambung kemudian; Simpan untuk selesai.</span>
        <div class="dd-actionbar-btns">
            <a href="{{ route('dana-ru.maintenance.tabung-induk') }}" class="btn btn-light dd-sa-back">Batal</a>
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