{{-- One plan's rows in the Keseluruhan tables (Cadangan Agihan / Agihan Semula): sub-header, rows numbered from 1, subtotal. 11 columns. --}}
<tbody class="bg-white {{ $groupClass ?? '' }}" @isset($groupId) id="{{ $groupId }}" @endisset>
    <tr class="bg-gray-200">
        <td colspan="11" class="fw-bold text-nowrap">{{ $group->label }} <span class="fw-normal text-gray-600">({{ count($group->plan_forms) }} rekod)</span>
            <span class="ms-3">Jumlah: RM {{ number_format($group->total, 2, '.', ',') }}</span>
        </td>
    </tr>
    @forelse ($group->plan_forms as $i => $plan_form)
    <tr class="intro-x">
        <td class="text-nowrap">{{ $i + 1 }}</td>
        <td class="text-nowrap">{{ $plan_form->mrun_code }}</td>
        <td class="text-nowrap">{{ $plan_form->bpki_code }}</td>
        <td class="text-nowrap">{{ $plan_form->pic_name }}</td>
        <td class="text-nowrap">{!! $plan_form->member_name !!}</td>
        <td class="text-nowrap">{{ $plan_form->ptj }}</td>
        <td class="text-nowrap">{{ strtoupper($plan_form->ddf_title) }} </td>
        <td class="text-nowrap">
            @if($plan_form->ddf_status == 'active')
            Q.{{ getAppendedPtjCode($plan_form->ptj_code, 7) }}.{{ $plan_form->ddf_code }}.{{ getProjectSecondCode($plan_form->ddf_code_2) }}
            @endif
        </td>
        <td class="text-nowrap">
            {!! $plan_form->main_kpi_details !!}
            <br />
            {!! $plan_form->kpi_details !!}
        </td>
        <td class="text-nowrap text-end">RM {{ number_format($plan_form->plan_form_amount, 2, '.', ',') }}</td>
        <td style="min-width: 300px">
            @if($plan_form->main_kpi_remarks || $plan_form->kpi_remarks)
            {!! $plan_form->main_kpi_remarks !!}
            {!! $plan_form->kpi_remarks !!}
            <br /><br />
            @endif
            @if($plan_form->notes)
            <b><u>Catatan Umum: </u></b><br />
            {!! $plan_form->notes !!}
            @endif
        </td>
    </tr>
    @empty
    <tr class="intro-x bg-gray-300">
        <td class="text-center" colspan="11">Tiada rekod.</td>
    </tr>
    @endforelse
    <tr class="bg-gray-100">
        <td colspan="9" class="text-end fw-bold text-nowrap">Jumlah {{ $group->label }}</td>
        <td class="text-end fw-bold text-nowrap">RM {{ number_format($group->total, 2, '.', ',') }}</td>
        <td></td>
    </tr>
</tbody>
