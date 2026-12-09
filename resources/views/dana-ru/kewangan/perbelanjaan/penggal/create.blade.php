@component("layouts.app")
@slot("module") Dana RU @endslot
@slot("submodule") Perincian Perbelanjaan @endslot
@push('custom-css')
<link href="{{ asset('theme/css/dru-dashboard.css') }}?v=29" rel="stylesheet" />
@endpush
@slot('content')
{{-- Tambah Penggal (Perincian Perbelanjaan). Styled from dru-dashboard.css (.dd-pp-termform + the .dd-borang inputs and action bar). Layout, classes and labels only:
     #form_1 (action, method, @csrf, hidden inputs), the label/term/active fields, their options and @if/@selected logic, the Cancel link and the Save button are unchanged. --}}
<div class="dru-dash dd-borang dd-pp dd-pp-termform">
@include('dana-ru.dashboard.partials.header', [
    'eyebrow' => 'Dana RU · Perincian Perbelanjaan',
    'title' => 'Tambah Penggal',
    'subtitle' => 'Penggal baharu untuk laporan perbelanjaan agihan tahun ' . $plan->year . ' [' . $plan->created_at . '].',
    'filter' => false,
])
<form id="form_1" action="{{ route('dana-ru.kewangan.perbelanjaan.program.term.store') }}" method="post">
    @csrf
        <input type="hidden" name="plan_id" value="{{ $plan->id }}">
        <section class="dd-fcard intro-y">
            <header class="dd-fcard-head">
                <span class="dd-fcard-num"><i data-feather="calendar" class="w-4 h-4"></i></span>
                <div>
                    <h3 class="dd-fcard-title">Maklumat Penggal</h3>
                    <p class="dd-fcard-sub">Nama penggal, nombor penggal dan status.</p>
                </div>
            </header>
            <div class="dd-fcard-body dd-fgrid">
                <div class="dd-fld dd-fld--full">
                    <label for="code" class="dd-label">LABEL</label>
                    <input id="label" name="label" type="text" value="{{ old('label') }}" class="form-control @error('label') border-theme-6 @enderror" placeholder="Cth: Jan {{ $plan->year }} - Jun {{ $plan->year }}" aria-describedby="label">
                    @error('label')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
                </div>
                <div class="dd-fld">
                    <label for="term" class="dd-label">PENGGAL</label>
                    <select id="term" name="term" class="form-select @error('term') border-theme-6 @enderror">
                        <option value="">-- Pilih Penggal --</option>
                        @for($i = 1; $i <= 4; $i++)
                            @if (!in_array($i, $usedTerms))
                                <option value="{{ $i }}" @selected(old('term') == $i)>
                                    {{ $i }}
                                </option>
                            @endif
                        @endfor
                    </select>
                    @error('term')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
                </div>
                <div class="dd-fld">
                    <label for="active" class="dd-label">STATUS</label>
                    <select id="active" name="active" class="form-select @error('active') border-theme-6 @enderror">
                        <option value="Y" @if(old('active') == "Y") selected @endif selected>Active</option>
                        <option value="N" @if(old('active') == "N") selected @endif>Not active</option>
                    </select>
                    @error('active')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
                </div>
            </div>
        </section>
        <div class="dd-actionbar">
            <span class="dd-actionbar-hint">Perubahan hanya disimpan selepas klik Simpan.</span>
            <div class="dd-actionbar-btns">
                <a href="{{ route('dana-ru.kewangan.perbelanjaan.program.term.index', $plan->id) }}" class="btn btn-light dd-sa-back"><i data-feather="arrow-left" class="w-4 h-4 me-1"></i> Kembali</a>
                <button type="submit" form="form_1" class="btn btn-primary">Simpan</button>
            </div>
        </div>
</form>
</div>
@endslot
@push('custom-js')
@endpush
@endcomponent