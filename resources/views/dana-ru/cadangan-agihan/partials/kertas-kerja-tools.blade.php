{{-- Jana Kertas Kerja header tools: back link (same URL as Batal), the template selector (unchanged select + onchange) and the generate link. --}}
<div class="dd-kk-tools">
    <a href="{{ route('dana-ru.cadangan-agihan.index', $year) }}" class="dd-back-link"><i data-feather="arrow-left" class="w-4 h-4"></i> Kembali</a>
    <label class="dd-kk-template">
        <span>Templat</span>
        <select class="form-select bg-white" onchange="window.location.href = window.location.origin + '/dana-ru/cadangan-agihan/kertas-kerja/index/' + {{ $plan_id }} + '/' + this.value">
            <option value="">Default</option>
            @foreach ($template_lists as $list)
                <option value="{{ $list->id }}" @if ($template_id == $list->id) selected @endif>({{ $list->year }}) {{ $list->typeLabel }} [{{ $list->created_at }}]</option>
            @endforeach
        </select>
    </label>
    <a href="{{ route('doc-generator.kertas-kerja', $plan_id) }}" class="btn dd-kk-generate"><i data-feather="file-text" class="w-4 h-4 me-2"></i> Jana Kertas Kerja</a>
</div>
