@component("layouts.app")
@slot("module") Maintenance @endslot
@slot("submodule") Faculty @endslot
@push('custom-css')
<link href="{{ asset('theme/css/dru-dashboard.css') }}?v=33" rel="stylesheet" />
@endpush
@slot('content')
{{-- Maintenance · Tambah Fakulti. Styled from dru-dashboard.css (.dd-fa-form + the .dd-borang card/action bar and the shared fillable field styles; every field here is fillable).
     #form_1 (action, method, @csrf), field ids/names, option values, @error blocks, the Cancel link and the Save button (name/value) are unchanged.
     The original_code/short prefill (route params from the Masterlist pages) is kept; Active is the default only when there is no old input (stray pre-select removed). --}}
<div class="dru-dash dd-borang dd-fa dd-fa-form">
@include('dana-ru.dashboard.partials.header', [
    'eyebrow' => '← Dana RU · Maintenance · Fakulti',
    'eyebrowHref' => route('dana-ru.maintenance.faculty'),
    'title' => 'Tambah Fakulti',
    'subtitle' => 'Tambah fakulti / PTJ baharu untuk digunakan dalam Dana RU.',
    'filter' => false,
])
<form id="form_1" action="{{ route('dana-ru.maintenance.faculty.store') }}" method="post">
@csrf
    <section class="dd-fcard intro-y">
        <header class="dd-fcard-head">
            <span class="dd-fcard-num"><i data-feather="home" class="w-4 h-4"></i></span>
            <div>
                <h3 class="dd-fcard-title">Maklumat Fakulti</h3>
                <p class="dd-fcard-sub">Kod, nama dan status fakulti. Medan bertanda * wajib diisi.</p>
            </div>
        </header>
        <div class="dd-fcard-body">
        @if($original_code || $short)
        <p class="dd-fa-prefill" role="note"><i data-feather="info" class="w-4 h-4" aria-hidden="true"></i> Kod asal dan nama ringkas telah diisi daripada Masterlist. Semak sebelum simpan.</p>
        @endif
            <div class="dd-fgrid">
                <div class="dd-fld">
                    <label for="code" class="dd-label">KOD FAKULTI <span class="dd-req" aria-hidden="true">*</span></label>
                    <input id="code" name="code" type="text" value="{{ old('code') }}" class="form-control @error('code') border-theme-6 @enderror" placeholder="Code" aria-describedby="code">
                    @error('code')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
                </div>
                <div class="dd-fld">
                    <label for="original_code" class="dd-label">KOD ASAL <span class="dd-req" aria-hidden="true">*</span></label>
                    <input id="original_code" name="original_code" type="text" value="{{ old('original_code') ?? $original_code }}" class="form-control @error('original_code') border-theme-6 @enderror" placeholder="Original Code" aria-describedby="original_code">
                    @error('original_code')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
                </div>
                <div class="dd-fld">
                    <label for="parameter_name" class="dd-label">NAMA (RINGKAS) <span class="dd-req" aria-hidden="true">*</span></label>
                    <input id="parameter_name" name="parameter_name" type="text" value="{{ old('parameter_name') ?? $short }}" class="form-control @error('parameter_name') border-theme-6 @enderror" placeholder="Name (short)" aria-describedby="parameter_name">
                    @error('parameter_name')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
                </div>
                <div class="dd-fld">
                    <label for="description_1" class="dd-label">NAMA (PENUH) <span class="dd-req" aria-hidden="true">*</span></label>
                    <input id="description_1" name="description_1" type="text" value="{{ old('description_1') }}" class="form-control @error('description_1') border-theme-6 @enderror" placeholder="Name (long)" aria-describedby="description_1">
                    @error('description_1')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
                </div>
                <div class="dd-fld">
                    <label for="parent_id" class="dd-label">FAKULTI INDUK <span class="dd-fa-opt">(jika perlu)</span></label>
                    <select id="parent_id" name="parent_id" class="form-select @error('parent_id') border-theme-6 @enderror">
                        <option value="">--Sila pilih--</option>
                        @foreach (getFaculty2() as $faculty)
                            <option value="{{ $faculty->id }}" @if(old('parent_id') == $faculty->id) selected @endif>[{{ $faculty->code }}] {{ $faculty->description_1 }}</option>
                        @endforeach
                    </select>
                    @error('parent_id')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
                </div>
                <div class="dd-fld">
                    <label for="active" class="dd-label">STATUS <span class="dd-req" aria-hidden="true">*</span></label>
                    <select id="active" name="active" class="form-select @error('active') border-theme-6 @enderror">
                        <option value="Y" @if(old('active', 'Y') == "Y") selected @endif>Active</option>
                        <option value="N" @if(old('active', 'Y') == "N") selected @endif>Not Active</option>
                    </select>
                    @error('active')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
    </section>
    <div class="dd-actionbar">
        <span class="dd-actionbar-hint">Perubahan hanya disimpan selepas klik Simpan.</span>
        <div class="dd-actionbar-btns">
            <a href="{{ route('dana-ru.maintenance.faculty') }}" class="btn btn-light dd-sa-back">Batal</a>
            <button type="submit" form="form_1" class="btn btn-primary" name="submit_btn" value="0">Simpan</button>
        </div>
    </div>
</form>
</div>
@endslot
@push('custom-js')
@endpush
@endcomponent