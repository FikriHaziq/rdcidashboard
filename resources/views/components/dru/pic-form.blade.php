{{-- Borang Agihan / laporan PIC (also used by kewangan/perbelanjaan/program-show). Styled from dru-dashboard.css ("Senarai Agihan", .dd-sa + the .dd-borang inputs):
     the wrapper carries .dru-dash so it is styled wherever it is used. Same fields in the same DOM order; form ids/names/values, .percent siblings,
     table ids and footer classes, the FilePond input, .existing-file-container/.file-btn, the history wrappers and every @if are unchanged. --}}
<div class="dru-dash dd-borang dd-sa dd-sa-pic">
<form id="form_1" action="{{ route('dana-ru.senarai-agihan.kpi-update', $plan_form->id) }}" method="post">
@csrf
    <section class="dd-fcard dd-sa-card">
        <header class="dd-fcard-head">
            <span class="dd-fcard-num">1</span>
            <div>
                <h3 class="dd-fcard-title">Program &amp; Skop</h3>
                <p class="dd-fcard-sub">Program utama dan skop perbelanjaan agihan ini.</p>
            </div>
        </header>
        <div class="dd-fcard-body dd-fgrid">
            <div class="dd-fld">
                <label for="mrun" class="dd-label">PROGRAM UTAMA</label>
                <input type="hidden" name="plan_form_id" value="{{ $plan_form->id ?? '' }}">
                <select id="mrun" name="mrun" class="form-select @error('mrun') border-theme-6 @enderror" disabled onchange="getProjectList()">
                    <option value="">--Sila pilih--</option>
                    @foreach (getMrunList() as $mrun)
                        <option value="{{ $mrun->id }}" @if((old('mrun') ?? ($plan_form->mrun ?? '')) == $mrun->id) selected @endif>{{ $mrun->code }} - {{ $mrun->description_1 }}</option>
                    @endforeach
                </select>
                @error('mrun')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
            </div>
            <div class="dd-fld">
                <label for="bpki, #project" class="dd-label">SKOP PERBELANJAAN</label>
                <select id="bpki" name="bpki" class="form-select @error('bpki') border-theme-6 @enderror" disabled onchange="getProjectList()">
                    <option value="">--Sila pilih--</option>
                    @foreach (getBpkiList() as $bpki)
                        <option value="{{ $bpki->id }}" @if((old('bpki') ?? ($plan_form->bpki ?? '')) == $bpki->id) selected @endif>{{ $bpki->code }} - {{ $bpki->description_1 }}</option>
                    @endforeach
                </select>
                @error('bpki')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
            </div>
        </div>
    </section>
    <section class="dd-fcard dd-sa-card">
        <header class="dd-fcard-head">
            <span class="dd-fcard-num">2</span>
            <div>
                <h3 class="dd-fcard-title">Pegawai</h3>
                <p class="dd-fcard-sub">Ketua program dan pegawai bertanggungjawab.</p>
            </div>
        </header>
        <div class="dd-fcard-body dd-fgrid">
            <div class="dd-fld dd-fld--full">
                <label for="kp_name" class="dd-label">KETUA PROGRAM</label>
                <div class="input-group mb-2 @error('kp_name') border-theme-6 @enderror">
                    <div class="input-group-text">NAMA</div> <input id="kp_name" name="kp_name" type="text" value="{{ old('kp_name') ?? ($plan_form->pic->name ?? '') }}" class="form-control @error('kp_name') border-theme-6 @enderror" readonly placeholder="NAMA KETUA PROGRAM" aria-describedby="kp_name">
                </div>
                @error('kp_name')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
                <div class="grid columns-2 gap-3">
                    <div class="g-col-1">
                        <div class="input-group">
                            <div class="input-group-text">EMEL</div> <input id="kp_email" name="kp_email" type="text" value="{{ old('kp_email') ?? ($plan_form->pic->email ?? '')  }}" class="form-control @error('kp_email') border-theme-6 @enderror" readonly placeholder="EMEL KETUA PROGRAM" aria-describedby="kp_email">
                        </div>
                        @error('kp_email')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
                    </div>
                    <div class="g-col-1">
                        <div class="input-group">
                            <div class="input-group-text">IC</div> <input id="kp_ic" name="kp_ic" type="text" value="{{ old('kp_ic')?? ($plan_form->pic->nric ?? '') }}" class="form-control @error('kp_ic') border-theme-6 @enderror" readonly placeholder="NO. IC KETUA PROGRAM" aria-describedby="kp_ic">
                        </div>
                        @error('kp_ic')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
            <div class="dd-fld dd-fld--full">
                <label for="horizontal-form-1" class="dd-label">PEGAWAI BERTANGGUNGJAWAB</label>
                <div class="dd-members dd-sa-members">
                    <div class="d-flex flex-column dd-sa-memberlist">
                        @foreach ($plan_form->members as $member)
                            <div class="dd-sa-member grid columns-12 gap-3">
                                <div class="g-col-12">
                                    <div class="input-group mb-2">
                                        <div class="input-group-text">NAMA</div> <input name="pb_name[]" type="text" value="{{ $member->name }}" class="form-control" readonly placeholder="NAMA PEGAWAI" aria-describedby="pb_name">
                                    </div>
                                    <div class="grid columns-2 gap-3">
                                        <div class="g-col-1">
                                            <div class="input-group">
                                                <div class="input-group-text">EMEL</div> <input name="pb_email[]" type="text" value="{{ $member->email }}" class="form-control" readonly placeholder="EMEL PEGAWAI" aria-describedby="pb_email">
                                            </div>
                                        </div>
                                        <div class="g-col-1">
                                            <div class="input-group">
                                                <div class="input-group-text">IC</div> <input name="pb_ic[]" type="text" value="{{ $member->nric }}" class="form-control" readonly placeholder="NO. IC PEGAWAI" aria-describedby="pb_ic">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                {{-- <div class="input-group mb-2">
                    <div class="input-group-text">NAMA</div> <input id="pb_name" name="pb_name" type="text" value="{{ old('pb_name') ?? ($plan_form->member->name ?? '') }}" class="form-control @error('pb_name') border-theme-6 @enderror" readonly placeholder="NAMA PEGAWAI" aria-describedby="pb_name">
                </div>
                @error('pb_name')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
                <div class="grid columns-2 gap-3">
                    <div class="g-col-1">
                        <div class="input-group">
                            <div class="input-group-text">EMEL</div> <input id="pb_email" name="pb_email" type="text" value="{{ old('pb_email') ?? ($plan_form->member->email ?? '') }}" class="form-control @error('pb_email') border-theme-6 @enderror" readonly placeholder="EMEL PEGAWAI" aria-describedby="pb_email">
                        </div>
                        @error('pb_email')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
                    </div>
                    <div class="g-col-1">
                        <div class="input-group">
                            <div class="input-group-text">IC</div> <input id="pb_ic" name="pb_ic" type="text" value="{{ old('pb_ic') ?? ($plan_form->member->nric ?? '') }}" class="form-control @error('pb_ic') border-theme-6 @enderror" readonly placeholder="NO. IC PEGAWAI" aria-describedby="pb_ic">
                        </div>
                        @error('pb_ic')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
                    </div>
                </div> --}}
            </div>
        </div>
    </section>
    <section class="dd-fcard dd-sa-card">
        <header class="dd-fcard-head">
            <span class="dd-fcard-num">3</span>
            <div>
                <h3 class="dd-fcard-title">Maklumat Agihan</h3>
                <p class="dd-fcard-sub">PTJ, jenis agihan, chargeline, asas agihan dan KPI yang diluluskan.</p>
            </div>
        </header>
        <div class="dd-fcard-body dd-fgrid">
            <div class="dd-fld">
                <label for="ptj" class="dd-label">PTJ PIC</label>
                <select id="ptj" name="ptj" class="form-select @error('ptj') border-theme-6 @enderror" onchange="getChargeline($(this).val(),'ptj')" disabled>
                    <option value="">--Sila pilih--</option>
                    @foreach (getFaculty2(true) as $faculty)
                        <option value="{{ $faculty->id }}_{{ $faculty->original_code }}" @if((old('ptj') ?? ($plan_form->ptjInputData ?? '')) == ($faculty->id.'_'.$faculty->original_code)) selected @endif>{{ $faculty->parameter_name }} - {{ $faculty->description_1 }}</option>
                    @endforeach
                </select>
                @error('ptj')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
            </div>
            <div class="dd-fld">
                <label for="project" class="dd-label">JENIS AGIHAN</label>
                <select id="project" class="@error('project') border-theme-6 @enderror" name="project" placeholder="JENIS AGIHAN" disabled autocomplete="off">
                </select>
                @error('project')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
            </div>
            <div class="dd-fld dd-fld--full">
                <label for="cl_sub" class="dd-label">CHARGELINE</label>
                <div class="input-group">
                    <div class="input-group-text">Q.</div> 
                    <input id="cl_ptj" name="cl_ptj" type="text" readonly class="form-control" aria-describedby="cl_ptj">
                    <div class="input-group-text">.</div> 
                    <input id="cl_pro" name="cl_pro" type="text" readonly class="form-control" aria-describedby="cl_pro">
                    <div class="input-group-text">.</div> 
                    <input id="cl_sub" name="cl_sub" type="text" readonly class="form-control" aria-describedby="cl_sub">
                </div>
            </div>
            <div class="dd-fld dd-fld--full">
                <label for="main_dist" class="dd-label">ASAS AGIHAN</label>
                <div class="dd-table-wrap overflow-x-auto">
                    <table id="main_dist" class="table dd-sa-table">
                        <thead class="dd-sa-thead">
                            <tr>
                                <th class="text-nowrap w-50">ITEM</th>
                                <th class="text-nowrap">BIL</th>
                                <th class="text-nowrap">AMAUN (RM)</th>
                                <th class="text-nowrap">JUMLAH</th>
                                <th class="text-nowrap"></th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                        <tfoot>
                            <tr class="main_dist-footer-add-button intro-x text-center">
                                <td colspan="5">
                                    No Record
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="dd-fld dd-fld--full">
                <label for="kpi" class="dd-label">KPI</label>
                <div class="dd-table-wrap overflow-x-auto">
                    <table id="kpi" class="table dd-sa-table">
                        <thead class="dd-sa-thead">
                            <tr>
                                <th class="text-nowrap">ITEM</th>
                                <th class="text-nowrap">BIL</th>
                                <th class="text-nowrap">AMAUN (RM)</th>
                                <th class="text-nowrap">TOTAL</th>
                                <th class="text-nowrap"></th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                        <tfoot>
                            <tr class="kpi-footer-add-button intro-x text-center">
                                <td colspan="5">
                                    No Record
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="dd-fld dd-fld--full dd-total">
                <label for="total_dist" class="dd-label">JUMLAH KESELURUHAN AGIHAN</label>
                <div class="input-group">
                    <div class="input-group-text">RM</div> <input id="total_dist" name="total_dist" type="text" class="form-control input-mask" readonly data-inputmask="'alias': 'decimal', 'groupSeparator': ',', 'autoGroup': true, 'digits': 2, 'digitsOptional': false, 'placeholder': '0'">
                </div>
            </div>
        </div>
    </section>
    <section class="dd-fcard dd-sa-card">
        <header class="dd-fcard-head">
            <span class="dd-fcard-num">4</span>
            <div>
                <h3 class="dd-fcard-title">Laporan Perbelanjaan</h3>
                <p class="dd-fcard-sub">Pilih penggal, isi output, outcome, KPI yang dicapai dan bukti perbelanjaan.</p>
            </div>
        </header>
        <div class="dd-fcard-body dd-fgrid">
            <div class="dd-fld dd-fld--full">
                <label for="mrun" class="dd-label">PENGGAL</label>
                <select id="term" name="term" class="form-select @error('term') border-theme-6 @enderror" @if(!$edit) disabled @endif>
                    <option value="">--Sila pilih--</option>
                    @foreach ($plan->terms as $term)
                        <option value="{{ $term->term }}" @if(((old('term') ?? ($plan_form->pic_submission_term ?? '')) == $term->term) && $term->active == 'Y') selected @endif @if ($term->active == 'N') disabled @endif>{{ $term->label }}</option>
                    @endforeach
                </select>
                @error('term')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
            </div>
            <div class="dd-fld">
                <label for="output" class="dd-label">OUTPUT/IMPACT PROGRAM/PROJECT</label>
                <textarea class="form-control @error('output') border-theme-6 @enderror" @if(!$edit) readonly @endif name="output" id="output" cols="30" rows="10" placeholder="OUTPUT/IMPACT PROGRAM/PROJECT">{{ old('output') ?? ($plan_form->output ?? '')  }}</textarea>
                @error('output')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
            </div>
            <div class="dd-fld">
                <label for="outcome" class="dd-label">OUTCOME PROGRAM/PROJECT</label>
                <textarea class="form-control @error('outcome') border-theme-6 @enderror" @if(!$edit) readonly @endif name="outcome" id="outcome" cols="30" rows="10" placeholder="OUTCOME PROGRAM/PROJECT">{{ old('outcome') ?? ($plan_form->outcome ?? '')  }}</textarea>
                @error('outcome')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
            </div>
            <div class="dd-fld dd-fld--full">
                <label for="mykpi" class="dd-label">KPI YANG TELAH DICAPAI</label>
                <div class="dd-table-wrap overflow-x-auto">
                    <table id="mykpi" class="table dd-sa-table">
                        <thead class="dd-sa-thead dd-sa-thead--accent">
                            <tr>
                                <th class="text-nowrap">ITEM</th>
                                <th class="text-nowrap">BIL</th>
                                <th class="text-nowrap">AMAUN (RM)</th>
                                <th class="text-nowrap">TOTAL</th>
                                <th class="text-nowrap"></th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                        <tfoot>
                            <tr class="mykpi-footer-add-button intro-x text-center">
                                <td colspan="5">
                                    @if($edit)<button type="button" class="btn btn-outline-primary btn-sm me-1 mb-2" onclick="manageKpiItem('mykpi', 'add')"><i data-feather="plus" class="w-6 h-6 me-1"></i> Tambah</button>
                                    @else No Record
                                    @endif
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                @error('mykpi')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
            </div>
            <div class="dd-fld--full dd-sa-money-grid">
                <div class="dd-fld dd-sa-money-fld">
                    <label for="total_fund" class="dd-label">JUMLAH KESELURUHAN AGIHAN</label>
                    <div class="input-group">
                        <div class="input-group-text">RM</div> <input id="total_fund" name="total_fund" type="text" class="form-control input-mask" readonly data-inputmask="'alias': 'decimal', 'groupSeparator': ',', 'autoGroup': true, 'digits': 2, 'digitsOptional': false, 'placeholder': '0'">
                    </div>
                </div>
                <div class="dd-fld dd-sa-money-fld">
                    <label for="total_expenses" class="dd-label">JUMLAH KESELURUHAN PERBELANJAAN</label>
                    <div class="input-group">
                        <div class="input-group-text">RM</div> <input id="total_expenses" name="total_expenses" type="text" class="form-control input-mask text-theme-10" readonly data-inputmask="'alias': 'decimal', 'groupSeparator': ',', 'autoGroup': true, 'digits': 2, 'digitsOptional': false, 'placeholder': '0'">
                        <div class="input-group-text percent">%</div>
                    </div>
                </div>
                <div class="dd-fld dd-sa-money-fld">
                    <label for="commitment" class="dd-label">KOMITMEN</label>
                    <p class="dd-help dd-sa-hint">*Adakah baki dana mempunyai komitmen? Jika ya, sila isi ruang ini.</p>
                    <div class="input-group">
                        <div class="input-group-text">RM</div> <input id="commitment" name="commitment" value="{{ old('commitment') ?? $plan_form->commitment }}" oninput="calculate('mykpi')" type="text" class="form-control input-mask text-theme-2" @if(!$edit) readonly @endif data-inputmask="'alias': 'decimal', 'groupSeparator': ',', 'autoGroup': true, 'digits': 2, 'digitsOptional': false, 'placeholder': '0'">
                        <div class="input-group-text percent">%</div>
                    </div>
                </div>
                <div class="dd-fld dd-sa-money-fld">
                    <label for="balance" class="dd-label">BAKI AGIHAN</label>
                    <div class="input-group">
                        <div class="input-group-text">RM</div> <input id="balance" name="balance" type="text" class="form-control input-mask" readonly data-inputmask="'alias': 'decimal', 'groupSeparator': ',', 'autoGroup': true, 'digits': 2, 'digitsOptional': false, 'placeholder': '0'">
                        <div class="input-group-text percent">%</div>
                    </div>
                </div>
            </div>
            @if($expenses > 0)
            <div class="dd-fld dd-fld--full dd-sa-explink">
                <a href="{{ route('dana-ru.senarai-agihan.expenses-record', $plan_form->id) }}" class="btn dd-sa-linkbtn" target="_blank"><i data-feather="list" class="w-4 h-4 me-2"></i> Lihat Rekod Perbelanjaan <i data-feather="external-link" class="w-4 h-4 ms-2"></i></a>
            </div>
            @endif
            <div class="dd-fld dd-fld--full">
                <label for="justification" class="dd-label">JUSTIFIKASI PERBELANJAAN BELUM CAPAI 100%</label>
                <textarea class="form-control @error('justification') border-theme-6 @enderror" @if(!$edit) readonly @endif name="justification" id="justification" cols="30" rows="10" placeholder="Justifikasi perbelanjaan">{{ old('justification') ?? ($plan_form->pic_justification ?? '')  }}</textarea>
                @error('justification')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
            </div>
            <div class="dd-fld dd-fld--full dd-sa-evidence">
                <label for="file_upload" class="dd-label">BUKTI PERBELANJAAN</label>
                @if($edit)
                <input class="filepond" name="file_upload[]" id="file_upload" type="file" multiple />
                @error('file_upload')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
                @endif
                @if($plan_form->pic_evidences)
                <div class="existing-file-container">
                    @foreach ($plan_form->pic_evidences as $evidence)
                    @php
                        $media = $evidence->getFirstMedia('druDataAttachment');
                    @endphp
                    @if($media)
                    <div class="file-btn">
                        <input type="hidden" name="existing_files[]" value="{{ $evidence->id }}">
                        <a href="{{ route('dana-ru.cadangan-agihan.file.download', $evidence->id) }}" class="file-action-btn"><i class="file-icon-padding" data-feather="download"></i></a>
                        <div class="file-info">
                            <span class="file-info-main">{{ $media->file_name }}</span>
                            <span class="file-info-sub">{{ number_format(($media->size/1000000), 2, '.', ',') ?? 0 }} MB</span>
                        </div>
                        @if($edit)<button type="button" onclick="deleteExistingFile($(this))" class="file-action-btn remove-btn"><i class="file-icon-padding" data-feather="x"></i></button>@endif
                    </div>
                    @endif
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </section>
    @if (count($histories) > 0)
    <section class="dd-fcard dd-sa-card dd-sa-history">
        <header class="dd-fcard-head">
            <span class="dd-fcard-num"><i data-feather="clock" class="w-4 h-4"></i></span>
            <div>
                <h3 class="dd-fcard-title">History</h3>
                <p class="dd-fcard-sub">Laporan penggal terdahulu.</p>
            </div>
        </header>
        <div class="dd-fcard-body">
            <div class="dd-table-wrap overflow-x-auto">
                <table class="table dd-sa-table">
                    <thead class="dd-sa-thead">
                        <tr class="text-center">
                            <th class="text-nowrap">PENGGAL</th>
                            <th class="text-nowrap">KPI</th>
                            <th class="text-nowrap">AMAUN (RM)</th>
                            <th class="text-nowrap">JUMLAH (RM)</th>
                            <th class="text-nowrap">KOMITMEN (RM)</th>
                            <th class="text-nowrap">BAKI (RM)</th>
                            <th class="text-nowrap">JUSTIFIKASI</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                    <tfoot>
                        @foreach ($histories as $j=>$history)
                            @foreach ($history->kpi_name as $i=>$kpi_name)
                            <tr class="intro-x text-center">
                            @if ($i == 0)
                            <td rowspan="{{ count($history->kpi_name) }}">{{ $history->term }}</td>
                            @endif
                            <td>{{ $kpi_name }}</td>
                            <td>{{ number_format($history->kpi_amount[$i], 2) }}</td>
                            @if ($i == 0)
                            <td rowspan="{{ count($history->kpi_name) }}">{{ number_format($history->kpi_total_amount, 2) }}</td>
                            <td rowspan="{{ count($history->kpi_name) }}">{{ number_format($history->commitment, 2) }}</td>
                            <td rowspan="{{ count($history->kpi_name) }}">{{ number_format($history->balance, 2) }}</td>
                            <td rowspan="{{ count($history->kpi_name) }}">
                                <div class="history-justification-wrapper">
                                    <div class="history-justification-text">
                                        {{ $history->justification }}
                                    </div>
                                    <button type="button" class="btn btn-link p-0 history-justification-view-more" data-bs-toggle="modal" data-bs-target="#justification_{{ $j }}_{{ $i }}">View More</button>
                                </div>
                            </td>
                            <x-modal modal-id="justification_{{ $j }}_{{ $i }}" title="Justifikasi ({{ $history->term }})" :footerFlag="false">
                                {{ $history->justification }}
                            </x-modal>
                            @endif
                            </tr>
                            @endforeach
                        @endforeach
                    </tfoot>
                </table>
            </div>
        </div>
    </section>
    @endif
    @if($edit)
    <div class="dd-actionbar">
        <span class="dd-actionbar-hint">Simpan sebagai draf, atau Hantar laporan untuk pengesahan.</span>
        <div class="dd-actionbar-btns">
            <a href="{{ route('dana-ru.senarai-agihan.index', $year) }}" class="btn btn-light dd-sa-back"><i data-feather="arrow-left" class="w-4 h-4 me-1"></i> Kembali</a>
            @if(in_array($plan_form->pic_submission_status, [null, 7]))<button type="submit" name="submit_btn" form="form_1" value="7" class="btn dd-sa-save">Simpan</button>@endif
            <button type="submit" name="submit_btn" form="form_1" value="8" class="btn btn-primary">Hantar</button>
        </div>
    </div>
    @endif
