{{-- Agihan Program search: same form id, action and params (title, start_year, end_year) as before. --}}
<form id="search_form" action="{{ route('dana-ru.kewangan.agihan-program.index', $category) }}" method="get" class="dd-filterbar intro-y" aria-label="Search">
    <label class="dd-field dd-field-wide">
        <span>Title</span>
        <select id="title" name="title" class="form-select form-select-sm">
            <option value="">Please choose</option>
            @foreach ($title_options as $title)
                <option value="{{$title->code}}" @if($search_params->title===$title->code) selected @endif>{{$title->jenis_agihan}}</option>
            @endforeach
        </select>
    </label>
    <label class="dd-field">
        <span>Start year</span>
        <select id="start_year" name="start_year" class="form-select form-select-sm">
            <option value="">Please choose</option>
            @for ($i = date('Y') - 13; $i <= date('Y'); $i++)
                <option value="{{$i}}" @if((int)$search_params->start_year===(int)$i) selected @endif>{{$i}}</option>
            @endfor
        </select>
    </label>
    <label class="dd-field">
        <span>End year</span>
        <select id="end_year" name="end_year" class="form-select form-select-sm">
            <option value="">Please choose</option>
            @for ($i = date('Y') - 13; $i <= date('Y'); $i++)
                <option value="{{$i}}" @if((int)$search_params->end_year===(int)$i) selected @endif>{{$i}}</option>
            @endfor
        </select>
    </label>
    <div class="dd-filterbar-actions">
        <button type="submit" form="search_form" class="btn btn-sm btn-primary">Search</button>
        <a href="{{ route('dana-ru.kewangan.agihan-program.index', $category) }}" class="btn btn-sm btn-outline-secondary">Reset</a>
    </div>
</form>
