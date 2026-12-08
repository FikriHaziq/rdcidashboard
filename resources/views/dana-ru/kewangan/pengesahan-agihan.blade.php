@component("layouts.app")
@slot("module") Dana RU @endslot
@slot("submodule") Pengesahan Agihan @endslot
@push('custom-css')
<link href="{{ asset('theme/css/dru-dashboard.css') }}?v=26" rel="stylesheet" />
@endpush
@slot("content")
{{-- Pengesahan Agihan (list). Styled from dru-dashboard.css ("Pengesahan Agihan", .dd-pa). Layout and wrappers only: the form, inputs, button type/form/name/value,
     the ids/classes the inline JS uses (ref_no_, approve_, approved_, processing_, error_, reminder_, border-theme-6, disabled), tooltips, links and every @if/@forelse are unchanged. --}}
<div class="dru-dash dd-pa">
@include('dana-ru.dashboard.partials.header', [
    'eyebrow' => 'Dana RU · Kewangan',
    'title' => 'Pengesahan Agihan ' . $year,
    'subtitle' => 'Semak agihan yang diluluskan, rekod no. rujukan pindahan UTMFIN dan sahkan setiap agihan.',
    'filter' => 'dana-ru.kewangan.partials.pengesahan-year-switch',
])
<div class="grid columns-12 gap-6">
    <div class="g-col-12">
        <div class="grid columns-12 gap-6">
            @if (!$plans)
            <div class="g-col-12 mt-6 intro-y">
                <div class="alert alert-secondary-soft alert-dismissible fade show d-flex align-items-center dd-pa-alert" role="alert">
                    <i data-feather="alert-circle" class="w-5 h-5 me-2"></i>
                    <span>Tiada rekod.</span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"> <i data-feather="x" class="w-4 h-4"></i> </button>
                </div>
            </div>
            @else
            @if($plan_forms_count > 0)
            <div class="g-col-12 mt-6 intro-y">
                <div class="alert alert-warning-soft alert-dismissible fade show d-flex align-items-center dd-pa-alert dd-pa-alert--warn" role="alert">
                    <i data-feather="alert-circle" class="w-5 h-5 me-2"></i>
                    <span>Terdapat {{ $plan_forms_count }} agihan yang masih belum disahkan.</span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"> <i data-feather="x" class="w-4 h-4"></i> </button>
                </div>
            </div>
            @endif
            <x-dru.infography :year="$year" :plan="$plans" page="summary" />
            @php
                $admin_access = getAccessControl('dru_pa');
                $staff_access = getAccessControl('dru_pa_s');
            @endphp
            <section class="g-col-12 mt-6 dd-pa-card">
                <header class="dd-pa-card-head">
                    <div class="dd-pa-card-title">
                        <h2>Senarai Agihan</h2>
                        <p>Masukkan no. rujukan pindahan UTMFIN, kemudian sahkan agihan.</p>
                    </div>
                    <div class="dd-pa-card-tools">
                        @if($admin_access)
                        {{-- <a href="" class="btn btn-outline-secondary w-64 position-relative justify-content-start rounded-pill me-4">
                            Template Borang Lampiran A
                            <span class="w-8 h-8 position-absolute d-flex justify-content-center align-items-center bg-theme-1 text-white rounded-pill end-0 top-0 bottom-0 my-auto ms-auto me-0.5"> <i data-feather="edit" class="w-4 h-4"></i> </span>
                        </a> --}}
                        @if($mail_template)
                        <button class="dd-pa-mail">
                            <span class="dd-pa-mail-label"><i data-feather="file-text" class="w-4 h-4"></i><a href="">{{ $mail_template->filename }}</a></span>
                            <a href="{{ route('dana-ru.kewangan.mail-template.index', $year) }}" class="upload-mail dd-pa-mail-btn" data-toggle="tooltip" data-tippy-content="Muat naik surat baharu" aria-label="Muat naik surat baharu"> <i data-feather="upload" class="w-4 h-4"></i> </a>
                            <a href="{{ route('dana-ru.kewangan.mail-template.download', $mail_template->id) }}" class="download-mail dd-pa-mail-btn" data-toggle="tooltip" data-tippy-content="Muat turun surat" aria-label="Muat turun surat"> <i data-feather="download" class="w-4 h-4"></i> </a>
                        </button>
                        @else
                        <a href="{{ route('dana-ru.kewangan.mail-template.index', $year) }}" class="dd-pa-mail dd-pa-mail--empty">
                            <span class="dd-pa-mail-label"><i data-feather="file-plus" class="w-4 h-4"></i> Muat Naik Template Surat</span>
                            <span class="dd-pa-mail-btn"> <i data-feather="upload" class="w-4 h-4"></i> </span>
                        </a>
                        @endif
                        @endif
                        @if($plan_forms_count > 0)
                        <button type="submit" form="update-plan-form" class="btn dd-pa-bulk" name="type" value="update"><i data-feather="save" class="w-4 h-4 me-2"></i> Simpan Semua No. Ruj. UTMFIN</button>
                        @if($admin_access)<button type="submit" form="update-plan-form" class="btn btn-primary dd-pa-bulk dd-pa-bulk--primary" name="type" value="approve"><i data-feather="check-circle" class="w-4 h-4 me-2"></i> Sahkan Semua</button>@endif
                        @endif
                    </div>
                </header>
                <div class="dd-pa-tabsbar">
                    <ul class="nav nav-pills dd-segment" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link py-1.5 px-4 active" id="agihan-tab" data-bs-toggle="pill" data-bs-target="#agihan" type="button" role="tab" aria-controls="agihan" aria-selected="true">Senarai Agihan</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link py-1.5 px-4" id="agihan-semula-tab" data-bs-toggle="pill" data-bs-target="#agihan-semula" type="button" role="tab" aria-controls="agihan-semula" aria-selected="true">Senarai Agihan Semula</button>
                        </li>
                    </ul>
                </div>
                <form id="update-plan-form" action="{{ route('dana-ru.kewangan.pengesahan-agihan.post') }}" method="POST">
                    @csrf
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="agihan" role="tabpanel" aria-labelledby="agihan-tab">
                            <div class="dd-pa-tablewrap">
                                <table class="table dd-pa-table">
                                    <thead>
                                        <tr>
                                            <th class="text-nowrap">No.</th>
                                            <th class="text-nowrap">MRUN</th>
                                            <th class="text-nowrap">BPKI</th>
                                            <th class="text-nowrap">KETUA PROGRAM</th>
                                            <th class="text-nowrap">PEGAWAI BERTANGGUNGJAWAB</th>
                                            <th class="text-nowrap">PTJ PIC</th>
                                            <th class="text-nowrap">JENIS AGIHAN</th>
                                            <th class="text-nowrap">CHARGELINE</th>
                                            <th class="text-nowrap text-end">PERUNTUKAN AGIHAN {{ $year }}</th>
                                            <th class="text-nowrap text-center">STATUS PERAKUAN PIC</th>
                                            <th class="text-nowrap text-center">PERINGATAN</th>
                                            <th class="text-nowrap">NO. RUJ. PINDAHAN UTMFIN</th>
                                            <th class="text-nowrap text-center">LAMPIRAN A</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($agihan_lists as $i=>$plan_form)
                                        <tr>
                                            <td class="text-nowrap dd-pa-no">{{ $i+1 }}</td>
                                            <td class="text-nowrap"><span class="dd-pa-code">{{ $plan_form->mrun_code }}</span></td>
                                            <td class="text-nowrap"><span class="dd-pa-code">{{ $plan_form->bpki_code }}</span></td>
                                            <td class="text-nowrap">{{ $plan_form->pic_name }}</td>
                                            <td class="text-nowrap dd-pa-members">{!! $plan_form->member_name !!}</td>
                                            <td class="text-nowrap">{{ $plan_form->ptj }}</td>
                                            <td class="text-nowrap">{{ strtoupper($plan_form->ddf_title) }} </td>
                                            <td class="text-nowrap dd-pa-mono">
                                                @if($plan_form->ddf_status == 'active')
                                                Q.{{ getAppendedPtjCode($plan_form->ptj_code, 7) }}.{{ $plan_form->ddf_code }}.{{ getProjectSecondCode($plan_form->ddf_code_2) }}
                                                @endif
                                            </td>
                                            <td class="text-nowrap text-end dd-pa-amount">RM {{ number_format($plan_form->plan_form_amount, 2, '.', ',') }}</td>
                                            <td class="text-nowrap text-center">
                                                @if($plan_form->plan_form_declaration_date)
                                                <span class="dd-pill dd-pill--ok">Telah diperakui</span>
                                                @else
                                                <span class="dd-pill dd-pill--muted">Belum diperakui</span>
                                                @endif
                                            </td>
                                            <td class="text-nowrap text-center">
                                                <button type="button" onclick="broadcast({{ $plan_form->plan_form_id }})" id="reminder_{{ $plan_form->plan_form_id }}" class="btn dd-pa-icon @if($plan_form->plan_form_declaration_date || $plan_form->plan_form_approved == 'N') disabled @endif" data-toggle="tooltip" data-tippy-content="Hantar Emel" onclick="" aria-label="Hantar Emel"><i data-feather="mail" class="w-4 h-4"></i></button>
                                            </td>
                                            <td class="text-nowrap dd-pa-refcol">
                                                <div class="dd-pa-ref">
                                                    <div class="input-group dd-pa-refinput">
                                                        <input type="hidden" name="plan_form_id[]" value="{{ $plan_form->plan_form_id }}">
                                                        <input name="ref_no[]" @if($plan_form->plan_form_approved == 'Y') readonly @endif id="ref_no_{{ $plan_form->plan_form_id }}" type="text" value="{{ $plan_form->plan_form_ref_no }}" class="form-control" placeholder="NO. RUJUKAN PINDAHAN UTMFIN" aria-label="No. rujukan pindahan UTMFIN">
                                                        @if($plan_form->plan_form_approved != 'Y')<button type="button" class="input-group-text btn btn-primary" onclick="setRefNo({{ $plan_form->plan_form_id }})">Simpan</button>@endif
                                                    </div>
                                                    <div class="dd-pa-state">
                                                        @if($plan_form->plan_form_approved == 'Y')
                                                        <a href="javascript:void(0)" id="approved_{{ $plan_form->plan_form_id }}" class="btn dd-pa-done"><i data-feather="check-circle" class="w-4 h-4 me-1"></i> Disahkan</a>
                                                        @else
                                                        @if($admin_access)<button type="button" id="approve_{{ $plan_form->plan_form_id }}" class="btn btn-primary @if(!$mail_template) disabled @endif" onclick="approve({{ $plan_form->plan_form_id }})">Sahkan</button>@endif
                                                        <button type="button" id="processing_{{ $plan_form->plan_form_id }}" class="btn btn-primary" style="display: none">Mengesahkan <i data-loading-icon="oval" data-color="white" class="w-4 h-4 ms-2"></i></button>
                                                        <button type="button" id="approved_{{ $plan_form->plan_form_id }}" class="btn dd-pa-done" style="display: none"><i data-feather="check-circle" class="w-4 h-4 me-1"></i> Disahkan</button>
                                                        <button type="button" id="error_{{ $plan_form->plan_form_id }}" class="btn btn-danger" style="display: none" onclick="approve({{ $plan_form->plan_form_id }})"><i data-feather="alert-circle" class="w-4 h-4 me-1"></i> Cuba Lagi</button>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-nowrap text-center">
                                                <div class="dd-pa-actions">
                                                <a href="{{ route('dana-ru.kewangan.pengesahan-agihan.show', $plan_form->plan_form_id) }}" class="btn dd-pa-icon dd-pa-icon--primary" data-toggle="tooltip" data-tippy-content="Lihat borang" onclick="" aria-label="Lihat borang"><i data-feather="eye" class="w-4 h-4"></i></a>
                                                @if($plan_form->dda_id)
                                                <a href="{{ route('dana-ru.cadangan-agihan.file.download', $plan_form->dda_id) }}" class="btn dd-pa-icon" data-toggle="tooltip" data-tippy-content="Muat Turun Lampiran A" onclick="" aria-label="Muat Turun Lampiran A"><i data-feather="download" class="w-4 h-4"></i></a>
                                                @else
                                                <a href="{{ route('doc-generator.lampiran-a', $plan_form->plan_form_id) }}" class="btn dd-pa-icon" data-toggle="tooltip" data-tippy-content="Muat Turun Lampiran A" onclick="" aria-label="Muat Turun Lampiran A"><i data-feather="download" class="w-4 h-4"></i></a>
                                                @endif
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr class="dd-pa-emptyrow">
                                            <td class="text-center" colspan="11">Tiada rekod.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane fade show" id="agihan-semula" role="tabpanel" aria-labelledby="agihan-semula-tab">
                            <div class="dd-pa-tablewrap">
                                <table class="table dd-pa-table">
                                    <thead>
                                        <tr>
                                            <th class="text-nowrap">No.</th>
                                            <th class="text-nowrap">MRUN</th>
                                            <th class="text-nowrap">BPKI</th>
                                            <th class="text-nowrap">KETUA PROGRAM</th>
                                            <th class="text-nowrap">PEGAWAI BERTANGGUNGJAWAB</th>
                                            <th class="text-nowrap">PTJ PIC</th>
                                            <th class="text-nowrap">JENIS AGIHAN</th>
                                            <th class="text-nowrap">CHARGELINE</th>
                                            <th class="text-nowrap text-end">PERUNTUKAN AGIHAN {{ $year }}</th>
                                            <th class="text-nowrap text-center">STATUS PERAKUAN PIC</th>
                                            <th class="text-nowrap text-center">PERINGATAN</th>
                                            <th class="text-nowrap">NO. RUJ. PINDAHAN UTMFIN</th>
                                            <th class="text-nowrap text-center">LAMPIRAN A</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($agihan_semula_lists ?? [] as $i=>$plan_form)
                                        <tr>
                                            <td class="text-nowrap dd-pa-no">{{ $i+1 }}</td>
                                            <td class="text-nowrap"><span class="dd-pa-code">{{ $plan_form->mrun_code }}</span></td>
                                            <td class="text-nowrap"><span class="dd-pa-code">{{ $plan_form->bpki_code }}</span></td>
                                            <td class="text-nowrap">{{ $plan_form->pic_name }}</td>
                                            <td class="text-nowrap dd-pa-members">{!! $plan_form->member_name !!}</td>
                                            <td class="text-nowrap">{{ $plan_form->ptj }}</td>
                                            <td class="text-nowrap">{{ strtoupper($plan_form->ddf_title) }} </td>
                                            <td class="text-nowrap dd-pa-mono">
                                                @if($plan_form->ddf_status == 'active')
                                                Q.{{ getAppendedPtjCode($plan_form->ptj_code, 7) }}.{{ $plan_form->ddf_code }}.{{ getProjectSecondCode($plan_form->ddf_code_2) }}
                                                @endif
                                            </td>
                                            <td class="text-nowrap text-end dd-pa-amount">RM {{ number_format($plan_form->plan_form_amount, 2, '.', ',') }}</td>
                                            <td class="text-nowrap text-center">
                                                @if($plan_form->plan_form_declaration_date)
                                                <span class="dd-pill dd-pill--ok">Telah diperakui</span>
                                                @else
                                                <span class="dd-pill dd-pill--muted">Belum diperakui</span>
                                                @endif
                                            </td>
                                            <td class="text-nowrap text-center">
                                                <button type="button" onclick="broadcast({{ $plan_form->plan_form_id }})" id="reminder_{{ $plan_form->plan_form_id }}" class="btn dd-pa-icon @if($plan_form->plan_form_declaration_date || $plan_form->plan_form_approved == 'N') disabled @endif" data-toggle="tooltip" data-tippy-content="Hantar Emel" onclick="" aria-label="Hantar Emel"><i data-feather="mail" class="w-4 h-4"></i></button>
                                            </td>
                                            <td class="text-nowrap dd-pa-refcol">
                                                <div class="dd-pa-ref">
                                                    <div class="input-group dd-pa-refinput">
                                                        <input type="hidden" name="plan_form_id[]" value="{{ $plan_form->plan_form_id }}">
                                                        <input name="ref_no[]" @if($plan_form->plan_form_approved == 'Y') readonly @endif id="ref_no_{{ $plan_form->plan_form_id }}" type="text" value="{{ $plan_form->plan_form_ref_no }}" class="form-control" placeholder="NO. RUJUKAN PINDAHAN UTMFIN" aria-label="No. rujukan pindahan UTMFIN">
                                                        @if($plan_form->plan_form_approved != 'Y')<button type="button" class="input-group-text btn btn-primary" onclick="setRefNo({{ $plan_form->plan_form_id }})">Simpan</button>@endif
                                                    </div>
                                                    <div class="dd-pa-state">
                                                        @if($plan_form->plan_form_approved == 'Y')
                                                        <a href="javascript:void(0)" id="approved_{{ $plan_form->plan_form_id }}" class="btn dd-pa-done"><i data-feather="check-circle" class="w-4 h-4 me-1"></i> Disahkan</a>
                                                        @else
                                                        @if($admin_access)<button type="button" id="approve_{{ $plan_form->plan_form_id }}" class="btn btn-primary @if(!$mail_template) disabled @endif" onclick="approve({{ $plan_form->plan_form_id }})">Sahkan</button>@endif
                                                        <button type="button" id="processing_{{ $plan_form->plan_form_id }}" class="btn btn-primary" style="display: none">Mengesahkan <i data-loading-icon="oval" data-color="white" class="w-4 h-4 ms-2"></i></button>
                                                        <button type="button" id="approved_{{ $plan_form->plan_form_id }}" class="btn dd-pa-done" style="display: none"><i data-feather="check-circle" class="w-4 h-4 me-1"></i> Disahkan</button>
                                                        <button type="button" id="error_{{ $plan_form->plan_form_id }}" class="btn btn-danger" style="display: none" onclick="approve({{ $plan_form->plan_form_id }})"><i data-feather="alert-circle" class="w-4 h-4 me-1"></i> Cuba Lagi</button>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-nowrap text-center">
                                                <div class="dd-pa-actions">
                                                <a href="{{ route('dana-ru.kewangan.pengesahan-agihan.show', $plan_form->plan_form_id) }}" class="btn dd-pa-icon dd-pa-icon--primary" data-toggle="tooltip" data-tippy-content="Lihat borang" onclick="" aria-label="Lihat borang"><i data-feather="eye" class="w-4 h-4"></i></a>
                                                @if($plan_form->dda_id)
                                                <a href="{{ route('dana-ru.cadangan-agihan.file.download', $plan_form->dda_id) }}" class="btn dd-pa-icon" data-toggle="tooltip" data-tippy-content="Muat Turun Lampiran A" onclick="" aria-label="Muat Turun Lampiran A"><i data-feather="download" class="w-4 h-4"></i></a>
                                                @else
                                                <a href="{{ route('doc-generator.lampiran-a', $plan_form->plan_form_id) }}" class="btn dd-pa-icon" data-toggle="tooltip" data-tippy-content="Muat Turun Lampiran A" onclick="" aria-label="Muat Turun Lampiran A"><i data-feather="download" class="w-4 h-4"></i></a>
                                                @endif
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr class="dd-pa-emptyrow">
                                            <td class="text-center" colspan="11">Tiada rekod.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </form>
            </section>
            @endif
        </div>
    </div>
