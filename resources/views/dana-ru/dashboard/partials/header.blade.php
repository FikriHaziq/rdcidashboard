{{-- Dashboard page header: title + subtitle on the left, the year-range filter on the right (same GET params as before). --}}
<div class="dd-header intro-y">
    <div class="dd-header-text">
        <span class="dd-eyebrow">Dana RU · Dashboard</span>
        <h2 class="dd-title">{{ $title }}</h2>
        <p class="dd-subtitle">{{ $subtitle }}</p>
    </div>
    <form id="year_filter_form" method="GET" action="{{ route($route) }}" class="dd-filter" aria-label="Year range">
        <div class="dd-filter-fields">
            <label class="dd-field">
                <span>From</span>
                <select id="year_from" name="year_from" class="form-select form-select-sm">
                    @foreach ($year_list as $year)
                        <option value="{{ $year }}" @if((int)$year === (int)$year_from) selected @endif>{{ $year }}</option>
                    @endforeach
                </select>
            </label>
            <label class="dd-field">
                <span>To</span>
                <select id="year_to" name="year_to" class="form-select form-select-sm">
                    @foreach ($year_list as $year)
                        <option value="{{ $year }}" @if((int)$year === (int)$year_to) selected @endif>{{ $year }}</option>
                    @endforeach
                </select>
            </label>
            <div class="dd-filter-actions">
                <button type="submit" class="btn btn-sm btn-primary">Apply</button>
                <a href="{{ route($route) }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </div>
        <span class="dd-range">{{ $year_from }} – {{ $year_to }} · {{ $year_to - $year_from + 1 }} {{ $year_to - $year_from + 1 === 1 ? 'year' : 'years' }}</span>
    </form>
</div>
