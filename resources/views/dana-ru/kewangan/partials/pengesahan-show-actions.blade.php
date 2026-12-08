{{-- Pengesahan Agihan show header actions: back (same URL as the old Back button), Download PDF and the approve form, with their original conditions. --}}
<div class="dd-pa-show-actions">
    <a href="{{ route('dana-ru.kewangan.pengesahan-agihan.index', $plan_form->plan_year) }}" class="dd-back-link"><i data-feather="arrow-left" class="w-4 h-4"></i> Kembali</a>
    @if($plan_form->plan_form_ref_no)
    @if($plan_form->dda_id)
    <a href="{{ route('dana-ru.cadangan-agihan.file.download', $plan_form->dda_id) }}" class="btn dd-pa-hbtn" onclick=""><i data-feather="download" class="w-4 h-4 me-2"></i> Muat Turun PDF</a>
    @else
    <a href="{{ route('doc-generator.lampiran-a', $plan_form->plan_form_id) }}" class="btn dd-pa-hbtn" onclick=""><i data-feather="download" class="w-4 h-4 me-2"></i> Muat Turun PDF</a>
    @endif
    @endif
    @if(user()->role == 'super_admin' || getAccessControl('dru_pa'))
    @if($plan_form->plan_form_approved != 'Y' && $plan_form->plan_form_ref_no)
    <form id="approve-form" action="{{ route('dana-ru.kewangan.pengesahan-agihan.approve', $plan_form->plan_form_id) }}" method="POST">
        @csrf
        <button type="submit" class="btn dd-pa-hbtn dd-pa-hbtn--primary"><i data-feather="check-circle" class="w-4 h-4 me-2"></i> Sahkan</button>
    </form>
    @endif
    @endif
</div>
