@component("layouts.app")
@slot("module") Dana RU @endslot
@slot("submodule") Senarai Agihan @endslot
@push('custom-css')
<link href="{{ asset('theme/css/dru-dashboard.css') }}?v=27" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
<link href="https://unpkg.com/filepond/dist/filepond.css" rel="stylesheet">
<link href="{{ asset('theme/css/borang-agihan.css') }}" rel="stylesheet">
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
{{-- Senarai Agihan (show, Lampiran A + perakuan). Styled from dru-dashboard.css ("Senarai Agihan", .dd-sa, reusing the .dd-pa show rows and declaration panel).
     Same data and conditions; #approve-form, #declaration, #signed_lampiran_a, the FilePond input, .existing-file-container/.file-btn and #declaration_btn are unchanged
     (the Back link moved into the header, the Submit button into a sticky action bar). --}}
@php
    $ddPaTitle = $plan_form->ddf_status == 'active'
        ? 'Q.' . getAppendedPtjCode($plan_form->ptj_code, 7) . '.' . $plan_form->ddf_code . '.' . getProjectSecondCode($plan_form->ddf_code_2) . ' - ' . strtoupper($plan_form->ddf_title)
        : strtoupper($plan_form->ddf_title);
@endphp
<div class="dru-dash dd-pa dd-pa-show dd-sa dd-sa-show">
@include('dana-ru.dashboard.partials.header', [
    'eyebrow' => 'Dana RU · Senarai Agihan',
    'title' => $ddPaTitle,
    'subtitle' => 'Semak Lampiran A, muat naik salinan yang ditandatangan dan buat perakuan penerimaan agihan.',
    'filter' => false,
    'below' => 'dana-ru.senarai-agihan.partials.show-actions',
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
                            <td>{!! strtoupper($plan_form->member_name) !!}</td>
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
            <p class="dd-fcard-sub">Tandakan perakuan dan lampirkan Lampiran A yang telah ditandatangan.</p>
        </div>
    </header>
    <div class="dd-fcard-body">
        <form id="approve-form" action="{{ route('dana-ru.senarai-agihan.declare', $plan_form->plan_form_id) }}" method="POST">
            @csrf
            <div class="dd-pa-declare @if($plan_form->plan_form_declaration_date) is-declared @endif">
                <span class="dd-pill @if($plan_form->plan_form_declaration_date) dd-pill--ok @else dd-pill--muted @endif dd-pa-declare-status">@if($plan_form->plan_form_declaration_date) Telah diperakui @else Belum diperakui @endif</span>
                <div class="d-flex dd-pa-declare-text">
                    <input id="declaration" type="checkbox" style="width: 50px" class="form-check-input border me-2" @if($plan_form->plan_form_declaration_date) checked disabled  @endif>
                    <label class="cursor-pointer select-none" for="declaration"><p class="text-justify">Saya dengan ini berjanji akan memastikan peruntukan yang diterima digunakan selaras dengan perancangan projek/program ini bagi mencapai sasaran KPI Tahun {{ $plan_form->plan_year }}. Saya juga akan mematuhi semua syarat-syarat agihan yang ditetapkan oleh Urusetia dan juga memastikan perbelanjaan dilaksanakan dengan mematuhi semua peraturan kewangan yang ditetapkan.</p></label>
                </div>
                <dl class="dd-pa-declare-meta">
                    <div>
                        <dt>Nama</dt>
                        <dd>{{ strtoupper($plan_form->pic_name) }}</dd>
                    </div>
                    <div>
                        <dt>Tarikh</dt>
                        <dd class="dd-sa-date">@if($plan_form->plan_form_declaration_date){{ date('j/n/Y', strtotime($plan_form->plan_form_declaration_date)) }}@endif</dd>
                    </div>
                </dl>
            </div>
            <div id="signed_lampiran_a" class="dd-sa-upload">
                <h4 class="dd-sa-upload-title"><i data-feather="paperclip" class="w-4 h-4"></i> Lampiran A yang telah ditandatangan</h4>
                <p class="dd-sa-upload-sub">Muat naik Lampiran A yang telah ditandatangan sebelum menghantar perakuan.</p>
                @if(!$plan_form->plan_form_declaration_date)
                <input class="filepond" name="file_upload" id="file_upload" type="file" />
                @endif
                @if($plan_form_model->signed_doc_declaration)
                <div class="existing-file-container">
                    @php
                        $evidence = $plan_form_model->signed_doc_declaration;
                        $media = $evidence->getFirstMedia('druDataAttachment');
                    @endphp
                    @if($media)
                    <div class="file-btn">
                        <a href="{{ route('dana-ru.cadangan-agihan.file.download', $evidence->id) }}" class="file-action-btn"><i class="file-icon-padding" data-feather="download"></i></a>
                        <div class="file-info">
                            <span class="file-info-main">{{ $media->file_name }}</span>
                            <span class="file-info-sub">{{ number_format(($media->size/1000000), 2, '.', ',') ?? 0 }} MB</span>
                        </div>
                        @if(!$plan_form->plan_form_declaration_date)<button type="button" onclick="deleteExistingFile($(this))" class="file-action-btn remove-btn"><i class="file-icon-padding" data-feather="x"></i></button>@endif
                    </div>
                    @endif
                </div>
                @endif
                @error('file_upload')<div class="text-theme-6 mt-2 dd-sa-error">{{ $message }}</div>@enderror
            </div>
        </form>
    </div>
</section>
@if(!$plan_form->plan_form_declaration_date)
<div class="dd-actionbar">
    <span class="dd-actionbar-hint">Tandakan perakuan untuk membolehkan butang Hantar.</span>
    <div class="dd-actionbar-btns">
        <button id="declaration_btn" form="approve-form" type="submit" disabled class="btn btn-primary"> Hantar Perakuan</button>
    </div>
</div>
@endif
</div>

@endslot
@push('custom-js')
<script src="https://code.jquery.com/jquery-3.6.0.js" integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk=" crossorigin="anonymous"></script>
<script src="https://unpkg.com/filepond/dist/filepond.js"></script>
<script src="https://unpkg.com/filepond-plugin-file-validate-size/dist/filepond-plugin-file-validate-size.js"></script>
<script>
    // Get a reference to the file input element
    const inputElement = document.querySelector('input[id="file_upload"]');

    // Create a FilePond instance
    const options = {
        labelIdle: `Drag & Drop supporting document or <span class="filepond--label-action">Browse</span>`,
        allowFileTypeValidation: true,
        maxFileSize: '30MB'
      };
    FilePond.registerPlugin(FilePondPluginFileValidateSize);

    const pond = FilePond.create(inputElement, options);
    
    FilePond.setOptions({
        server: {
            process: '/data/upload/',
            revert: '/data/revert/',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
        },
    });

    $('#declaration').change(function()
    {
        if($(this).is(':checked')) $('#declaration_btn').prop('disabled', false);
        else $('#declaration_btn').prop('disabled', true);
    });

    function deleteExistingFile(that){
        let parent_class = that.parent().prop('class');
        that.parent().remove();
        if($('.'+parent_class).length <= 0)$('.existing-file-container').remove();
    }

    // $('#declaration_btn').click(function(){
    //     swal({
    //         title: "Sila isi NRIC anda. (Tanpa '-')",
    //         input: "text",
    //         inputAttributes: {
    //             autocapitalize: "off"
    //         },
    //         showCancelButton: true,
    //         confirmButtonText: "Submit",
    //         showLoaderOnConfirm: true,
    //         preConfirm: async (nric) => {
    //             if (!nric) {
    //                 swal.showValidationError("Sila masukkan NRIC.");
    //                 return false; // Keeps the modal open
    //             }
    //             try {
    //                 const data = new FormData();
    //                 data.append("plan_id", {!! $plan_form->plan_form_id !!});
    //                 data.append("nric", nric);

    //                 const response = await fetch("/ajax/validate-nric/", {
    //                     method: "POST",
    //                     body: data,
    //                     headers: {
    //                         "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content")
    //                     }
    //                 });

    //                 if (!response.ok) {
    //                     const errorResponse = await response.json();
    //                     return swal.showValidationError(`Pengesahan gagal: ${JSON.stringify(errorResponse)}`);
    //                 }

    //                 const result = await response.json();
    //                 if (result.result !== 1) {
    //                     return swal.showValidationError("Pengesahan gagal: NRIC tidak sah.");
    //                 }

    //                 return result; // Proceed with the resolved value
    //             } catch (error) {
    //                 swal.showValidationError(`Request failed: ${error.message}`);
    //             }
    //         },
    //         allowOutsideClick: false,
    //     }).then((result) => {
    //         if(result.value.result == 1) {
    //             $('#approve-form').submit();
    //         }
    //     });
    // });
</script>
@endpush
@endcomponent