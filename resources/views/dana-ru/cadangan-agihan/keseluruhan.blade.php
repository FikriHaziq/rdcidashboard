@component("layouts.app")
@slot("module") Dana RU @endslot
@slot("submodule") Cadangan Agihan @endslot
@push('custom-css')
<link href="https://unpkg.com/filepond/dist/filepond.css" rel="stylesheet">
<link href="{{ asset('theme/css/dru-dashboard.css') }}?v=18" rel="stylesheet" />
<style>
    td.highlight {
        background-color: whitesmoke !important;
    }
</style>
@endpush
@slot('content')
<div class="dru-dash dd-ca dd-kes">
@include('dana-ru.dashboard.partials.header', [
    'eyebrow' => 'Dana RU · Cadangan Agihan',
    'title' => 'Borang Cadangan Agihan ' . $year,
    'subtitle' => 'Keseluruhan: every allocation, re-allocation and transfer for the year, grouped by plan.',
    'filter' => 'dana-ru.cadangan-agihan.partials.year-switch',
])
@if (count($plans) > 0)<div class="dd-planbar intro-y"><x-dru.plan :year="$year" :plans="$plans" :type="$request->type" /></div>@endif
<div class="grid columns-12 gap-6">
    <div class="g-col-12">
        <div class="grid columns-12 gap-6 dd-ca-grid">
            @if (count($plans) == 0)
            <div class="g-col-12 dd-empty intro-y">
                <div class="dd-empty-text">
                    <span class="dd-empty-icon" aria-hidden="true"><i data-feather="inbox" class="w-6 h-6"></i></span>
                    <h3>No allocation plan for {{ $year }} yet</h3>
                    <p>Enter the fund received (Dana Diterima) to start the Cadangan Agihan for this year.</p>
                </div>
                <div class="grid columns-12 gap-6">
                    <x-dru.setFund :year="$year" />
                </div>
            </div>
            @else
            <x-dru.infography :year="$year" :plan="$plans" :type="$request->type" page="summary" />
            <div class="g-col-12 box dd-tabs-card">
                <div class="d-flex p-5 align-item-center border-bottom border-gray-200 dark-border-dark-5 dd-tabs-bar">
                    <ul class="nav nav-pills dd-segment w-full w-lg-1/2  bg-theme-8 bg-opacity-50 dark-bg-dark-2 rounded-2 p-1" id="pills-tab" role="tablist">
                        <li class="nav-item flex-1" role="presentation">
                            <button class="nav-link w-full py-1.5 px-2 active" id="list-tab" data-bs-toggle="pill" data-bs-target="#list" type="button" role="tab" aria-controls="list" aria-selected="true">Senarai Cadangan Agihan</button>
                        </li>
                        @if(count($agihan_semula_lists) > 0)
                        <li class="nav-item flex-1" role="presentation">
                            <button class="nav-link w-full py-1.5 px-2" id="agihan-semula-tab" data-bs-toggle="pill" data-bs-target="#agihan-semula" type="button" role="tab" aria-controls="agihan-semula" aria-selected="true">Senarai Cadangan Agihan Semula</button>
                        </li>
                        @endif
                        @if(count($pindahan_lists) > 0)
                        <li class="nav-item flex-1" role="presentation">
                            <button class="nav-link w-full py-1.5 px-2" id="pindahan-tab" data-bs-toggle="pill" data-bs-target="#pindahanList" type="button" role="tab" aria-controls="pindahan" aria-selected="true">Senarai Pindahan</button>
                        </li>
                        @endif
                    </ul>
                </div>
                <div class="tab-content" id="pills-tabContent">
                    <div class="p-5 tab-pane fade show active" id="list" role="tabpanel" aria-labelledby="list-tab">
                        <div class="intro-y d-block d-sm-flex align-items-center h-10">
                            <h2 class="fs-lg fw-medium truncate me-5">
                                Cadangan Agihan
                            </h2>
                        </div>
                        @if (count($cadangan_lists) > 0)
                        <p class="dd-grand-note mt-4 mb-0 fw-medium">Jumlah keseluruhan ({{ count($cadangan_lists) }} senarai): RM {{ number_format(collect($cadangan_lists)->sum('total'), 2, '.', ',') }}</p>
                        @endif
                        <div class="intro-y overflow-x-auto mt-8 mt-sm-0">
                            <table class="table table-bordered mt-6 ">
                                <thead class="table-dark border-b-0">
                                    <tr>
                                        <th class="text-nowrap">No.</th>
                                        <th class="text-nowrap">MRUN</th>
                                        <th class="text-nowrap">BPKI</th>
                                        <th class="text-nowrap">KETUA PROGRAM</th>
                                        <th class="text-nowrap">PEGAWAI BERTANGGUNGJAWAB</th>
                                        <th class="text-nowrap">PTJ PIC</th>
                                        <th class="text-nowrap">JENIS AGIHAN</th>
                                        <th class="text-nowrap">CHARGELINE</th>
                                        <th class="text-nowrap">KPI {{ $year }}</th>
                                        <th class="text-nowrap">PERUNTUKAN AGIHAN {{ $year }}</th>
                                        <th class="text-nowrap">CATATAN</th>
                                    </tr>
                                </thead>
                                @forelse ($cadangan_lists as $group)
                                    @include('dana-ru.cadangan-agihan.partials.keseluruhan-cadangan-group', ['group' => $group])
                                @empty
                                <tbody class="bg-white">
                                    <tr class="intro-x bg-gray-300">
                                        <td class="text-center" colspan="11">Tiada rekod.</td>
                                    </tr>
                                </tbody>
                                @endforelse
                                @if (count($cadangan_lists) > 0)
                                <tbody class="">
                                    <tr class="table-dark">
                                        <td colspan="9" class="text-end fw-bold text-nowrap">JUMLAH KESELURUHAN</td>
                                        <td class="text-end fw-bold text-nowrap">RM {{ number_format(collect($cadangan_lists)->sum('total'), 2, '.', ',') }}</td>
                                        <td></td>
                                    </tr>
                                </tbody>
                                @endif
                            </table>
                        </div>
                    </div>
                    @if(count($agihan_semula_lists) > 0)
                    <div class="p-5 tab-pane fade show" id="agihan-semula" role="tabpanel" aria-labelledby="agihan-semula-tab">
                        <div class="intro-y d-block d-sm-flex align-items-center h-10">
                            <h2 class="fs-lg fw-medium truncate me-5">
                                Cadangan Agihan Semula
                            </h2>
                            <div class="d-flex align-items-center ms-sm-auto mt-3 mt-sm-0">
                                <div class="input-group me-2 me-sm-2">
                                    <label for="agihan_semula_list" class="input-group-text bg-theme-1 text-white mb-0">SENARAI AGIHAN</label>
                                    <select id="agihan_semula_list" class="form-select bg-white" onchange="changeAgihanSemula($(this).val())">
                                        <option value="all">Semua ({{ count($agihan_semula_lists) }} senarai)</option>
                                        @foreach ($agihan_semula_lists as $key => $list)
                                            <option value="{{ $list->plan_id }}" @if($loop->last) selected @endif>{{ $list->label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <p class="dd-grand-note mt-4 mb-0 fw-medium as-list-grand d-none">Jumlah keseluruhan ({{ count($agihan_semula_lists) }} senarai): RM {{ number_format(collect($agihan_semula_lists)->sum('total'), 2, '.', ',') }}</p>
                        <div class="intro-y overflow-x-auto mt-8 mt-sm-0">
                            <table class="table table-bordered mt-6 ">
                                <thead class="table-dark border-b-0">
                                    <tr>
                                        <th class="text-nowrap">No.</th>
                                        <th class="text-nowrap">MRUN</th>
                                        <th class="text-nowrap">BPKI</th>
                                        <th class="text-nowrap">KETUA PROGRAM</th>
                                        <th class="text-nowrap">PEGAWAI BERTANGGUNGJAWAB</th>
                                        <th class="text-nowrap">PTJ PIC</th>
                                        <th class="text-nowrap">JENIS AGIHAN</th>
                                        <th class="text-nowrap">CHARGELINE</th>
                                        <th class="text-nowrap">KPI {{ $year }}</th>
                                        <th class="text-nowrap">PERUNTUKAN AGIHAN {{ $year }}</th>
                                        <th class="text-nowrap">CATATAN</th>
                                    </tr>
                                </thead>
                                @foreach ($agihan_semula_lists as $group)
                                    @include('dana-ru.cadangan-agihan.partials.keseluruhan-cadangan-group', ['group' => $group, 'groupId' => 'as_list_'.$group->plan_id, 'groupClass' => 'as-list-body d-none'])
                                @endforeach
                                <tbody class="as-list-grand d-none">
                                    <tr class="table-dark">
                                        <td colspan="9" class="text-end fw-bold text-nowrap">JUMLAH KESELURUHAN</td>
                                        <td class="text-end fw-bold text-nowrap">RM {{ number_format(collect($agihan_semula_lists)->sum('total'), 2, '.', ',') }}</td>
                                        <td></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif
                    @if(count($pindahan_lists) > 0)
                    <div class="p-5 tab-pane fade show" id="pindahanList" role="tabpanel" aria-labelledby="pindahan-tab">
                        <div class="intro-y d-block d-sm-flex align-items-center h-10">
                            <h2 class="fs-lg fw-medium truncate me-5">
                                Pindahan
                            </h2>
                            <div class="d-flex align-items-center ms-sm-auto mt-3 mt-sm-0">
                                <div class="input-group me-2 me-sm-2">
                                    <label for="pindahan_list" class="input-group-text bg-theme-1 text-white mb-0">SENARAI PINDAHAN</label>
                                    <select id="pindahan_list" class="form-select bg-white" onchange="changePindahan($(this).val())">
                                        <option value="all">Semua ({{ count($pindahan_lists) }} senarai)</option>
                                        @foreach ($pindahan_lists as $key => $list)
                                            <option value="{{ $list->plan_id }}" @if($loop->last) selected @endif>{{ $list->label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <p class="dd-grand-note mt-4 mb-0 fw-medium p-list-grand d-none">Jumlah keseluruhan ({{ count($pindahan_lists) }} senarai): RM {{ number_format(collect($pindahan_lists)->sum('total'), 2, '.', ',') }}</p>
                        <div class="intro-y overflow-x-auto mt-8 mt-sm-0">
                            <table class="table table-bordered mt-6 ">
                                <thead class="table-dark border-b-0">
                                    <tr>
                                        <th class="text-nowrap">No.</th>
                                        <th class="text-nowrap">PTJ (FROM)</th>
                                        <th class="text-nowrap">JENIS AGIHAN (FROM)</th>
                                        <th class="text-nowrap">CHARGELINE (FROM)</th>
                                        <th class="text-nowrap">PTJ (TO)</th>
                                        <th class="text-nowrap">JENIS AGIHAN (TO)</th>
                                        <th class="text-nowrap">CHARGELINE (TO)</th>
                                        <th class="text-nowrap">PERUNTUKAN AGIHAN {{ $year }}</th>
                                        <th class="text-nowrap">CATATAN</th>
                                    </tr>
                                </thead>
                                @foreach ($pindahan_lists as $group)
                                    @include('dana-ru.cadangan-agihan.partials.keseluruhan-pindahan-group', ['group' => $group, 'groupId' => 'p_list_'.$group->plan_id, 'groupClass' => 'p-list-body d-none'])
                                @endforeach
                                <tbody class="p-list-grand d-none">
                                    <tr class="table-dark">
                                        <td colspan="7" class="text-end fw-bold text-nowrap">JUMLAH KESELURUHAN</td>
                                        <td class="text-end fw-bold text-nowrap">RM {{ number_format(collect($pindahan_lists)->sum('total'), 2, '.', ',') }}</td>
                                        <td></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endif
            
            <!-- END: Weekly Top Products -->
        </div>
    </div>
</div>
</div>

@endslot
@push('custom-js')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script type='text/javascript' src="https://cdnjs.cloudflare.com/ajax/libs/jquery.inputmask/5.0.9/jquery.inputmask.min.js"></script>
{{-- <script type='text/javascript' src="https://rawgit.com/RobinHerbots/jquery.inputmask/3.x/dist/jquery.inputmask.bundle.js"></script> --}}
<script src="https://unpkg.com/filepond/dist/filepond.js"></script>
<script src="https://unpkg.com/filepond-plugin-file-validate-size/dist/filepond-plugin-file-validate-size.js"></script>
<script>
    $(".input-mask").inputmask(); 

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
            url: '/data/upload',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        },
    });
    
    function deleteData(id) {
        swal({
            title: 'Are you sure to delete?',
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.value) {
                    window.location.href = window.location.origin + '/dana-ru/cadangan-agihan/delete-plan/' + id;
                    swal({
                        title: 'Deleting',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        allowEnterKey: false,
                    });
                    swal.showLoading();
                }
        })
    }

    $('#agihan_semula_list').trigger('change');
    $('#pindahan_list').trigger('change');

    // "all" shows every plan with its subtotal plus the grand total; otherwise only the chosen plan.
    function showPlanGroup(bodyClass, idPrefix, grandClass, plan_id) {
        var all = plan_id === 'all';
        $("." + bodyClass).toggleClass('d-none', !all);
        $("." + grandClass).toggleClass('d-none', !all);
        if (!all) $("#" + idPrefix + plan_id).removeClass('d-none');
    }

    function changeAgihanSemula(plan_id) {
        showPlanGroup('as-list-body', 'as_list_', 'as-list-grand', plan_id);
    }

    function changePindahan(plan_id) {
        showPlanGroup('p-list-body', 'p_list_', 'p-list-grand', plan_id);
    }
</script>   
@endpush
@endcomponent