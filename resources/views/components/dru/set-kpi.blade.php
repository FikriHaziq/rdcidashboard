{{-- "Sila pilih" picker for the Asas Agihan / KPI tables. Styled from dru-dashboard.css ("Sila pilih picker", .dd-kpi-picker + .modal:has(.dd-kpi-picker));
     the theme moves open modals to <body>, so the scope wrapper lives inside the modal body. JS hooks unchanged: #kpi_input, .kpi-search-btn, .search-label, .search-content, #kpi_{id}. --}}
<x-modal modal-id="kpiModal" title="" :footer-flag="false" :custom-footer="true">
    <div class="dru-dash dd-kpi-picker">
    <p class="dd-kp-intro">Taip kata kunci dan tekan butang cari. Pilihan anda terus diisi ke dalam baris.</p>
    <div class="input-group dd-kp-search">
        <input id="kpi_input" value="" class="form-control" oninput="searchButtonControl($(this))" placeholder="Carian..." aria-label="Carian item">
        <div class="input-group-lg"><button type="button" class="kpi-search-btn btn btn-primary btn-sm btn-left-radius-0 w-full h-full" onclick="searchKpi()" disabled aria-label="Cari"><i data-feather="search" class="w-5 h-5"></i></button></div>
    </div>
    <div class="dd-kp-results">
        <p class="search-label text-gray-500">Tiada data</p>
        <div class="search-content d-flex flex-wrap" role="list"></div>
    </div>
    <div class="dd-kp-foot">
        <button type="button" class="btn dd-kp-cancel" data-bs-dismiss="modal">Batal</button>
    </div>
    </div>
    <x-slot name="footer">
        <div class="input-group w-full">
            <input id="kp_name" name="kp_name" type="text" value="" class="form-control " placeholder="Nama">
            <div class="input-group-lg"><button type="button" class="btn btn-dark btn-sm btn-left-radius-0 w-full h-full fs-xs">Simpan</button></div>
        </div>
    </x-slot>
</x-modal>
<script>
    let kpi_type = '';
    let data_index = null;
    let data = {
                id : null,
                item_id : null,
                item_name : null,
                active : null,
                bil : null,
                amount : null,
                total : null
            };
    function searchButtonControl(that) {
        if(that.val() === "")$('.kpi-search-btn').attr('disabled', 'disabled');
        else $('.kpi-search-btn').removeAttr('disabled');
    }

    function searchKpi(type) {
        let value = $('#kpi_input').val();
        $('.search-label').html('Sedang proses...');
        $('.search-content').empty();
        $.ajax({
            url: "/ajax/search-kpi/" + kpi_type + "/" + value,
            type: "GET",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(res) {
                if(res.templates.length == 0){
                    $('.search-label').html('Tiada data');
                }
                else {
                    $('.search-label').html('');
                    res.templates.forEach(template => {
                        let btn_color = template.active == 'Y' ? 'btn-outline-primary' : 'btn-outline-warning';
                        // row markup only (dd-kp-*); id and onclick are what setKpi relies on
                        let selected_cls = (data.item_id && data.item_id == template.id) ? ' is-selected' : '';
                        let badge = template.active == 'Y' ? '' : '<span class="dd-kp-badge">Tidak aktif</span>';
                        $('.search-content').append('<button class="btn '+btn_color+' btn-sm me-2 mb-2 dd-kp-row'+selected_cls+'" role="listitem" id="kpi_'+template.id+'" onclick="setKpi('+template.id+', \''+template.title+'\', \''+template.active+'\')"><span class="dd-kp-label">'+template.title+'</span>'+badge+'<span class="dd-kp-mark" aria-hidden="true"></span></button>');
                    });
                }
            },
        });
    }

    function openKpiModal(type, index, item = null) {
        data_index = index;
        clearModal();
        if(item){
            data = {
                id : item.id,
                item_id : item.item_id,
                item_name : item.item_name,
                active : item.active,
                bil : item.bil,
                amount : item.amount,
                total : item.total
            };
            if(item.item_id) autoFillData(item);
        }
        kpi_type = type;
        let modal_name = '';
        if(type == "main_dist") modal_name = "ASAS AGIHAN";
        else if(type == "kpi" || type == "mykpi") modal_name = "KPI";
        $('#kpiModal .modal-title').html(modal_name);
    }

    function setKpi(id, title, active) {
        $("#"+kpi_type+"_"+data_index+"_item").val(id);
        $("#"+kpi_type+"_"+data_index+"_item_name").val(title);
        $("#"+kpi_type+"_"+data_index+"_active").val(active);
        let btn_elem = $("#"+kpi_type+"_"+data_index+"_item_elem");
        btn_elem.html(title);
        btn_elem.removeClass('btn-primary-soft btn-warning-soft btn-danger-soft');
        btn_elem.addClass(active == "Y" ? "btn-primary-soft" : "btn-warning-soft");
        data.item_id = id;
        data.item_name = title;
        data.active = active;
        btn_elem.removeAttr('onclick');
        btn_elem.on('click', openKpiModal(kpi_type, data_index, data));
        $('#kpiModal').modal('hide');
    }

    function clearModal() {
        data = {
            id : null,
            item_id : null,
            item_name : null,
            active : null,
            bil : null,
            amount : null,
            total : null
        };
        $('.kpi-search-btn').attr('disabled', 'disabled');
        $('.search-label').html('Tiada data');
        $('.search-content').empty();
        $('#kpiModal').find('input').val('');
    }

    function autoFillData(item) {
        let btn_color = 'btn-warning-soft';
        if (item.active == 'Y') btn_color = 'btn-primary';
        $('.search-label').html('');
        let badge = item.active == 'Y' ? '' : '<span class="dd-kp-badge">Tidak aktif</span>';
        $('.search-content').append('<button class="btn '+ btn_color +' btn-sm me-2 mb-2 dd-kp-row is-selected" role="listitem" id="kpi_'+item.item_id+'"><span class="dd-kp-label">'+item.item_name+'</span>'+badge+'<span class="dd-kp-mark" aria-hidden="true"></span></button>');
    }
</script>