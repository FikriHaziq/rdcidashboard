@component("layouts.app")
@slot("module") Dana RU @endslot
@slot("submodule") Cadangan Agihan @endslot
@push('custom-css')
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
<link href="{{ asset('theme/css/dru-dashboard.css') }}?v=22" rel="stylesheet" />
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
@php
    $ddMode = $view_mode ? 'Papar' : ($plan_form ? 'Kemaskini' : 'Tambah');
    $ddSubtitle = $view_mode
        ? 'Paparan maklumat cadangan agihan ini (baca sahaja).'
        : ($plan_form ? 'Kemas kini maklumat program, pegawai dan peruntukan bagi cadangan agihan ini.' : 'Isi maklumat program, pegawai dan peruntukan bagi cadangan agihan baharu.');
@endphp
<div class="dru-dash dd-borang @if($view_mode) dd-borang--view @endif">
@include('dana-ru.dashboard.partials.header', [
    'eyebrow' => 'Dana RU · Cadangan Agihan' . (($plan->type ?? 0) == 3 ? ' · Agihan Semula' : ''),
    'title' => 'Borang Cadangan Agihan ' . $year . ' · ' . $ddMode,
    'subtitle' => $ddSubtitle,
    'filter' => false,
    'below' => 'dana-ru.cadangan-agihan.partials.borang-back',
])
<p class="dd-req-legend intro-y"><span class="dd-req" aria-hidden="true">*</span> Wajib diisi</p>
<form id="form_1" action="{{ route('dana-ru.cadangan-agihan.store', $year) }}" method="post">
@csrf
    {{-- 1. Program --}}
    <section class="dd-fcard intro-y">
        <header class="dd-fcard-head">
            <span class="dd-fcard-num">1</span>
            <div>
                <h3 class="dd-fcard-title">Maklumat Program</h3>
                <p class="dd-fcard-sub">Program utama dan skop perbelanjaan bagi agihan ini.</p>
            </div>
        </header>
        <div class="dd-fcard-body dd-fgrid">
            <input type="hidden" name="plan_id" value="{{ $plan->id ?? '' }}">
            <input type="hidden" name="plan_form_id" value="{{ $plan_form->id ?? '' }}">
            <input type="hidden" name="total_kpi" id="total_kpi" value="">
            <input type="hidden" name="plan_type" id="plan_type" value="{{ $plan->type }}">
            <input type="hidden" name="fund_balance" id="fund_balance" value="">
            <div class="dd-fld">
                <label for="mrun" class="dd-label">PROGRAM UTAMA <span class="dd-req" aria-hidden="true">*</span></label>
                <select id="mrun" name="mrun" class="form-select @error('mrun') border-theme-6 @enderror" @if(($plan->status ?? 0) == 6 || $view_mode) disabled @endif onchange="getProjectList()">
                    <option value="">--Sila pilih--</option>
                    @foreach (getMrunList() as $mrun)
                        <option value="{{ $mrun->id }}" @if((old('mrun') ?? ($plan_form->mrun ?? '')) == $mrun->id) selected @endif>{{ $mrun->code }} - {{ $mrun->description_1 }}</option>
                    @endforeach
                </select>
                @error('mrun')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
            </div>
            <div class="dd-fld">
                <label for="bpki, #project" class="dd-label">SKOP PERBELANJAAN <span class="dd-req" aria-hidden="true">*</span></label>
                <select id="bpki" name="bpki" class="form-select @error('bpki') border-theme-6 @enderror" @if(($plan->status ?? 0) == 6 || $view_mode) disabled @endif onchange="getProjectList()">
                    <option value="">--Sila pilih--</option>
                    @foreach (getBpkiList() as $bpki)
                        <option value="{{ $bpki->id }}" @if((old('bpki') ?? ($plan_form->bpki ?? '')) == $bpki->id) selected @endif>{{ $bpki->code }} - {{ $bpki->description_1 }}</option>
                    @endforeach
                </select>
                @error('bpki')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
            </div>
        </div>
    </section>

    {{-- 2. Pegawai --}}
    <section class="dd-fcard intro-y">
        <header class="dd-fcard-head">
            <span class="dd-fcard-num">2</span>
            <div>
                <h3 class="dd-fcard-title">Ketua Program &amp; Pegawai</h3>
                <p class="dd-fcard-sub">Maklumat ketua program dan pegawai yang bertanggungjawab.</p>
            </div>
        </header>
        <div class="dd-fcard-body">
            <div class="dd-fld">
                <label for="kp_name" class="dd-label">KETUA PROGRAM <span class="dd-req" aria-hidden="true">*</span></label>
                <div class="input-group mb-2 @error('kp_name') border-theme-6 @enderror">
                    <div class="input-group-text">NAMA</div> <input id="kp_name" name="kp_name" type="text" value="{{ old('kp_name') ?? ($plan_form->pic->name ?? '') }}" class="form-control @error('kp_name') border-theme-6 @enderror" placeholder="NAMA KETUA PROGRAM" aria-describedby="kp_name" @if($view_mode) disabled @endif>
                </div>
                @error('kp_name')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
                <div class="dd-fgrid dd-fgrid--tight">
                    <div>
                        <div class="input-group">
                            <div class="input-group-text">EMEL</div> <input id="kp_email" name="kp_email" type="text" value="{{ old('kp_email') ?? ($plan_form->pic->email ?? '')  }}" class="form-control @error('kp_email') border-theme-6 @enderror" placeholder="EMEL KETUA PROGRAM" aria-describedby="kp_email" @if($view_mode) disabled @endif>
                        </div>
                        @error('kp_email')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <div class="input-group">
                            <div class="input-group-text">IC</div> <input id="kp_ic" name="kp_ic" type="text" value="{{ old('kp_ic')?? ($plan_form->pic->nric ?? '') }}" class="form-control @error('kp_ic') border-theme-6 @enderror" placeholder="NO. IC KETUA PROGRAM" aria-describedby="kp_ic" @if($view_mode) disabled @endif>
                        </div>
                        @error('kp_ic')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
            <div class="dd-fld">
                <label for="horizontal-form-1" class="dd-label">PEGAWAI BERTANGGUNGJAWAB <span class="dd-req" aria-hidden="true">*</span></label>
                <p class="dd-help">Seorang pegawai atau lebih. Gunakan butang tong sampah untuk membuang pegawai tambahan.</p>
                <div class="dd-members">
                    <div id="member_container" class="intro-y d-flex flex-column">
                    </div>
                    <button type="button" onclick="addContent()" class="btn dd-add-btn w-full"><i data-feather="user-plus" class="w-4 h-4 me-2"></i>Tambah Pegawai</button>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. PTJ, Jenis Agihan & Chargeline --}}
    <section class="dd-fcard intro-y">
        <header class="dd-fcard-head">
            <span class="dd-fcard-num">3</span>
            <div>
                <h3 class="dd-fcard-title">PTJ &amp; Jenis Agihan</h3>
                <p class="dd-fcard-sub">PTJ yang bertanggungjawab, jenis agihan dan chargeline.</p>
            </div>
        </header>
        <div class="dd-fcard-body dd-fgrid">
            <div class="dd-fld">
                <label for="ptj" class="dd-label">PTJ PIC <span class="dd-req" aria-hidden="true">*</span></label>
                <select id="ptj" name="ptj" class="form-select @error('ptj') border-theme-6 @enderror" @if($view_mode) disabled @endif onchange="getProjectList()">
                    <option value="">--Sila pilih--</option>
                    @foreach (getFaculty2(true) as $faculty)
                        <option value="{{ $faculty->id }}_{{ $faculty->original_code }}" @if((old('ptj') ?? ($plan_form->ptjInputData ?? '')) == ($faculty->id.'_'.$faculty->original_code)) selected @endif>[{{$faculty->original_code}}] {{ $faculty->parameter_name }} - {{ $faculty->description_1 }}</option>
                    @endforeach
                </select>
                @error('ptj')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
            </div>
            <div class="dd-fld">
                <label for="project" class="dd-label">JENIS AGIHAN <span class="dd-req" aria-hidden="true">*</span></label>
                <select id="project" class="@error('project') border-theme-6 @enderror" name="project" @if($view_mode) disabled @endif placeholder="JENIS AGIHAN" @if(($plan->status ?? 0) == 6) disabled @endif autocomplete="off">
                </select>
                @error('project')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
                <p class="dd-help">Senarai dimuat selepas Program Utama, Skop Perbelanjaan dan PTJ PIC dipilih.</p>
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
                <p class="dd-help">Diisi secara automatik daripada Jenis Agihan.</p>
            </div>
        </div>
    </section>

    {{-- 4. Peruntukan --}}
    <section class="dd-fcard intro-y">
        <header class="dd-fcard-head">
            <span class="dd-fcard-num">4</span>
            <div>
                <h3 class="dd-fcard-title">Peruntukan &amp; KPI</h3>
                <p class="dd-fcard-sub">Asas agihan menentukan peruntukan; jumlah KPI hendaklah sama dengan peruntukan agihan.</p>
            </div>
        </header>
        <div class="dd-fcard-body">
            <div class="dd-fld">
                <label for="main_dist" class="dd-label">ASAS AGIHAN</label>
                <div class="intro-y overflow-x-auto dd-table-wrap">
                    <table id="main_dist" class="table table-bordered">
                        <thead class="table-dark border-b-0">
                            <tr>
                                <th class="text-nowrap w-50">ITEM</th>
                                <th class="text-nowrap">BIL</th>
                                <th class="text-nowrap">AMAUN (RM)</th>
                                <th class="text-nowrap">JUMLAH</th>
                                <th class="text-nowrap">CATATAN</th>
                                <th class="text-nowrap"></th>
                            </tr>
                        </thead>
                        <tbody class="bg-white">
                        </tbody>
                        <tfoot class="bg-white">
                            <tr class="main_dist-footer-add-button intro-x text-center">
                                <td colspan="6">
                                    @if($view_mode)
                                    No record.
                                    @else
                                    <button type="button" class="btn btn-outline-primary btn-sm me-1 mb-2" onclick="manageKpiItem('main_dist', 'add')"><i data-feather="plus" class="w-6 h-6 me-1"></i> Tambah</button>
                                    @endif
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="dd-fld">
                <label for="kpi" class="dd-label">KPI</label>
                <div class="intro-y overflow-x-auto dd-table-wrap">
                    <table id="kpi" class="table table-bordered">
                        <thead class="table-dark border-b-0">
                            <tr>
                                <th class="text-nowrap">ITEM</th>
                                <th class="text-nowrap">BIL</th>
                                <th class="text-nowrap">AMAUN (RM)</th>
                                <th class="text-nowrap">JUMLAH</th>
                                <th class="text-nowrap">CATATAN</th>
                                <th class="text-nowrap"></th>
                            </tr>
                        </thead>
                        <tbody class="bg-white">
                        </tbody>
                        <tfoot class="bg-white">
                            <tr class="kpi-footer-add-button intro-x text-center">
                                <td colspan="6">
                                    @if($view_mode)
                                    No record.
                                    @else
                                    <button type="button" class="btn btn-outline-primary btn-sm me-1 mb-2" onclick="manageKpiItem('kpi', 'add')"><i data-feather="plus" class="w-6 h-6 me-1"></i> Tambah</button>
                                    @endif
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                @error('total_kpi')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
            </div>
            <div class="dd-fld dd-total">
                <label for="total_dist" class="dd-label">PERUNTUKAN AGIHAN <span class="dd-req" aria-hidden="true">*</span></label>
                <div class="input-group">
                    <div class="input-group-text">RM</div> <input id="total_dist" name="total_dist" type="text" class="form-control input-mask" readonly data-inputmask="'alias': 'decimal', 'groupSeparator': ',', 'autoGroup': true, 'digits': 2, 'digitsOptional': false, 'placeholder': '0'">
                    <div class="input-group-text" id="grand_total_balance_check"></div>
                </div>
                @error('total_dist')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
                <p class="dd-help">Dikira daripada jumlah Asas Agihan. Nilai di sebelah kanan ialah baki dana selepas agihan ini.</p>
            </div>
        </div>
    </section>

    {{-- 5. Output, Outcome & Catatan --}}
    <section class="dd-fcard intro-y">
        <header class="dd-fcard-head">
            <span class="dd-fcard-num">5</span>
            <div>
                <h3 class="dd-fcard-title">Output, Outcome &amp; Catatan</h3>
                <p class="dd-fcard-sub">Impak yang dijangka daripada program/projek ini.</p>
            </div>
        </header>
        <div class="dd-fcard-body">
            <div class="dd-fld">
                <label for="output" class="dd-label">OUTPUT/IMPACT PROGRAM/PROJECT <span class="dd-req" aria-hidden="true">*</span></label>
                <textarea class="form-control @error('output') border-theme-6 @enderror" name="output" id="output" cols="30" rows="10" placeholder="OUTPUT/IMPACT PROGRAM/PROJECT" @if($view_mode) disabled @endif>{{ old('output') ?? ($plan_form->output ?? '')  }}</textarea>
                @error('output')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
            </div>
            <div class="dd-fld">
                <label for="outcome" class="dd-label">OUTCOME PROGRAM/PROJECT <span class="dd-req" aria-hidden="true">*</span></label>
                <textarea class="form-control @error('outcome') border-theme-6 @enderror" name="outcome" id="outcome" cols="30" rows="10" placeholder="OUTCOME PROGRAM/PROJECT" @if($view_mode) disabled @endif>{{ old('outcome') ?? ($plan_form->outcome ?? '')  }}</textarea>
                @error('outcome')<div class="text-theme-6 mt-2">{{ $message }}</div>@enderror
            </div>
            <div class="dd-fld">
                <label for="note" class="dd-label">CATATAN</label>
                <textarea class="form-control" name="note" id="note" cols="30" rows="10" placeholder="CATATAN" @if($view_mode) disabled @endif>{{ old('note') ?? ($plan_form->notes ?? '')  }}</textarea>
            </div>
        </div>
    </section>

    @if(!$view_mode && in_array($plan->status, [1,4,5,6]))
    <div class="dd-actionbar">
        <span class="dd-actionbar-hint">Semak maklumat sebelum menghantar.</span>
        <div class="dd-actionbar-btns">
            <a href="{{ route('dana-ru.cadangan-agihan.index', ["year"=>$year,"type"=>getPlanType($plan->type),"plan_id"=>$plan->id]) }}" class="btn btn-light me-3">Batal</a>
            <button type="submit" form="form_1" class="btn btn-primary">Hantar</button>
        </div>
    </div>
    @endif
