@component("layouts.app")
@slot("module") Dana RU @endslot
@slot("submodule") Borang Agihan Perbelanjaan @endslot
@push('custom-css')
<link href="{{ asset('theme/css/dru-dashboard.css') }}?v=27" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
<link href="https://unpkg.com/filepond/dist/filepond.css" rel="stylesheet">
<link href="{{ asset('theme/css/borang-agihan.css') }}" rel="stylesheet">

@endpush
@slot('content')
{{-- Borang Agihan (senarai-agihan/form). Styled from dru-dashboard.css ("Senarai Agihan", .dd-sa). Layout, classes and labels only: the Lampiran A link moved
     from x-title into the header; tabs, panes, x-dru.pic-form, the timeline links and the .js-view-log buttons (data-log-url/data-row-no) are unchanged. --}}
<div class="dru-dash dd-sa dd-sa-formpage">
@include('dana-ru.dashboard.partials.header', [
    'eyebrow' => 'Dana RU · Senarai Agihan',
    'title' => 'Borang Agihan ' . $year,
    'subtitle' => 'Laporan perbelanjaan dan pencapaian KPI agihan, serta timeline semakan.',
    'filter' => false,
    'below' => 'dana-ru.senarai-agihan.partials.form-actions',
])
<div class="dd-sa-tabcard intro-y">
        <x-dru.tab :tab="$tab" />
</div>
        <div class="tab-content dd-sa-panes" id="pills-tabContent">
            <div class="tab-pane fade @if(in_array($tab, [null,'list'])) show active @endif" id="list" role="tabpanel" aria-labelledby="list-tab">
                <x-dru.pic-form :year="$year" :plan="$plan" :planform="$plan_form" :histories="$expenses_record_histories" :edit="$edit" />
            </div>
            <div class="tab-pane fade @if(in_array($tab, ['timeline'])) show active @endif" id="timeline" role="tabpanel" aria-labelledby="timeline-tab">
                <section class="dd-fcard dd-sa-card">
                <header class="dd-fcard-head">
                    <span class="dd-fcard-num"><i data-feather="git-commit" class="w-4 h-4"></i></span>
                    <div>
                        <h3 class="dd-fcard-title">Timeline</h3>
                        <p class="dd-fcard-sub">Sejarah penghantaran dan semakan borang ini.</p>
                    </div>
                </header>
                <div class="dd-fcard-body">
                <div class="dd-pa-tablewrap">
                    <table class="table dd-pa-table">
                        <thead>
                            <tr>
                                <th class="text-nowrap">NO.</th>
                                <th class="text-nowrap">STATUS</th>
                                <th class="text-nowrap">SUPPORTING DOCUMENT</th>
                                <th class="text-nowrap">CATATAN</th>
                                <th class="text-nowrap">DISAHKAN OLEH</th>
                                <th class="text-nowrap">TARIKH</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($plan_form->pic_logs as $i=>$log)
                            <tr>
                                <td class="text-nowrap dd-pa-no">{{ $i+1 }}</td>
                                <td class="text-nowrap"><span class="dd-sa-status">{{ strtoupper($log->getStatus->description ?? $log->getStatus->name) }}</span></td>
                                <td class="text-nowrap dd-sa-files">
                                    @foreach ($log->files as $file)
                                        <a href="{{ route('dana-ru.cadangan-agihan.file.download', $file->id) }}" class="dd-sa-filelink"><i data-feather="paperclip" class="w-3 h-3"></i> {{ $file->filename }}</a>
                                    @endforeach
                                </td>
                                <td class="text-nowrap">{{ $log->comment }}</td>
                                <td class="text-nowrap">{{ strtoupper($log->user->name) }}</td>
                                <td class="text-nowrap"><div class="dd-sa-when"><span class="dd-pa-mono">{{ date($log->created_at) }}</span> <button type="button" class="btn dd-sa-logbtn js-view-log" data-log-url="{{ route('dana-ru.log.show', $log->id, false) }}" data-row-no="{{ $i+1 }}" aria-haspopup="dialog" aria-controls="viewLogModal"><i data-feather="eye" class="w-4 h-4 me-1"></i> View Log</button></div></td>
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
                </section>
            </div>
        </div>
</div>

@include('dana-ru.partials.view-log-modal')
@endslot
@push('custom-js')
@endpush
@endcomponent