</div>
</div>
@endslot
@push('custom-js')
<script>
    function setRefNo(id){
        if($('#ref_no_'+id).val() != ''){
            var data = new FormData();
            data.append("plan_id", id);
            data.append("ref_no", $('#ref_no_'+id).val());
            $.ajax({
                url: "/ajax/update-utmfin-refno/",
                cache: false,
                contentType: false,
                processData: false,
                data: data,
                type: "post",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(res) {
                    toastr_alert('success', 'UTMFIN Ref. No. is successfully update.')
                },
                error: function(data) {
                    toastr_alert('error', 'Something went wrong.')
                }
            });
        }
    }

    function approve(id){
        if($('#ref_no_'+id).val() != ''){
            $('#ref_no_'+id).removeClass('border-theme-6');
            $('#approve_'+id).hide();
            $('#approved_'+id).hide();
            $('#error_'+id).hide();
            $('#processing_'+id).show();
            var data = new FormData();
            data.append("plan_id", id);
            data.append("ref_no", $('#ref_no_'+id).val());
            $.ajax({
                url: "/ajax/approve-distribution-plan/",
                cache: false,
                contentType: false,
                processData: false,
                data: data,
                type: "post",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(res) {
                    $('#processing_'+id).hide();
                    $('#approved_'+id).show();
                    $('#reminder_'+id).removeClass('disabled');
                },
                error: function(data) {
                    $('#processing_'+id).hide();
                    $('#error_'+id).show();
                }
            });
        }
        else {
            $('#ref_no_'+id).addClass('border-theme-6');
        }
    }

    function broadcast(id){
        var data = new FormData();
        data.append("plan_id", id);
        $.ajax({
            url: "/ajax/broadcast-email/",
            cache: false,
            contentType: false,
            processData: false,
            data: data,
            type: "post",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(res) {
                toastr_alert('success', 'Email has been sent.')
            },
            error: function(data) {
                toastr_alert('error', 'Something went wrong.')
            }
        });
    }
</script>
@endpush
@endcomponent