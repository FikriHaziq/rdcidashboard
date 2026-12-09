{{-- Header actions for the Masterlist Allocation year page: the two process buttons, onclick unchanged (processData writes data). --}}
<div class="dd-pa-show-actions dd-ml-procs">
    <button class="dd-ml-proc dd-ml-proc--main" onclick="processData('main_fund', 'allocation', {{ $year }})">
        <i data-feather="archive" class="w-4 h-4" aria-hidden="true"></i>
        <span><strong>Tabung Induk</strong><small>Proses data tabung utama</small></span>
    </button>
    <button class="dd-ml-proc dd-ml-proc--dist" onclick="processData('dist_fund', 'allocation', {{ $year }})">
        <i data-feather="briefcase" class="w-4 h-4" aria-hidden="true"></i>
        <span><strong>Tabung Agihan</strong><small>Proses data agihan ke PTJ</small></span>
    </button>
</div>
