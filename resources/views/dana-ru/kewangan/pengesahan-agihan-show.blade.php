@component("layouts.app")
@slot("module") Dana RU @endslot
@slot("submodule") Pengesahan Agihan @endslot
@push('custom-css')
<link href="{{ asset('theme/css/dru-dashboard.css') }}?v=26" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
<style>
.ts-control {
    -moz-padding-start: calc(.75rem - 3px);
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    background-color: transparent;
    background-image: url(data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath fill='none' stroke='%232d3748' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3E%3C/svg%3E);
    background-position: right 0.75rem center;
    background-repeat: no-repeat;
    background-size: 16px 12px;
    border: 1px solid #e2e8f0;
    border-radius: 0.375rem;
    color: #2d3748;
    display: block;
    font-size: .875rem;
    font-weight: 400;
    line-height: 1.429;
    padding: 0.5rem 2.25rem 0.5rem 0.75rem;
    transition: border-color .15s ease-in-out,box-shadow .15s ease-in-out;
    width: 100%;
}
.ts-control input::placeholder{font-size: .875rem; color: #A0AEC0;opacity: 1; /* Firefox */}
.ts-control input::-ms-input-placeholderr{font-size: .875rem; color: #A0AEC0;}
.ts-dropdown {z-index: 100;}
</style>

@endpush
@slot('content')
{{-- Pengesahan Agihan (show, Lampiran A). Styled from dru-dashboard.css ("Pengesahan Agihan", .dd-pa). Same data, conditions, links and #approve-form (moved into the header actions). --}}
@php
    $ddPaTitle = $plan_form->ddf_status == 'active'
        ? 'Q.' . getAppendedPtjCode($plan_form->ptj_code, 7) . '.' . $plan_form->ddf_code . '.' . getProjectSecondCode($plan_form->ddf_code_2) . ' - ' . strtoupper($plan_form->ddf_title)
        : strtoupper($plan_form->ddf_title);
@endphp
<div class="dru-dash dd-pa dd-pa-show">
@include('dana-ru.dashboard.partials.header', [
    'eyebrow' => 'Dana RU · Pengesahan Agihan · Lampiran A',
    'title' => $ddPaTitle,
    'subtitle' => 'Maklumat kewangan agihan Dana Universiti Penyelidikan bagi program ini.',
    'filter' => false,
    'below' => 'dana-ru.kewangan.partials.pengesahan-show-actions',
])
<section class="dd-fcard intro-y">
    <header class="dd-fcard-head">
        <span class="dd-fcard-num"><i data-feather="file-text" class="w-4 h-4"></i></span>
        <div>
            <h3 class="dd-fcard-title">Maklumat Kewangan Agihan Dana Universiti Penyelidikan</h3>
            <p class="dd-fcard-sub">Butiran kewangan terperinci</p>
        </div>
    </header>
    <div class="dd-pa-rows">
        <div class="dd-pa-row">
            <span class="dd-pa-rnum">1.</span>
            <div class="dd-pa-rlabel">PTJ Bertanggungjawab</div>
            <div class="dd-pa-rval">{{ $plan_form->ptj }}</div>
        </div>
        <div class="dd-pa-row">
            <span class="dd-pa-rnum">2.</span>
            <div class="dd-pa-rlabel">Program KPM</div>
            <div class="dd-pa-rval">{{ $plan_form->mrun_desc }}</div>
        </div>
        <div class="dd-pa-row">
            <span class="dd-pa-rnum">3.</span>
            <div class="dd-pa-rlabel">Projek/Program</div>
            <div class="dd-pa-rval">{{ strtoupper($plan_form->ddf_title) }}</div>
        </div>
        <div class="dd-pa-row">
            <span class="dd-pa-rnum">4.</span>
            <div class="dd-pa-rlabel">Pusat Kos / Chargeline</div>
            <div class="dd-pa-rval">
                <div class="dd-pa-mini-wrap">
                <table class="table dd-pa-mini">
                    <thead>
                        <tr>
                            <th>No. Chargeline</th>
                            <th>Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="dd-pa-mono">
                                @if($plan_form->ddf_status == 'active')
                                Q.{{ getAppendedPtjCode($plan_form->ptj_code, 7) }}.{{ $plan_form->ddf_code }}.{{ getProjectSecondCode($plan_form->ddf_code_2) }}
                                @else
                                TIADA
                                @endif
                            </td>
                            <td>{{ strtoupper($plan_form->ddf_title) }}</td>
                        </tr>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
        <div class="dd-pa-row">
            <span class="dd-pa-rnum">5.</span>
            <div class="dd-pa-rlabel">Agihan Tahun {{ $plan_form->plan_year }}</div>
            <div class="dd-pa-rval">
                <div class="dd-pa-mini-wrap">
                <table class="table dd-pa-mini">
                    <thead>
                        <tr>
                            <th>No. Ruj. Pindahan UTMFin</th>
                            <th class="text-end">Jumlah Pindahan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="dd-pa-mono">{{ $plan_form->plan_form_ref_no }}</td>
                            <td class="text-end dd-pa-amount">RM {{ number_format($plan_form->plan_form_amount, 2, '.', ',') }}</td>
                        </tr>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
        <div class="dd-pa-row">
            <span class="dd-pa-rnum">6.</span>
            <div class="dd-pa-rlabel">Sasaran / Key Performance Indicators</div>
            <div class="dd-pa-rval dd-pa-kpi">
                {!! $plan_form->main_kpi_details !!}
                <br />
                {!! $plan_form->kpi_details !!}
            </div>
        </div>
        <div class="dd-pa-row">
            <span class="dd-pa-rnum">7.</span>
            <div class="dd-pa-rlabel">Nama Pegawai Bertanggungjawab</div>
            <div class="dd-pa-rval">
                <div class="dd-pa-mini-wrap">
                <table class="table dd-pa-mini">
                    <thead>
                        <tr>
                            <th colspan="2">Butiran Pegawai Bertanggungjawab</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="dd-pa-mini-key">Ketua Program</td>
                            <td>{{ strtoupper($plan_form->pic_name) }}</td>
                        </tr>
                        <tr>
                            <td class="dd-pa-mini-key">Pegawai Bertanggungjawab</td>
                            <td>{!! $plan_form->member_name !!}</td>
                        </tr>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
        <div class="dd-pa-row">
            <span class="dd-pa-rnum">8.</span>
            <div class="dd-pa-rlabel">Tugas dan Tanggungjawab Ketua PTJ</div>
            <div class="dd-pa-rval dd-pa-duties">
                <ol>
                    <li>Ketua PTJ hendaklah memastikan semua perbelanjaan dibuat secara berhemah dan mematuhi semua peraturan kewangan yang telah ditetapkan oleh universiti.</li>
                    <li>Ketua PTJ hendaklah sentiasa memantau prestasi penggunaan dana selaras dengan perancangan pelaksanaan program dalam tahun semasa.</li>
                    <li>Ketua PTJ hendaklah memastikan laporan penggunaan dana disediakan setiap TIGA bulan dan dihantar kepada pihak Urusetia RU UTM.</li>
                    <li>Selaras dengan Prosedur Pemantauan Prestasi Projek/Program Di Bawah Dana RU Tahun 2019, Jabatan TNCPI berhak untuk menarik semula peruntukan program yang tidak mencapai prestasi perbelanjaan dan tahap kemajuan yang disasarkan.</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="dd-fcard intro-y">
    <header class="dd-fcard-head">
        <span class="dd-fcard-num">9</span>
        <div>
            <h3 class="dd-fcard-title">Perakuan Penerimaan Agihan Tahun {{ $plan_form->plan_year }}</h3>
            <p class="dd-fcard-sub">Perakuan oleh Ketua Program.</p>
        </div>
    </header>
    <div class="dd-fcard-body">
        <div class="dd-pa-declare @if($plan_form->plan_form_declaration_date) is-declared @endif">
            <span class="dd-pill @if($plan_form->plan_form_declaration_date) dd-pill--ok @else dd-pill--muted @endif dd-pa-declare-status">@if($plan_form->plan_form_declaration_date) Telah diperakui @else Belum diperakui @endif</span>
            <div class="d-flex dd-pa-declare-text">
                <input id="declaration" type="checkbox" class="form-check-input border me-3" @if($plan_form->plan_form_declaration_date) checked  @endif disabled>
                <label class="select-none" for="declaration"><p class="text-justify">Saya dengan ini berjanji akan memastikan peruntukan yang diterima digunakan selaras dengan perancangan projek/program ini bagi mencapai sasaran KPI Tahun {{ $plan_form->plan_year }}. Saya juga akan mematuhi semua syarat-syarat agihan yang ditetapkan oleh Urusetia dan juga memastikan perbelanjaan dilaksanakan dengan mematuhi semua peraturan kewangan yang ditetapkan.</p></label>
            </div>
            <dl class="dd-pa-declare-meta">
                <div>
                    <dt>Nama</dt>
                    <dd>{{ strtoupper($plan_form->pic_name) }}</dd>
                </div>
                <div>
                    <dt>Tarikh</dt>
                    <dd>@if($plan_form->plan_form_declaration_date){{ date('j/n/Y', strtotime($plan_form->plan_form_declaration_date)) }}@else — @endif</dd>
                </div>
            </dl>
        </div>
    </div>
</section>
</div>

@endslot
@push('custom-js')
<script src="https://code.jquery.com/jquery-3.6.0.js" integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk=" crossorigin="anonymous"></script>
<script>
</script>
@endpush
@endcomponent