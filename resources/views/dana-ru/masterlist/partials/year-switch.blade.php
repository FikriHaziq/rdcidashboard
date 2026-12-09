{{-- Year switcher for the Masterlist Allocation year page: same select, options ($yearOptions from the controller) and onchange as the old
     <x-title hasYear :route="route('dana-ru.masterlist.allocation.year')" :yearOptions="$yearOptions">. --}}
<div class="dd-filter dd-yearswitch">
    <div class="dd-filter-fields">
        <label class="dd-field">
            <span>Tahun</span>
            <select class="form-select form-select-sm" onchange="getYearList($(this), '{{ route('dana-ru.masterlist.allocation.year') }}')">
                @foreach ($yearOptions as $i)
                <option value="{{$i}}" @if((int)$year===(int)$i) selected @endif>{{$i}}</option>
                @endforeach
            </select>
        </label>
    </div>
</div>
