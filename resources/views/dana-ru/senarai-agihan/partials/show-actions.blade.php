{{-- Senarai Agihan show header actions: back (same URL as the old Back button) and Download PDF with its original condition. --}}
<div class="dd-pa-show-actions">
    <a href="{{ route('dana-ru.senarai-agihan.index') }}" class="dd-back-link"><i data-feather="arrow-left" class="w-4 h-4"></i> Kembali</a>
    @if(!$plan_form_model->signed_doc_declaration)
    <a href="{{ route('doc-generator.lampiran-a', $plan_form->plan_form_id) }}" class="btn dd-pa-hbtn" onclick=""><i data-feather="download" class="w-4 h-4 me-2"></i> Muat Turun PDF</a>
    @endif
</div>
