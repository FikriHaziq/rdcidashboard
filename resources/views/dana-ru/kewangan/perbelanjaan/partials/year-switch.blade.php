{{-- Year switcher for the Perincian Perbelanjaan header: same select, options and onchange as <x-title hasYear :route="perbelanjaan.program.index"> (years date('Y')-8 .. date('Y')). --}}
@php($ddYears = range(date('Y') - 8, date('Y')))
<div class="dd-filter dd-yearswitch">
    <div class="dd-filter-fields">
        <label class="dd-field">
            <span>Tahun</span>
            <select class="form-select form-select-sm" onchange="getYearList($(this), '{{ route('dana-ru.kewangan.perbelanjaan.program.index') }}')">
                @foreach ($ddYears as $i)
                <option value="{{$i}}" @if((int)$year===(int)$i) selected @endif>{{$i}}</option>
                @endforeach
            </select>
        </label>
    </div>
</div>
