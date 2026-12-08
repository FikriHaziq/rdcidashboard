{{-- Year switcher for the Pengesahan Agihan header: same select, options and onchange as <x-title hasYear :route="pengesahan-agihan.index">. --}}
@php($ddYears = range(date('Y') - 8, date('Y')))
<div class="dd-filter dd-yearswitch">
    <div class="dd-filter-fields">
        <label class="dd-field">
            <span>Tahun</span>
            <select class="form-select form-select-sm" onchange="getYearList($(this), '{{ route('dana-ru.kewangan.pengesahan-agihan.index') }}')">
                @foreach ($ddYears as $i)
                <option value="{{$i}}" @if((int)$year===(int)$i) selected @endif>{{$i}}</option>
                @endforeach
            </select>
        </label>
    </div>
</div>