</form>
</div>

<x-dru.set-kpi />

<div class="d-none">
    <div id="clone_members">
        <div class="member_entry bg-white rounded-2 grid columns-12 gap-5 p-5 mb-5 w-full">
            <div class="g-col-11">
                <input type="hidden" id="pb_id" name="pb_id[]" value="">
                <div class="input-group mb-2">
                    <div class="input-group-text">NAMA</div> <input id="pb_name" name="pb_name[]" type="text" value="" class="form-control" placeholder="NAMA PEGAWAI" aria-describedby="pb_name">
                </div>
                <div class="grid columns-2 gap-3">
                    <div class="g-col-1">
                        <div class="input-group">
                            <div class="input-group-text">EMEL</div> <input id="pb_email" name="pb_email[]" type="text" value="" class="form-control" placeholder="EMEL PEGAWAI" aria-describedby="pb_email">
                        </div>
                    </div>
                    <div class="g-col-1">
                        <div class="input-group">
                            <div class="input-group-text">IC</div> <input id="pb_ic" name="pb_ic[]" type="text" value="" class="form-control" placeholder="NO. IC PEGAWAI" aria-describedby="pb_ic">
                        </div>
                    </div>
                </div>
            </div>
            <div class="g-col-1 my-auto">
                <div id="del_mem_btn" class="del_mem_btn">

                </div>
            </div>
        </div>
    </div>
    <div id="delete_member">
        <button type="button" onclick="removeContent(this)" class="btn btn-outline-danger"><i data-feather="trash" class="w-5 h-5 text-danger"></i></button>
    </div>
