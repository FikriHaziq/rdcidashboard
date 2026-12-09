@if ($terms->isNotEmpty())
{{-- Penggal report control (Perincian Perbelanjaan list). Styled from dru-dashboard.css (.dd-pp-report); #term_{plan}, the d-none the page script removes,
     the select id, options and the generateReport() call are unchanged. --}}
<div id="term_{{ $plan_id }}" class="input-group dd-pp-report dd-pp-term-{{ $report_type }} d-none" data-plan="{{ $plan_id }}">
    <div class="input-group-text">Laporan Perbelanjaan</div>
    <select id="jana_laporan_{{ $report_type }}_{{ $plan_id }}" class="form-select" aria-label="Penggal laporan perbelanjaan">
        <option value="">-- Sila pilih penggal --</option>
        @foreach ($terms as $term)
            <option value="{{ $term->term }}">{{ $term->label }}</option>
        @endforeach
    </select>
    <button type="button" form="submission-form" class="btn btn-primary" onclick="generateReport($('#{{ $elem_id }}').val(), '{{ $report_type }}')"><i data-feather="file-text" class="w-4 h-4 me-1"></i> Jana</button>
</div>
@endif

<script>
    function generateReport(id, report_type = 'a') {
        if($('#jana_laporan_' + report_type + '_' + id).val() == ""){
            toastr_alert('error', 'Sila pilih penggal.');
        }
        else{
            window.location = window.location.origin + '/dana-ru/kewangan/perbelanjaan/laporan-perbelanjaan/' + id + '/' + $('#jana_laporan_' + report_type + '_' + id).val();
        }
    }
</script>