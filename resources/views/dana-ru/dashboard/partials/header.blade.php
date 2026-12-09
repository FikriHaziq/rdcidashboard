{{-- Dana RU page header: eyebrow, title and subtitle on the left; a filter on the right ($filter view, default: the dashboards' year range; false = none).
     Optional $below: a view rendered under the text inside the banner (e.g. category tabs). Optional $eyebrowHref: makes the eyebrow a breadcrumb link. --}}
<div class="dd-header intro-y">
    <div class="dd-header-text">
        @isset($eyebrowHref)
        <a class="dd-eyebrow dd-eyebrow-link" href="{{ $eyebrowHref }}">{{ $eyebrow ?? 'Dana RU · Dashboard' }}</a>
        @else
        <span class="dd-eyebrow">{{ $eyebrow ?? 'Dana RU · Dashboard' }}</span>
        @endisset
        <h2 class="dd-title">{{ $title }}</h2>
        <p class="dd-subtitle">{{ $subtitle }}</p>
        @isset($below) @include($below) @endisset
    </div>
    @if (($filter ?? null) !== false)
        @include($filter ?? 'dana-ru.dashboard.partials.year-range-filter')
    @endif
</div>
