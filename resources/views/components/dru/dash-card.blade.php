{{-- Dana RU dashboard: card wrapper for one chart, with the same header style everywhere.
     <x-dru.dash-card title="..." subtitle="..." dot="#hex"> <x-dru.chart ... /> </x-dru.dash-card> --}}
@props(['title', 'subtitle' => null, 'dot' => null])
<section {{ $attributes->merge(['class' => 'dd-card']) }} aria-label="{{ $title }}">
    <header class="dd-card-head">
        @if ($dot)<span class="dd-dot" style="background: {{ $dot }}" aria-hidden="true"></span>@endif
        <div>
            <h3 class="dd-card-title">{{ $title }}</h3>
            @if ($subtitle)<p class="dd-card-sub">{{ $subtitle }}</p>@endif
        </div>
    </header>
    <div class="dd-card-body">
        {{ $slot }}
    </div>
</section>
