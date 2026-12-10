@component("layouts.app")
@slot("module") Maintenance @endslot
@slot("submodule") User @endslot
@push('custom-css')
<link href="{{ asset('theme/css/dru-dashboard.css') }}?v=37" rel="stylesheet" />
@endpush
@slot('content')
{{-- Maintenance · Kemas Kini Pengguna. Styled from dru-dashboard.css (.dd-us-form + the .dd-borang cards/action bar and the fillable vs read-only field styles).
     #form_1 (action, method, @csrf), the disabled name/email/role_radis/faculty_code inputs, the role/status selects and their values, @error blocks, the Cancel link
     and the Save button (name/value) are unchanged. Approved fix: the stray unconditional "selected" on Verified is removed and both selects use old(). --}}
<div class="dru-dash dd-borang dd-us dd-us-form">
@include('dana-ru.dashboard.partials.header', [
    'eyebrow' => '← Dana RU · Maintenance · Pengguna',
    'eyebrowHref' => route('dana-ru.maintenance.user'),
    'title' => 'Kemas Kini Pengguna',
    'subtitle' => trim(($user->name ?? '') . ' · ' . ($user->email ?? ''), ' ·') ?: 'Tetapkan peranan sistem dan status pengguna.',
    'filter' => false,
])
<form id="form_1" action="{{ route('dana-ru.maintenance.user.update', $user->id) }}" method="post">
@csrf
    <div class="dd-us-cards">
        <section class="dd-fcard intro-y">
            <header class="dd-fcard-head">
                <span class="dd-fcard-num dd-us-num--ro"><i data-feather="lock" class="w-4 h-4"></i></span>
                <div>
                    <h3 class="dd-fcard-title">Maklumat Pengguna</h3>
                    <p class="dd-fcard-sub">Daripada RADIS. Baca sahaja, tidak boleh diubah di sini.</p>
                </div>
            </header>
            <div class="dd-fcard-body dd-fgrid">
                <div class="dd-fld">
                    <label for="name" class="dd-label">NAMA</label>
                    <input id="name" name="name" type="text" value="{{ $user->name }}" class="form-control @error('name') border-theme-6 @enderror" placeholder="Name" aria-describedby="name" disabled>
                    @error('name')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
                </div>
                <div class="dd-fld">
                    <label for="email" class="dd-label">EMEL</label>
                    <input id="email" name="email" type="text" value="{{ $user->email }}" class="form-control @error('email') border-theme-6 @enderror" placeholder="Email" aria-describedby="email" disabled>
                    @error('email')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
                </div>
                <div class="dd-fld">
                    <label for="role_radis" class="dd-label">PERANAN RADIS</label>
                    <input id="role_radis" name="role_radis" type="text" value="{{ $role_radis_label }}" class="form-control @error('role_radis') border-theme-6 @enderror" placeholder="Role Radis" aria-describedby="role_radis" disabled>
                    @error('role_radis')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
                </div>
                <div class="dd-fld">
                    <label for="faculty_code" class="dd-label">FAKULTI</label>
                    <input id="faculty_code" name="faculty_code" type="text" value="{{ $user->faculty_code }}" class="form-control @error('faculty_code') border-theme-6 @enderror" placeholder="Faculty" aria-describedby="faculty_code" disabled>
                    @error('faculty_code')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
                </div>
            </div>
        </section>
        <section class="dd-fcard dd-us-access intro-y">
            <header class="dd-fcard-head">
                <span class="dd-fcard-num"><i data-feather="shield" class="w-4 h-4"></i></span>
                <div>
                    <h3 class="dd-fcard-title">Akses Sistem</h3>
                    <p class="dd-fcard-sub">Pilih peranan sistem dan status pengguna, kemudian klik Simpan.</p>
                </div>
            </header>
            <div class="dd-fcard-body dd-fgrid">
                <div class="dd-fld">
                    <label for="role" class="dd-label">PERANAN SISTEM <span class="dd-req" aria-hidden="true">*</span></label>
                    <select id="role" name="role" class="form-select @error('role') border-theme-6 @enderror">
                        <option value="">--Sila pilih--</option>
                        <option value="super_admin" @if(old('role', $user->role) == "super_admin") selected @endif>Super Admin</option>
                        <option value="admin" @if(old('role', $user->role) == "admin") selected @endif>Admin</option>
                        <option value="faculty" @if(old('role', $user->role) == "faculty") selected @endif>Faculty</option>
                    </select>
                    @error('role')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
                </div>
                <div class="dd-fld">
                    <label for="status" class="dd-label">STATUS <span class="dd-req" aria-hidden="true">*</span></label>
                    <select id="status" name="status" class="form-select @error('status') border-theme-6 @enderror">
                        <option value="">--Sila pilih--</option>
                        <option value="verified" @if(old('status', $user->status) == "verified") selected @endif>Verified</option>
                        <option value="pending" @if(old('status', $user->status) == "pending") selected @endif>Pending</option>
                    </select>
                    @error('status')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
                </div>
            </div>
        </section>
    </div>
    <div class="dd-actionbar">
        <span class="dd-actionbar-hint">Perubahan hanya disimpan selepas klik Simpan.</span>
        <div class="dd-actionbar-btns">
            <a href="{{ route('dana-ru.maintenance.user') }}" class="btn btn-light dd-sa-back">Batal</a>
            <button type="submit" form="form_1" class="btn btn-primary" name="submit_btn" value="0">Simpan</button>
        </div>
    </div>
</form>
</div>
@endslot
@push('custom-js')
@endpush
@endcomponent