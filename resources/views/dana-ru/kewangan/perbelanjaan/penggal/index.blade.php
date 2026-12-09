@component("layouts.app")
@slot("module") Dana RU @endslot
@slot("submodule") Perincian Perbelanjaan @endslot
@push('custom-css')
<link href="{{ asset('theme/css/dru-dashboard.css') }}?v=29" rel="stylesheet" />
<style>
    td.highlight {
        background-color: whitesmoke !important;
    }
</style>
@endpush
@slot('content')
{{-- Senarai Penggal (Perincian Perbelanjaan). Styled from dru-dashboard.css (.dd-pp, on top of .dd-pa). Layout, classes and labels only: the Tambah/edit/Back links,
     the status button (onclick statusUpdate, value, id status_btn_{id}, the btn-success-soft/btn-danger-soft classes and text the script swaps) and the
     delete button (onclick deleteData) are unchanged; the Back link moved into the header as "Kembali". --}}
<div class="dru-dash dd-pa dd-pp dd-pp-terms">
@include('dana-ru.dashboard.partials.header', [
    'eyebrow' => 'Dana RU · Perincian Perbelanjaan',
    'title' => 'Senarai Penggal',
    'subtitle' => 'Penggal laporan perbelanjaan bagi agihan tahun ' . $plan->year . ' [' . $plan->created_at . '].',
    'filter' => false,
    'below' => 'dana-ru.kewangan.perbelanjaan.partials.terms-actions',
])
<section class="dd-pa-card intro-y mt-6">
    <header class="dd-pa-card-head">
        <div class="dd-pa-card-title">
            <h2>Penggal</h2>
            <p>Aktifkan atau nyahaktifkan penggal dengan butang status.</p>
        </div>
        <div class="dd-pa-card-tools">
            <a href="{{ route('dana-ru.kewangan.perbelanjaan.program.term.create', $plan->id) }}" class="btn dd-pa-bulk dd-pa-bulk--primary"><i data-feather="plus" class="w-4 h-4 me-2"></i>Tambah Penggal</a>
        </div>
    </header>
    <div class="dd-sa-listbody">
    <div class="dd-pa-tablewrap">
        <table class="table dd-pa-table">
            <thead>
                <tr>
                    <th class="whitespace-nowrap text-center">PENGGAL</th>
                    <th class="whitespace-nowrap">NAMA</th>
                    <th class="whitespace-nowrap">STATUS</th>
                    <th class="whitespace-nowrap">CREATED AT</th>
                    <th class="whitespace-nowrap">UPDATED AT</th>
                    <th class="whitespace-nowrap text-center"><span class="visually-hidden">Tindakan</span></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($terms as $term)
                    <tr>
                        <td class="text-center"><span class="dd-pa-code">{{ $term->term }}</span></td>
                        <td class="fw-semibold">{{ $term->label }}</td>
                        <td>
                            <button onclick="statusUpdate($(this), {{ $term->id }})" value="{{ $term->active }}" id="status_btn_{{ $term->id }}" class="btn btn-sm dd-pp-status btn-{{ $term->active == 'Y' ? 'success' : 'danger' }}-soft" data-toggle="tooltip" data-tippy-content="Klik untuk tukar status">
                                {{ $term->active == 'Y' ? 'Active' : 'Disabled' }}
                            </button>
                        </td>
                        <td class="dd-pa-mono">{{ $term->created_at }}</td>
                        <td class="dd-pa-mono">{{ $term->updated_at }}</td>
                        <td class="text-center">
                            <div class="dd-pa-actions">
                            <a href="{{ route('dana-ru.kewangan.perbelanjaan.program.term.edit',  $term->id) }}" class="btn dd-pa-icon" data-toggle="tooltip" data-tippy-content="Kemas kini penggal" aria-label="Kemas kini penggal"><i data-feather="edit" class="w-4 h-4"></i></a>
                            <button onclick="deleteData({{ $term->id }})" class="btn dd-pa-icon dd-pp-icon--danger" data-toggle="tooltip" data-tippy-content="Padam penggal" aria-label="Padam penggal"><i data-feather="trash-2" class="w-4 h-4"></i></button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="dd-pa-emptyrow">
                        <td class="text-center" colspan="10">Tiada rekod.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    </div>
</section>
</div>
@endslot
@push('custom-js')
<script>
    function statusUpdate(that, id){
        var data = new FormData();
        var active = that.val() == "Y" ? "N" : "Y";
        data.append("id", id);
        data.append("active", active);
        $.ajax({
            url: "/dana-ru/kewangan/perbelanjaan/program/term/status-update",
            cache: false,
            contentType: false,
            processData: false,
            data: data,
            type: "post",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(res) {
                that.val(res.result.active);
                that.removeClass("btn-danger-soft btn-success-soft");
                that.addClass("btn-"+(res.result.active == "Y" ? "success" : "danger")+"-soft");
                that.text(res.result.active == "Y" ? "Active" : "Disabled");
                toastr_alert('success', 'Penggal '+res.result.term + ' telah berjaya ' + (res.result.active == "Y" ? "diaktifkan" : "dinyahaktifkan") + '.');
            },
            error: function(data) {
                toastr_alert('error', 'Something went wrong.')
            }
        });
    }

    function deleteData(id) {
        swal({
            title: 'Confirm?',
            text: "Are you sure to delete this data?",
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, process it!'
            }).then((result) => {
                if (result.value) {
                    window.location.href = window.location.origin + '/dana-ru/kewangan/perbelanjaan/program/term/delete/'+id;
                    swal({
                        title: 'Processing',
                        text: "It might take a few minutes to process.",
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        allowEnterKey: false,
                    });
                    swal.showLoading();
                }
        })
    }
</script>
@endpush
@endcomponent