</div>
@endslot
@push('custom-js')
<script src="https://code.jquery.com/jquery-3.6.0.js" integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
<script type='text/javascript' src="https://cdnjs.cloudflare.com/ajax/libs/jquery.inputmask/3.3.4/jquery.inputmask.bundle.min.js"></script>
<script>
    var oldInput = {!! json_encode(($plan_form->kpiInputData ?? null) ?? session()->getOldInput()) !!};
    // var oldMembersData = {!! json_encode(($plan_form->members ?? null) ?? session()->getOldInput()) !!};
    var plan_status = {!! ($plan->status ?? 0) !!};
    var plan_type = {!! ($plan->type ?? 0) !!};
    var main_dist = oldInput.main_dist;
    var view_mode = {!! ($view_mode ?? 0) !!};
    var kpi = oldInput.kpi;
    var error_messages = {!! json_encode($errors->messages()) !!};
    var members = manageMembersData();
    var members_count = 0;
    if (typeof main_dist !== 'undefined') {
        main_dist.forEach(function(value, index) {
            manageKpiItem('main_dist', 'add', null, value, plan_status);
        });
    }
    if (typeof kpi !== 'undefined') {
        kpi.forEach(function(value, index) {
            manageKpiItem('kpi', 'add', null, value);
        });
    }

    if(members.length > 0){
        members.forEach(function(value, index) {
            console.log(value['pb_id']);
            addContent(value['pb_name'], value['pb_email'], value['pb_ic'], value['pb_id']);
        })
    }
    else addContent();

    getProjectList('{!! old('project') ?? ($plan_form->projectInputData ?? '') !!}');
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

    function manageMembersData() {
        var members = [];
        var memberOldInput = {!! json_encode(session()->getOldInput()) !!};
        var memberData = {!! json_encode($plan_form->members ?? []) !!};
        var names = memberOldInput.pb_name;
        var ics = memberOldInput.pb_ic;
        var emails = memberOldInput.pb_email;
        if (typeof names !== 'undefined') {
            names.forEach(function(value, index) {
                members.push({
                    pb_name : names[index],
                    pb_ic : ics[index],
                    pb_email : emails[index],
                    pb_id : typeof memberData[index] !== 'undefined' ? memberData[index]['id']: '',
                })
            })
        }
        else {
            if(memberData.length > 0){
                memberData.forEach(function(value, index) {
                    members.push({
                        pb_name : value['name'],
                        pb_ic : value['nric'],
                        pb_email : value['email'],
                        pb_id : value['id'],
                    })
                })
            }
        }
        
        return members;
    }

    function addContent(name = null, email = null, ic = null, id = null) {
        let contentCount = 1;
        let originalContent = $(`#clone_members`).children();
        let newContent = originalContent.clone();
        
        members_count++;
        contentCount = members_count;
        newContent.find("#pb_name").attr("id", `pb_name_${contentCount}`).val(name);
        newContent.find("#pb_email").attr("id", `pb_email_${contentCount}`).val(email);
        newContent.find("#pb_ic").attr("id", `pb_ic_${contentCount}`).val(ic);
        newContent.find("#pb_id").attr("id", `pb_id_${contentCount}`).val(id);
        newContent.find("#del_mem_btn").attr("id", `del_mem_btn_${contentCount}`);
        $(`#member_container`).append(newContent);
        if(contentCount > 1){
            let removeBtnContent = $(`#delete_member`).children();
            $(`#del_mem_btn_${contentCount}`).append(removeBtnContent.clone());
        }
        validateError(`pb_name_${contentCount}`, error_messages['pb_name.'+(contentCount-1)]);
        validateError(`pb_ic_${contentCount}`, error_messages['pb_ic.'+(contentCount-1)]);
        validateError(`pb_email_${contentCount}`, error_messages['pb_email.'+(contentCount-1)]);
    }

    function validateError(id, message){
        if(typeof message !== 'undefined'){
            let elem = $('#'+id);
            elem.addClass('border-theme-6');
            elem.closest(`.input-group`).after('<div class="text-theme-6 mt-2">'+message[0]+'</div>');
        }
    }

    function removeContent(button){
        let container = $(button).closest(`.member_entry`);
        container.remove();
        let contentCount = 1;
        members_count--;
        contentCount = members_count;

        if(contentCount <= 1) $(`.del_mem_btn`).children().remove();

    }

    function getProjectList(selectedValue = null) {
        var program = $("#mrun").val();
        var bpki = $("#bpki").val();
        var faculty = $("#ptj").val();
        var oldProject = '';
        if (program && bpki && faculty) {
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
                    ptj = prependCode(data[3], 7);
                    $('#cl_ptj').val(ptj);
                    $('#cl_pro').val(pro);
                    $('#cl_sub').val(sub);
                    $('#cl_ptj').prop('readonly', true);
                    $('#cl_pro').prop('readonly', true);
                    $('#cl_sub').prop('readonly', true);
                    let formData = new FormData();
                    formData.append("main_fund_id", data[0]);
                    formData.append("ptj_code", data[3]);
                    $.ajax({
                        url: "/ajax/get-balance-by-chargeline/",
                        cache: false,
                        contentType: false,
                        processData: false,
                        data: formData,
                        type: "post",
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(res) {
                            let balance = res.total_allocation - res.total_expenses;
                            // displayChargelineInfo(balance, res.total_allocation, res.total_expenses);
                        },
                        error: function(err) {
                            
                        }
                    });
                }
                else{
                    data = $('#ptj').val().split('_');
                    $('#cl_ptj').val('');
                    if(data.length > 1){
                        ptj = prependCode(data[1], 7);
                        $('#cl_ptj').val(ptj);
                    }
                    $('#cl_pro').val('');
                    $('#cl_sub').val('');
                    $('#cl_ptj').prop('readonly', true);
                    $('#cl_pro').prop('readonly', true);
                    $('#cl_sub').prop('readonly', true);
                }
            }
            else{
                $('#cl_ptj').val('');
                $('#cl_pro').val('');
                $('#cl_sub').val('');
                $('#cl_ptj').prop('readonly', true);
                $('#cl_pro').prop('readonly', true);
                $('#cl_sub').prop('readonly', true);
            }
        }
    }

    function displayChargelineInfo(balance, postfix){
        $('#chargeline_balance'+postfix).html(formatCurrency(balance));
        $('#fund_balance'+postfix).val(balance);
        // if(postfix == "_f"){
        //     $('#chargeline_balance'+postfix).html('( - ' + formatCurrency(balance) + ')');
        // }
        // else{
        //     $('#chargeline_balance'+postfix).html('( + ' + formatCurrency(balance) + ')');
        // }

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
            edit_main_dist = (table == 'main_dist' && plan_status == 6) || view_mode;
            disabled_prop = edit_main_dist ? 'disabled' : '';
            readonly_prop = edit_main_dist ? 'readonly' : '';
            d_none_prop = edit_main_dist ? 'd-none' : '';
            var bil_data = '';
            var amount_data = '';
            var total_data = '';
            var remark_data = '';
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
                remark_data = rawData.remark ? rawData.remark : '';
            }
            newRowContent = '<tr class="intro-x">'+ id_input + item_input + item_name_input + active_input +
                                '<td class="text-nowrap">'+template_btn+'</td>'+
                                '<td class="text-nowrap"><input name="'+table+'['+index+'][bil]" '+readonly_prop+' value="'+bil_data+'" type="number" min="0" class="form-control '+table+'_bil" onchange="calculate(\''+table+'\')"></td>'+
                                '<td class="text-nowrap"><input name="'+table+'['+index+'][amount]" '+readonly_prop+' value="'+amount_data+'" type="text" class="form-control '+table+'_amount input-mask" onchange="calculate(\''+table+'\')" data-inputmask="\'alias\': \'decimal\', \'groupSeparator\': \',\', \'autoGroup\': true, \'digits\': 2, \'digitsOptional\': false, \'placeholder\': \'0\'"></td>'+
                                '<td class="text-nowrap"><input name="'+table+'['+index+'][total]" value="'+total_data+'" type="text" readonly class="form-control '+table+'_total input-mask" data-inputmask="\'alias\': \'decimal\', \'groupSeparator\': \',\', \'autoGroup\': true, \'digits\': 2, \'digitsOptional\': false, \'placeholder\': \'0\'"></td>'+
                                '<td class="text-nowrap"><textarea name="'+table+'['+index+'][remark]" '+readonly_prop+' class="form-control '+table+'_remark" cols="50" placeholder="CATATAN">'+remark_data+'</textarea></td>'+
                                '<td class="text-nowrap">'+
                                '<div class="d-flex justify-content-center align-items-center">'+
                                '<a class="d-flex align-items-center text-theme-10 '+d_none_prop+'" style="background-color:white " onclick="manageKpiItem(\''+table+'\', \'add\')">'+add_icon+'</a>'+
                                '<a class="d-flex align-items-center text-theme-6 '+d_none_prop+'" style="background-color:white" onclick="manageKpiItem(\''+table+'\', \'remove\',$(this))">'+remove_icon+'</a>'+
                                '</div></td></tr>';
            if(rowCount == 0){
                let extra_info = '<td colspan="2"></td>';
                if(table == 'main_dist'){
                    extra_info = '<td><span id="main_kpi_balance_check"></span></td><td></td>'
                }
                else if(table == 'kpi'){
                    extra_info = '<td><span id="kpi_balance_check"></span></td><td></td>'
                }
                $('#'+table+' >tfoot >tr').remove();
                newRowContent += '<tr class="grand-total bg-gray-400 border-b-0">'+
                                    '<td class="text-end" colspan="3">JUMLAH KESELURUHAN (RM)</td>'+
                                    '<td class="text-end">'+
                                        '<input name="'+table+'_grand_total" id="'+table+'_grand_total" type="text" value="" disabled class="form-control '+table+'_grand_total input-mask" data-inputmask="\'alias\': \'decimal\', \'groupSeparator\': \',\', \'autoGroup\': true, \'digits\': 2, \'digitsOptional\': false, \'placeholder\': \'0\'">'+
                                    '</td>'+ extra_info +'</tr>';
                $("#"+table+" tbody").append(newRowContent);            
            } 
            else{
                $("#"+table+" tbody tr:last").before(newRowContent);
            }           
            $(".input-mask").inputmask();        
        }
        else if(type == 'remove'){
            that.closest('tr').remove();
            var rowCount = $('#'+table+' >tbody >tr:not(".grand-total")').length;
            if(rowCount == 0){
                $("#"+table+" tbody tr").remove(); 
                footerContent = '<tr class="'+table+'-footer-add-button text-center">'+
                                '<td colspan="6">'+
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
            });
        }
        calculate(table);     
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
        if(table == 'main_dist')$("#total_dist").val(grand_total);
        mainKpiBalanceCheck();
        kpiBalanceCheck();
    }

    function kpiBalanceCheck() {
        let kpi = $('#kpi_grand_total').val();
        $('#total_kpi').val(kpi);
        let total = ($('#main_dist_grand_total').val() || '').replaceAll(',','');
        if(kpi != undefined){
            kpi = kpi.replaceAll(',','');
            let balance = total-kpi;
            $('#kpi_balance_check').removeClass('text-theme-6 text-theme-9');
            if(balance < 0) {
                $('#kpi_balance_check').html('- RM ' + new Intl.NumberFormat('en-US', { style: 'decimal', minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(Math.abs(balance)  ));
                $('#kpi_balance_check').addClass('text-theme-6');
            }
            else if(balance == 0){
                $('#kpi_balance_check').html('');
            }
            else {
                $('#kpi_balance_check').html('+ RM ' + new Intl.NumberFormat('en-US', { style: 'decimal', minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(Math.abs(balance)  ));
                $('#kpi_balance_check').addClass('text-theme-9');
            }
        }
    }

    function mainKpiBalanceCheck() {
        let main_kpi = ($('#main_dist_grand_total').val() || '').replaceAll(',','');
        let total = {!! $plan->amount - $plan->getTotalAmount($plan_form->id ?? 0) !!};
        if(main_kpi != undefined){
            let balance = total-main_kpi;
            $('#main_kpi_balance_check, #grand_total_balance_check').removeClass('text-theme-6 text-theme-9');
            if(balance < 0) {
                $('#main_kpi_balance_check, #grand_total_balance_check').html('- RM ' + new Intl.NumberFormat('en-US', { style: 'decimal', minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(Math.abs(balance)  ));
                $('#main_kpi_balance_check, #grand_total_balance_check').addClass('text-theme-6');
            }
            else if(balance == 0){
                $('#main_kpi_balance_check').html('');
                $('#grand_total_balance_check').html('+ RM ' + new Intl.NumberFormat('en-US', { style: 'decimal', minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(Math.abs(balance)  ));
                $('#grand_total_balance_check').addClass('text-theme-1');
            }
            else {
                $('#main_kpi_balance_check, #grand_total_balance_check').html('+ RM ' + new Intl.NumberFormat('en-US', { style: 'decimal', minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(Math.abs(balance)  ));
                $('#main_kpi_balance_check, #grand_total_balance_check').addClass('text-theme-9');
            }
        }
    }

    $('form').bind('submit', function () {
        $('#mrun, #bpki, #project, #main_dist select').prop('disabled', false);
    });
</script>
@endpush
@endcomponent