</form>
</div>
<x-dru.set-kpi />
@push('custom-js')
<script src="https://code.jquery.com/jquery-3.6.0.js" integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
{{-- <script type='text/javascript' src="https://rawgit.com/RobinHerbots/jquery.inputmask/3.x/dist/jquery.inputmask.bundle.js"></script> --}}
<script type='text/javascript' src="https://cdnjs.cloudflare.com/ajax/libs/jquery.inputmask/5.0.9/jquery.inputmask.min.js"></script>

<script src="https://unpkg.com/filepond/dist/filepond.js"></script>
<script src="https://unpkg.com/filepond-plugin-file-validate-size/dist/filepond-plugin-file-validate-size.js"></script>
<script>
    var edit = {!! json_encode($edit) !!};
    var multiple = edit ? 'multiple' : '';
    var oldInput = {!! json_encode(($plan_form->kpiInputData ?? null)) !!};
    var plan_status = {!! $plan->status !!};
    var main_dist = oldInput.main_dist;
    var kpi = oldInput.kpi;
    var mykpi = {!! json_encode((session()->getOldInput()['mykpi'] ?? $plan_form->kpiInputData['mykpi'])) !!};
    if (typeof main_dist !== 'undefined') {
        main_dist.forEach(function(value, index) {
            manageKpiItem('main_dist', 'add', null, value, plan_status);
        });
    }
    if (typeof kpi !== 'undefined') {
        kpi.forEach(function(value, index) {
            manageKpiItem('kpi', 'add', null, value, plan_status);
        });
    }
    if (typeof mykpi !== 'undefined') {
        mykpi.forEach(function(value, index) {
            manageKpiItem('mykpi', 'add', null, value, plan_status);
        });
    }
    getProjectList('{!! old('project') ?? ($plan_form->projectInputData ?? '') !!}');
    getChargeline($('#ptj').val(),'ptj');
    var eventHandler = function(name) {
        return function() {
            getChargeline(arguments[0], 'pro');
        };
    };
    var project_select = new TomSelect("#project",{
        create: true,
        onChange: eventHandler('onChange'),
        sortField: {
            field: "text",
            direction: "asc"
        },
        valueField: 'id',
	    labelField: 'title',
    });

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
            process: '/data/upload/'+multiple,
            revert: '/data/revert/',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
        },
    });

    function getProjectList(selectedValue = null) {
        var program = $("#mrun").val();
        var bpki = $("#bpki").val();
        var faculty = $("#ptj").val();
        var oldProject = '';
        if (program && faculty) {
            const faculty_arr = faculty.split('_');
            const faculty_id = faculty_arr[0];
            $.ajax({
                url: "/ajax/getProjectList/" + program  + "/" + bpki  + "/" + faculty_id,
                type: "GET",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(res) {
                    project_select.clear();
                    project_select.clearOptions();
                    project_select.destroy();
                    optionsData = [];
                    if (res.result.length > 0) {
                        $.each(res.result, function(i, val) {
                            optionsData.push({
                                id: val.id + '_' + val.code + '_' + val.code_2 + '_' + val.f_original_code + '_' + val.bpki_id ,
                                title: val.title
                            });
                            if(selectedValue){
                                var selectedValueArr = selectedValue.split('_');
                                if(selectedValueArr.length != 5)optionsData.push({id: selectedValue ,title: selectedValue});
                            }
                        });
                    }
                    project_select = new TomSelect("#project",{
                        create: true,
                        onChange: eventHandler('onChange'),
                        options: optionsData,
                        searchField: "title",
                        sortField: {
                            field: "text",
                            direction: "asc"
                        },
                        valueField: 'id',
                        labelField: 'title',
                    });
                    project_select.addItem(selectedValue);
                },
            });
        } else {
        }
    }

    function getChargeline(value, type) {
        if(type == 'ptj'){
            data = value.split('_');
            if(data.length > 1){
                ptj = prependCode(data[1], 7);
                $('#cl_ptj').val(ptj);
            }
        }
        else if(type == 'pro'){
            if(value.length > 0){
                data = value.split('_');
                if(data.length == 5){
                    pro = data[1];
                    sub = data[2];
                    fixed_subproject = data[3];
                    $('#cl_pro').val(pro);
                    $('#cl_sub').val(sub);
                    if(fixed_subproject == 'Y'){
                        $('#cl_pro').prop('readonly', true);
                        $('#cl_sub').prop('readonly', true);
                    }
                    else{
                        $('#cl_pro').prop('readonly', true);
                        $('#cl_sub').prop('readonly', true);
                        // $('#cl_sub').prop('readonly', false);
                    }
                }
                else{
                    $('#cl_pro').val('');
                    $('#cl_sub').val('');
                    $('#cl_pro').prop('readonly', true);
                    $('#cl_sub').prop('readonly', true);
                }
            }
            else{
                $('#cl_pro').val('');
                $('#cl_sub').val('');
                $('#cl_pro').prop('readonly', true);
                $('#cl_sub').prop('readonly', true);
            }
            
            
        }
    }

    function prependCode(str,length){
        res = str;
        for (let i = 0; i < length - str.length; i++) {
            res += '0';
        }
        return res;
    }

    $(".input-mask").inputmask(); 
    function manageKpiItem(table, type, that = null, rawData = null, plan_status = null) {
        add_icon = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus-square w-6 h-6 me-1"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><line x1="12" y1="8" x2="12" y2="16"></line><line x1="8" y1="12" x2="16" y2="12"></line></svg>';
        remove_icon = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x-square w-6 h-6 me-1"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><line x1="9" y1="9" x2="15" y2="15"></line><line x1="15" y1="9" x2="9" y2="15"></line></svg>';
        big_add_icon = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus w-6 h-6 me-1"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>';
        if(type == 'add'){
            var rowCount = $('#'+table+' >tbody >tr:not(".grand-total")').length;
            index = rowCount;
            view_only_main_dist = ((table == 'main_dist' || table == 'kpi') && plan_status == 6) || !edit;
            disabled_prop = view_only_main_dist ? 'disabled' : '';
            readonly_prop = view_only_main_dist ? 'readonly' : '';
            d_none_prop = view_only_main_dist ? 'd-none' : '';
            var bil_data = '';
            var amount_data = '';
            var total_data = '';
            var id_input = '<input type="hidden" id="'+table+'_'+index+'_id" name="'+table+'['+index+'][id]" class="'+table+'_id">';
            var item_input = '<input type="hidden" id="'+table+'_'+index+'_item" name="'+table+'['+index+'][item_id]" class="'+table+'_item">';
            var item_name_input = '<input type="hidden" id="'+table+'_'+index+'_item_name" name="'+table+'['+index+'][item_name]" class="'+table+'_item_name">';
            var active_input = '<input type="hidden" id="'+table+'_'+index+'_active" name="'+table+'['+index+'][active]" class="'+table+'_active">';
            var template_btn = '<button type="button" '+disabled_prop+' id="'+table+'_'+index+'_item_elem" class="'+table+'_item_elem btn btn-outline-primary btn-sm w-full" data-bs-toggle="modal" data-bs-target="#kpiModal" onclick="openKpiModal(\''+ table +'\', '+index+')">--Sila pilih--</button>';
            if(rawData){
                if(rawData.id) id_input = '<input type="hidden" id="'+table+'_'+index+'_id" name="'+table+'['+index+'][id]" class="'+table+'_id" value="'+rawData.id+'">';
                if(rawData.item_id) item_input = '<input type="hidden" id="'+table+'_'+index+'_item" name="'+table+'['+index+'][item_id]" class="'+table+'_item" value="'+rawData.item_id+'">';
                if(rawData.item_name){
                    item_name_input = '<input type="hidden" id="'+table+'_'+index+'_item_name" name="'+table+'['+index+'][item_name]" class="'+table+'_item_name" value="'+rawData.item_name+'">';
                    active_input = '<input type="hidden" id="'+table+'_'+index+'_active" name="'+table+'['+index+'][active]" class="'+table+'_active" value="'+rawData.active+'">';
                    let btn_clr = 'btn-primary-soft';
                    if(rawData.item_id){
                        if(rawData.active != 'Y') btn_clr = 'btn-warning-soft';
                    }
                    else btn_clr = 'btn-danger-soft';
                    template_btn = '<button type="button" '+disabled_prop+' id="'+table+'_'+index+'_item_elem" class="'+table+'_item_elem btn '+ btn_clr +' btn-sm w-full" data-bs-toggle="modal" data-bs-target="#kpiModal" onclick="openKpiModal(\''+ table +'\', '+index+', '+JSON.stringify(rawData).replace(/"/g, "'")+')">'+rawData.item_name+'</button>';
                }
                bil_data = typeof rawData.bil !== 'undefined' ? rawData.bil : '';
                amount_data = typeof rawData.amount !== 'undefined' ? rawData.amount : '';
                total_data = typeof rawData.total !== 'undefined' ? rawData.total : '';
            }
            newRowContent = '<tr class="intro-x">'+ id_input + item_input + item_name_input + active_input +
                                '<td class="text-nowrap">'+template_btn+'</td>'+
                                '<td class="text-nowrap"><input name="'+table+'['+index+'][bil]" '+readonly_prop+' value="'+bil_data+'" type="number" min="0" class="form-control '+table+'_bil" onchange="calculate(\''+table+'\')"></td>'+
                                '<td class="text-nowrap"><input name="'+table+'['+index+'][amount]" '+readonly_prop+' value="'+amount_data+'" type="text" class="form-control '+table+'_amount input-mask" onchange="calculate(\''+table+'\')" data-inputmask="\'alias\': \'decimal\', \'groupSeparator\': \',\', \'autoGroup\': true, \'digits\': 2, \'digitsOptional\': false, \'placeholder\': \'0\'"></td>'+
                                '<td class="text-nowrap"><input name="'+table+'['+index+'][total]" value="'+total_data+'" type="text" readonly class="form-control '+table+'_total input-mask" data-inputmask="\'alias\': \'decimal\', \'groupSeparator\': \',\', \'autoGroup\': true, \'digits\': 2, \'digitsOptional\': false, \'placeholder\': \'0\'"></td>'+
                                '<td class="text-nowrap">'+
                                '<div class="d-flex justify-content-center align-items-center">'+
                                '<a class="d-flex align-items-center text-theme-10 '+d_none_prop+'" style="background-color:white " onclick="manageKpiItem(\''+table+'\', \'add\')">'+add_icon+'</a>'+
                                '<a class="d-flex align-items-center text-theme-6 '+d_none_prop+'" style="background-color:white" onclick="manageKpiItem(\''+table+'\', \'remove\',$(this))">'+remove_icon+'</a>'+
                                '</div></td></tr>';
            if(rowCount == 0){
                $('#'+table+' >tfoot >tr').remove();
                newRowContent += '<tr class="grand-total bg-gray-400 border-b-0">'+
                                    '<td class="text-end" colspan="3">JUMLAH KESELURUHAN '+(table == 'mykpi' ? 'PERBELANJAAN' : 'AGIHAN')+'(RM)</td>'+
                                    '<td class="text-end">'+
                                        '<input name="'+table+'_grand_total" type="text" value="" disabled class="form-control '+table+'_grand_total input-mask" data-inputmask="\'alias\': \'decimal\', \'groupSeparator\': \',\', \'autoGroup\': true, \'digits\': 2, \'digitsOptional\': false, \'placeholder\': \'0\'">'+
                                    '</td><td></td></tr>';
                $("#"+table+" tbody").append(newRowContent);            
            } 
            else{
                $("#"+table+" tbody tr:last").before(newRowContent);
            }           
            calculate(table);     
            $(".input-mask").inputmask(); 
        }
        else if(type == 'remove'){
            that.closest('tr').remove();
            var rowCount = $('#'+table+' >tbody >tr:not(".grand-total")').length;
            if(rowCount == 0){
                $("#"+table+" tbody tr").remove(); 
                footerContent = '<tr class="'+table+'-footer-add-button text-center">'+
                                '<td colspan="5">'+
                                    '<button type="button" class="btn btn-outline-primary btn-sm me-1 mb-2" onclick="manageKpiItem(\''+table+'\', \'add\')">'+big_add_icon+' Tambah</button>'+
                                '</td></tr>';
                $('#'+table+' >tfoot').append(footerContent);
            }
            
            $('#'+table+' >tbody >tr:not(".grand-total")').each(function(index) {
                $(this).find('.'+table+'_id').attr('name', table+'['+index+'][id]').attr('id', table+'_'+index+'_id');
                $(this).find('.'+table+'_item').attr('name', table+'['+index+'][item_id]').attr('id', table+'_'+index+'_item');
                $(this).find('.'+table+'_item_name').attr('name', table+'['+index+'][item_name]').attr('id', table+'_'+index+'_item_name');
                $(this).find('.'+table+'_active').attr('name', table+'['+index+'][active]').attr('id', table+'_'+index+'_active');
                $(this).find('.'+table+'_item_elem').attr('id', table+'_'+index+'_item_elem');
                $(this).find('.'+table+'_bil').attr('name', table+'['+index+'][bil]');
                $(this).find('.'+table+'_amount').attr('name', table+'['+index+'][amount]');
                $(this).find('.'+table+'_total').attr('name', table+'['+index+'][total]');
            });-
            calculate(table); 
        }
    }

    function calculate(table) {
        len = $("#"+table+" tbody ."+table+"_item").length;
        grand_total = 0;
        $("#"+table+" tbody ."+table+"_item").each(function(index) {
            var bil = $("#"+table+" tbody ."+table+"_bil:eq("+index+")").val();
            var amount = parseFloat($("#"+table+" tbody ."+table+"_amount:eq("+index+")").val().replaceAll(',',''));
            var total = bil > 0 ? amount*bil : 0;
            $("#"+table+" tbody ."+table+"_total:eq("+index+")").val(total);
            grand_total += total;
        });
        $("#"+table+" tbody ."+table+"_grand_total").val(grand_total);
        if(table == 'main_dist')$("#total_dist, #total_fund").val(grand_total);
        else if(table == 'mykpi'){
            var total_fund = parseFloat($("#total_fund").val().replaceAll(',',''));
            var commitment = parseFloat($("#commitment").val().replaceAll(',','')) || 0;
            grand_total = grand_total || 0;
            var grand_total_percent = total_fund > 0 ? grand_total/total_fund*100 : 0;
            var commitment_percent = total_fund > 0 ? commitment/total_fund*100 : 0;
            $("#total_expenses").val(grand_total);
            if(commitment > total_fund){
                $('#commitment').siblings('.percent').html(commitment_percent.toFixed(2)+' %');
                $('#commitment').siblings('.percent').removeClass('text-theme-9');
                $('#commitment').siblings('.percent').addClass('text-theme-6');
            }
            else{
                $('#commitment').siblings('.percent').html(commitment_percent.toFixed(2)+' %');
                $('#commitment').siblings('.percent').addClass('text-theme-9');
                $('#commitment').siblings('.percent').removeClass('text-theme-6');
            }
            if(grand_total > total_fund){
                $('#total_expenses').siblings('.percent').html(grand_total_percent.toFixed(2)+' %');
                $('#total_expenses').siblings('.percent').removeClass('text-theme-9');
                $('#total_expenses').siblings('.percent').addClass('text-theme-6');
            }
            else{
                $('#total_expenses').siblings('.percent').html(grand_total_percent.toFixed(2)+' %');
                $('#total_expenses').siblings('.percent').addClass('text-theme-9');
                $('#total_expenses').siblings('.percent').removeClass('text-theme-6');
            }
            var balance = total_fund - grand_total - commitment;
            var balance_percent = total_fund > 0 ? balance/total_fund*100 : 0;
            $("#balance").val(balance);
            if(balance >= 0){
                $('#balance').siblings('.percent').html(balance_percent.toFixed(2)+' %');
                $('#balance').siblings('.percent').addClass('text-theme-9');
                $('#balance').siblings('.percent').removeClass('text-theme-6');
                $("#balance").addClass('text-theme-9');
                $("#balance").removeClass('text-theme-6');
            }
            else {
                $('#balance').siblings('.percent').html(balance_percent.toFixed(2)+' %');
                $('#balance').siblings('.percent').removeClass('text-theme-9');
                $('#balance').siblings('.percent').addClass('text-theme-6');
                $("#balance").removeClass('text-theme-9');
                $("#balance").addClass('text-theme-6');
            }
        }
    }

    function deleteExistingFile(that){
        let parent_class = that.parent().prop('class');
        that.parent().remove();
        if($('.'+parent_class).length <= 0)$('.existing-file-container').remove();
    }

    $('form').bind('submit', function () {
        $('#mrun, #bpki, #project, #main_dist select').prop('disabled', false);
    });

    $('.history-justification-wrapper').each(function () {
        const $wrapper = $(this);
        const $text = $wrapper.find('.history-justification-text');
        const $viewMore = $wrapper.find('.history-justification-view-more');

        // Check if text is more than 2 lines
        if ($text[0].scrollHeight > $text[0].clientHeight) {
            $viewMore.show();
        } else {
            $viewMore.hide();
        }
    });
</script>
@endpush