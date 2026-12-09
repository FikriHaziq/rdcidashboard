@component("layouts.app")
@slot("module") Dana RU @endslot
@slot("submodule") Borang Agihan Perbelanjaan @endslot
@push('custom-css')
<link href="{{ asset('theme/css/dru-dashboard.css') }}?v=29" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
<link href="https://unpkg.com/filepond/dist/filepond.css" rel="stylesheet">
<link href="{{ asset('theme/css/borang-agihan.css') }}" rel="stylesheet">
@endpush
@slot('content')
{{-- Perincian Perbelanjaan (program detail). Styled from dru-dashboard.css (.dd-pp + the Senarai Agihan .dd-sa form-page classes). Layout, classes and labels only:
     the Lampiran A link moved from x-title into the header (same URL, new tab; the old page had no back link, so none is added); tabs, x-dru.pic-form,
     #verification-form (action, file_upload, hidden year, #status, comment, the Submit button's form attribute), the timeline links and .js-view-log buttons are unchanged. --}}
<div class="dru-dash dd-sa dd-sa-formpage dd-pp dd-pp-show">
@include('dana-ru.dashboard.partials.header', [
    'eyebrow' => 'Dana RU · Perincian Perbelanjaan',
    'title' => 'Borang Agihan ' . $year,
    'subtitle' => 'Laporan perbelanjaan program, pengesahan laporan dan timeline semakan.',
    'filter' => false,
    'below' => 'dana-ru.senarai-agihan.partials.form-actions',
])
<div class="dd-sa-tabcard intro-y">
        <x-dru.tab :tab="$tab" :verificationtab="in_array($plan_form->pic_submission_status, [8,9])" :verificationlabel="$plan_form->pic_status->next_level_desc ?? null"/>
</div>
        <div class="tab-content dd-sa-panes" id="pills-tabContent">
            <div class="tab-pane fade @if(in_array($tab, [null,'list'])) show active @endif" id="list" role="tabpanel" aria-labelledby="list-tab">
                <x-dru.pic-form :year="$year" :plan="$plan" :planform="$plan_form" :histories="$expenses_record_histories" :edit="$edit" />
            </div>
            @if (in_array($plan_form->pic_submission_status, [8,9]))
            <div class="tab-pane fade @if(in_array($tab, ['verification'])) show active @endif" id="verification" role="tabpanel" aria-labelledby="verification-tab">
                <section class="dd-fcard dd-sa-card dd-pp-verify">
                    <header class="dd-fcard-head">
                        <span class="dd-fcard-num"><i data-feather="check-square" class="w-4 h-4"></i></span>
                        <div>
                            <h3 class="dd-fcard-title">Pengesahan Laporan</h3>
                            <p class="dd-fcard-sub">Pilih status, lampirkan dokumen sokongan jika ada dan tulis catatan.</p>
                        </div>
                    </header>
                    <form action="{{ route('dana-ru.kewangan.perbelanjaan.program.verification.post', $plan_form->id) }}" method="post" id="verification-form">
                        @csrf
                        <div class="dd-fcard-body">
                        <div class="dd-fld">
                            <label for="vertical-form-1" class="dd-label">Supporting Document</label>
                            <input class="filepond" name="file_upload" id="file_upload" type="file" />
                            @error('file_upload')<div class="text-theme-6 mt-2 status-error">{{ $message }}</div>@enderror
                        </div>
                        <input type="hidden" name="year" value="{{ $plan->year }}">
                        <div class="dd-fld">
                            <label for="status" class="dd-label">Status <span class="dd-req">*</span></label>
                            <select id="status" name="status" class="form-select dd-pp-status-select @error('status') border-theme-6 @enderror">
                                <option value="" selected>--Sila pilih--</option>
                                @foreach (getStatusOptions($plan_form->pic_submission_status) as $status)
                                <option value="{{ $status->id }}" @if(old('status') == $status->id) selected @endif>{{ $status->name }}</option>
                                @endforeach
                            </select>
                            @error('status')<div class="text-theme-6 mt-2 status-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="dd-fld">
                            <label for="comment" class="dd-label">Catatan</label>
                            <textarea class="form-control" name="comment" id="" rows="10" placeholder="Catatan..."></textarea>
                        </div>
                        </div>
                    </form>
                </section>
                <div class="dd-actionbar dd-pp-verifybar">
                    <span class="dd-actionbar-hint">Semak borang dan pilih status sebelum Submit.</span>
                    <div class="dd-actionbar-btns">
                        <button type="submit" form="verification-form" class="btn btn-primary">Submit</button>
                    </div>
                </div>
            </div>
            @endif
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