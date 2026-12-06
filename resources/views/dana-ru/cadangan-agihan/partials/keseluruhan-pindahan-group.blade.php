{{-- One Pindahan plan's rows in the Keseluruhan table: sub-header, rows numbered from 1, subtotal. 9 columns. --}}
<tbody class="bg-white {{ $groupClass ?? '' }}" @isset($groupId) id="{{ $groupId }}" @endisset>
    <tr class="bg-gray-200">
        <td colspan="9" class="fw-bold text-nowrap">{{ $group->label }} <span class="fw-normal text-gray-600">({{ count($group->plan_forms) }} rekod)</span>
            <span class="ms-3">Jumlah: RM {{ number_format($group->total, 2, '.', ',') }}</span>
        </td>
    </tr>
    @forelse ($group->plan_forms as $i => $plan_form)
    <tr class="intro-x">
        <td class="text-nowrap">{{ $i + 1 }}</td>
        <td class="text-nowrap">{{ $plan_form->ptjf }}</td>
        <td class="text-nowrap">{{ strtoupper($plan_form->ddff_title) }} </td>
        <td class="text-nowrap">
            @if($plan_form->ddff_status == 'active')
            Q.{{ getAppendedPtjCode($plan_form->ptjf_code, 7) }}.{{ $plan_form->ddff_code }}.{{ getProjectSecondCode($plan_form->ddff_code_2) }}
            @endif
        </td>
        <td class="text-nowrap">{{ $plan_form->ptjt }}</td>
        <td class="text-nowrap">{{ strtoupper($plan_form->ddft_title) }} </td>
        <td class="text-nowrap">
            @if($plan_form->ddft_status == 'active')
            Q.{{ getAppendedPtjCode($plan_form->ptjt_code, 7) }}.{{ $plan_form->ddft_code }}.{{ getProjectSecondCode($plan_form->ddft_code_2) }}
            @endif
        </td>
        <td class="text-nowrap text-end">RM {{ number_format($plan_form->plan_form_amount, 2, '.', ',') }}</td>
        <td style="min-width: 300px">
            @if($plan_form->notes)
            <b><u>Catatan Umum: </u></b><br />
            {!! $plan_form->notes !!}
            @endif
        </td>
    </tr>
    @empty
    <tr class="intro-x bg-gray-300">
        <td class="text-center" colspan="9">Tiada rekod.</td>
    </tr>
    @endforelse
    <tr class="bg-gray-100">
        <td colspan="7" class="text-end fw-bold text-nowrap">Jumlah {{ $group->label }}</td>
        <td class="text-end fw-bold text-nowrap">RM {{ number_format($group->total, 2, '.', ',') }}</td>
        <td></td>
    </tr>
</tbody>
