@component("layouts.app")
@slot("module") Masterlist @endslot
@slot("submodule") Allocation @endslot
@include('dana-ru.partials.datatables')
@push('custom-css')
<link href="{{ asset('theme/css/dru-dashboard.css') }}?v=31" rel="stylesheet" />
<link href="https://unpkg.com/filepond/dist/filepond.css" rel="stylesheet">
@endpush
@slot("content")
{{-- Masterlist Allocation. Styled from dru-dashboard.css ("Masterlist", .dd-ml, on top of .dd-pa). Layout, classes and labels only: the upload form (#form, data.store, @csrf,
     #file_upload, hidden module/year, #fileStatus), the Upload button, FilePond, #file-table and its initDruTable, the selectData/deleteData onclicks and #file_{id} ids,
     the year links and every @if/@foreach are unchanged. --}}
<div class="dru-dash dd-pa dd-ml">
@include('dana-ru.dashboard.partials.header', [
    'eyebrow' => 'Dana RU · Masterlist',
    'title' => 'Allocation',
    'subtitle' => 'Muat naik fail masterlist peruntukan, import ke dalam sistem dan semak status data mengikut tahun.',
    'filter' => false,
])
<div class="dd-ml-top">
    <section class="dd-pa-card dd-ml-upload intro-y">
        <header class="dd-pa-card-head">
            <span class="dd-ml-headicon" aria-hidden="true"><i data-feather="upload-cloud" class="w-5 h-5"></i></span>
            <div class="dd-pa-card-title">
                <h2>Upload Masterlist</h2>
                <p>Pilih fail, tekan Upload, kemudian Import Now pada senarai fail.</p>
            </div>
        </header>
        <div class="dd-ml-upload-body">
            <form action="{{ route('data.store') }}" method="post" id="form">
                @csrf
                <div class="dd-ml-drop">
                    <input class="filepond" name="file_upload" id="file_upload" type="file" />
                </div>
                <input type="hidden" name="module" value="allocation">
                <input type="hidden" name="year" value="{{ date('Y') }}">
                <div class="dd-ml-filestatus" id="fileStatus" style="display: none">
                    <div class="dd-ml-filestatus-box">
                        <i data-feather="check-circle" class="w-4 h-4" aria-hidden="true"></i>
                        <p>File Format is OK. </p>
                    </div>
                </div>
            </form>
            <div class="dd-ml-upload-foot">
                <button type="submit" form="form" class="btn btn-primary dd-ml-uploadbtn"><i data-feather="upload" class="w-4 h-4 me-2" aria-hidden="true"></i>Upload</button>
            </div>
        </div>
    </section>

    <x-dru.dash-card class="dd-results dd-ml-files intro-y" title="Fail Masterlist" subtitle="Fail yang telah dimuat naik. Import Now menggantikan data masterlist sebelumnya.">
        <div class="dd-results-wrap" id="hoverable-table">
            <table class="table table-hover compact w-full dd-ml-filetable" id="file-table">
                <thead>
                    <tr>
                        <th class="whitespace-nowrap">#</th>
                        <th class="whitespace-nowrap">FileName</th>
                        <th class="whitespace-nowrap">Uploaded At</th>
                        <th class="whitespace-nowrap">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($files as $file)
                    <tr>
                        <td class="dd-pa-no">{{ $loop->iteration }}</td>
                        <td class="dd-ml-filename">{{ $file->filename }}</td>
                        <td class="dd-pa-mono whitespace-nowrap">{{ date('d/m/Y h:i:s A', strtotime($file->created_at)) }}</td>
                        <td>
                            <div class="dd-ml-actions">
                                @if($file->status == 'selected')
                                <a class="dd-pill dd-pill--ok dd-ml-imported" id="file_{{$file->id}}">Imported</a>
                                @else
                                <a onclick="selectData({{$file->id}})" class="dd-pa-bulk dd-pa-bulk--primary dd-ml-import tooltip" id="file_{{$file->id}}" role="button" title="Import data fail ini ke dalam sistem">Import Now</a>
                                @endif
                                <a onclick="deleteData({{$file->id}})" class="dd-pa-icon dd-ml-del tooltip" role="button" title="Padam fail" aria-label="Padam fail">
                                    <i data-feather="trash" class="w-4 h-4"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach

                </tbody>
            </table>
        </div>
    </x-dru.dash-card>
</div>

<section class="dd-pa-card dd-ml-years-card intro-y">
    <header class="dd-pa-card-head">
        <span class="dd-ml-headicon" aria-hidden="true"><i data-feather="calendar" class="w-5 h-5"></i></span>
        <div class="dd-pa-card-title">
            <h2>Migration Data</h2>
            <p>Status pemprosesan data mengikut tahun. Klik tahun untuk lihat dan proses datanya.</p>
        </div>
        <ul class="dd-ml-legend" aria-label="Petunjuk">
            <li><i data-feather="archive" class="w-4 h-4" aria-hidden="true"></i> Tabung Induk</li>
            <li><i data-feather="briefcase" class="w-4 h-4" aria-hidden="true"></i> Tabung Agihan</li>
            <li><span class="dd-ml-dot dd-ml-dot--ok" aria-hidden="true"></span> Telah diproses</li>
            <li><span class="dd-ml-dot dd-ml-dot--bad" aria-hidden="true"></span> Belum diproses</li>
        </ul>
    </header>
    <div class="dd-ml-years">
            @foreach ($migration_years as $migration_year)
            <div class="dd-ml-yearcell">
                @if ($migration_year->allocation_main_fund_status && $migration_year->allocation_dist_fund_status)
                <a href="{{ route('dana-ru.masterlist.allocation.year', $migration_year->year) }}" class="dd-ml-tile dd-ml-tile--ok btn-success-soft">
                    <div class="dd-ml-tile-text">
                        <div class="dd-ml-tile-year">{{ $migration_year->year }}</div>
                        <span class="dd-ml-tile-state">Lengkap</span>
                    </div>
                    <div class="dd-ml-fund @if($migration_year->allocation_main_fund_status) text-theme-9 @else text-theme-6 @endif tooltip" title="Tabung Induk"><i data-feather="archive" class="w-4 h-4"></i></div>
                    <div class="dd-ml-fund @if($migration_year->allocation_dist_fund_status) text-theme-9 @else text-theme-6 @endif tooltip" title="Tabung Agihan"><i data-feather="briefcase" class="w-4 h-4"></i></div>
                </a>
                @elseif (!$migration_year->allocation_main_fund_status || !$migration_year->allocation_dist_fund_status)
                <a href="{{ route('dana-ru.masterlist.allocation.year', $migration_year->year) }}" class="dd-ml-tile dd-ml-tile--warn btn-warning-soft">
                    <div class="dd-ml-tile-text">
                        <div class="dd-ml-tile-year">{{ $migration_year->year }}</div>
                        <span class="dd-ml-tile-state">Belum lengkap</span>
                    </div>
                    <div class="dd-ml-fund @if($migration_year->allocation_main_fund_status) text-theme-9 @else text-theme-6 @endif tooltip" title="Tabung Induk"><i data-feather="archive" class="w-4 h-4"></i></div>
                    <div class="dd-ml-fund @if($migration_year->allocation_dist_fund_status) text-theme-9 @else text-theme-6 @endif tooltip" title="Tabung Agihan"><i data-feather="briefcase" class="w-4 h-4"></i></div>
                </a>
                @else
                <a href="{{ route('dana-ru.masterlist.allocation.year', $migration_year->year) }}" class="dd-ml-tile dd-ml-tile--none">
                    <div class="dd-ml-tile-text">
                        <div class="dd-ml-tile-year">{{ $migration_year->year }}</div>
                        <span class="dd-ml-tile-state">Tiada data</span>
                    </div>
                    <div class="dd-ml-fund @if($migration_year->allocation_main_fund_status) text-theme-9 @else text-theme-6 @endif tooltip" title="Tabung Induk"><i data-feather="archive" class="w-4 h-4"></i></div>
                    <div class="dd-ml-fund @if($migration_year->allocation_dist_fund_status) text-theme-9 @else text-theme-6 @endif tooltip" title="Tabung Agihan"><i data-feather="briefcase" class="w-4 h-4"></i></div>
                </a>
                @endif
            </div>
            @endforeach
    </div>
</section>
</div>
@endslot
@push('custom-js')
<script src="https://unpkg.com/filepond/dist/filepond.js"></script>
<script src="https://unpkg.com/filepond-plugin-file-validate-size/dist/filepond-plugin-file-validate-size.js"></script>
<script>
    // Get a reference to the file input element
    const inputElement = document.querySelector('input[id="file_upload"]');

    // Create a FilePond instance
    const options = {
        labelIdle: `Drag & Drop masterlist or <span class="filepond--label-action">Browse</span>`,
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
            // process: {
            //     url: './process',
            //     method: 'POST',
            //     headers: {
            //         'x-customheader': 'Hello World',
            //     },
            //     withCredentials: false,
            //     onload: (response) => response.key,
            //     onerror: (response) => response.data,
            //     ondata: (formData) => {
            //         formData.append('Hello', 'World');
            //         return formData;
            //     },
            // },
            // revert: './revert',
            // restore: './restore/',
            // load: './load/',
            // fetch: './fetch/',
        },
    });

    function selectData(id) {
        swal({
            title: 'Are you sure to import?',
            text: "Old data from previous masterlist will be replaced.",
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, import it!'
            }).then((result) => {
                if (result.value) {
                    window.location.href = window.location.origin + '/dana-ru/masterlist/allocation/import/' + id;
                    swal({
                        title: 'Importing',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        allowEnterKey: false,
                    });
                    swal.showLoading();
                }
        })
    }

    function deleteData(id) {
        swal({
            title: 'Are you sure to delete?',
            text: "Old data from this masterlist will be removed.",
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.value) {
                    window.location.href = window.location.origin + '/dana-ru/masterlist/allocation/delete/' + id;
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

    initDruTable('#file-table');

    function checkFile() {
        $('#fileStatus').show();
    }
</script>
@endpush
@endcomponent