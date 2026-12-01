function deleteItem($id) {

    toastr.options = {
        "closeButton": true,
        "debug": false,
        "newestOnTop": false,
        "progressBar": false,
        "positionClass": "toast-top-right",
        "preventDuplicates": false,
        "onclick": null,
        "showDuration": "100",
        "hideDuration": "1000",
        "timeOut": 0,
        "extendedTimeOut": 0,
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut",
        "tapToDismiss": false
    };

    toastr.warning("Yakin akan menghapus data<br /><br /><a id='close-toastr' onclick='window.deleteYes(" + $id + ")' type='button' class='btn btn-outline-light btn-sm'>Yes</a>", "Hapus Data")
    $('body').on('click', 'a#close-toastr', function() {
        $(this).closest('.toast').remove();
    });
}
var the_table;
var the_table1;
var the_table2;
var the_table3;
var the_table4;

function buildDetailHtml(row) {
    var progs = [
        {key: 'kisah', label: 'KISAH'},
        {key: 'krisan', label: 'KRISAN'},
        {key: 'kilas', label: 'KILAS'},
        {key: 'kiat', label: 'KIAT'},
        {key: 'kisak', label: 'KISAK'},
        {key: 'pkbn', label: 'PKBN'}
    ];
    var html = '<div class="p-4" style="background:#f8f9fb;border-radius:8px;">';
    html += '<h6 class="fw-bolder text-dark mb-3">Detail Kegiatan Program POKJA I</h6>';
    html += '<div class="table-responsive"><table class="table table-sm table-bordered" style="font-size:0.85rem;">';
    html += '<thead><tr style="background:#e8f0fe;" class="text-uppercase text-center">';
    html += '<th>Program</th><th>Kegiatan</th><th>Vol.Keg</th><th>Metode</th><th>Jml.Sasaran</th>';
    html += '</tr></thead><tbody>';
    for (var i = 0; i < progs.length; i++) {
        var p = progs[i];
        var kegiatan = row[p.key + '_kegiatan'] || '-';
        var vol = row[p.key + '_vol_keg'] || 0;
        var metode = row[p.key + '_metode'] || '-';
        var sasaran = row[p.key + '_jml_sasaran'] || 0;
        html += '<tr>';
        html += '<td class="fw-bold">' + p.label + '</td>';
        html += '<td>' + kegiatan + '</td>';
        html += '<td class="text-center">' + vol + '</td>';
        html += '<td>' + metode + '</td>';
        html += '<td class="text-center">' + sasaran + '</td>';
        html += '</tr>';
    }
    html += '</tbody></table></div></div>';
    return html;
}

function initDataTable(tableId, ajaxUrl, wilayahCol) {
    var table = $(tableId).DataTable({
        searching: true,
        processing: true,
        serverSide: true,
        "language": { "lengthMenu": "Show _MENU_" },
        stateSave: false,
        dom: 'Bfrtip',
        buttons: [],
        "ajax": { "url": site_url + ajaxUrl, "type": "POST" },
        "columns": [
            { "data": null, "orderable": false, "searchable": false, width: "30px",
                render: function(data, type, row) {
                    return '<button class="btn btn-sm btn-light-primary btn-toggle-detail" data-id="' + row.id + '"><i class="fa fa-chevron-down"></i></button>';
                }
            },
            { "data": "id", "searchable": false, render: function(data, type, row, meta) { return meta.row + meta.settings._iDisplayStart + 1; } },
            { "data": "date_year", "searchable": false },
            wilayahCol,
            { "data": "jml_kader", "searchable": false },
            { "data": "id", "orderable": false, "searchable": false, render: function(data, type, row, meta) {
                return '<a href="' + site_url + 'pokja/pokja1/edit/' + row.id + '" class="btn btn-icon btn-light-facebook me-5" title="Edit">\n\
                        <span class="svg-icon svg-icon-success svg-icon-2hx"><svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">\n\
                                <path d="M8,17.9148182 L8,5.96685884 C8,5.56391781 8.16211443,5.17792052 8.44982609,4.89581508 L10.965708,2.42895648 C11.5426798,1.86322723 12.4640974,1.85620921 13.0496196,2.41308426 L15.5337377,4.77566479 C15.8314604,5.0588212 16,5.45170806 16,5.86258077 L16,17.9148182 C16,18.7432453 15.3284271,19.4148182 14.5,19.4148182 L9.5,19.4148182 C8.67157288,19.4148182 8,18.7432453 8,17.9148182 Z" fill="#000000" fill-rule="nonzero" transform="translate(12.000000, 10.707409) rotate(-135.000000) translate(-12.000000, -10.707409) "/>\n\
                                <rect fill="#000000" opacity="0.3" x="5" y="20" width="15" height="2" rx="1"/>\n\
                        </svg></span></a>\n\
                        <a href="#" onclick="deleteItem(' + row.id + ')" class="btn btn-icon btn-light-google me-5" title="Hapus">\n\
                        <span class="svg-icon svg-icon-danger svg-icon-2hx"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">\n\
                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">\n\
                                <polygon points="0 0 24 0 24 24 0 24"/>\n\
                                <path d="M5.85714286,2 L13.7364114,2 C14.0910962,2 14.4343066,2.12568431 14.7051108,2.35473959 L19.4686994,6.3839416 C19.8056532,6.66894833 20,7.08787823 20,7.52920201 L20,20.0833333 C20,21.8738751 19.9795521,22 18.1428571,22 L5.85714286,22 C4.02044787,22 4,21.8738751 4,20.0833333 L4,3.91666667 C4,2.12612489 4.02044787,2 5.85714286,2 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>\n\
                                <path d="M10.5857864,13 L9.17157288,11.5857864 C8.78104858,11.1952621 8.78104858,10.5620972 9.17157288,10.1715729 C9.56209717,9.78104858 10.1952621,9.78104858 10.5857864,10.1715729 L12,11.5857864 L13.4142136,10.1715729 C13.8047379,9.78104858 14.4379028,9.78104858 14.8284271,10.1715729 C15.2189514,10.5620972 15.2189514,11.1952621 14.8284271,11.5857864 L13.4142136,13 L14.8284271,14.4142136 C15.2189514,14.8047379 15.2189514,15.4379028 14.8284271,15.8284271 C14.4379028,16.2189514 13.8047379,16.2189514 13.4142136,15.8284271 L12,14.4142136 L10.5857864,15.8284271 C10.1952621,16.2189514 9.56209717,16.2189514 9.17157288,15.8284271 C8.78104858,15.4379028 8.78104858,14.8047379 9.17157288,14.4142136 L10.5857864,13 Z" fill="#000000"/>\n\
                            </g>\n\
                        </svg></span>\n\
                        </a>';
            }}
        ]
    });

    // Child row expand/collapse with AJAX
    $(tableId + ' tbody').on('click', 'button.btn-toggle-detail', function() {
        var btn = $(this);
        var tr = btn.closest('tr');
        var row = table.row(tr);
        var id = btn.data('id');

        if (row.child.isShown()) {
            row.child.hide();
            btn.find('i').removeClass('fa-chevron-up').addClass('fa-chevron-down');
        } else {
            // Show loading placeholder
            row.child('<div class="p-4 text-center"><span class="spinner-border spinner-border-sm"></span> Memuat detail...</div>').show();
            btn.find('i').removeClass('fa-chevron-down').addClass('fa-chevron-up');

            // Fetch detail via AJAX
            $.ajax({
                url: site_url + 'api/pokja/Api_pokja1/detail/' + id,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    if (data) {
                        row.child(buildDetailHtml(data)).show();
                    } else {
                        row.child('<div class="p-4 text-muted">Data tidak ditemukan.</div>').show();
                    }
                },
                error: function() {
                    row.child('<div class="p-4 text-danger">Gagal memuat detail.</div>').show();
                }
            });
        }
    });

    return table;
}

$(document).ready(function() {
    // Dynamic download links based on active tab
    var tabLevelMap = {
        'kt_tab_pane_1_1': 'kecamatan',
        'kt_tab_pane_1_2': 'desa',
        'kt_tab_pane_1_3': 'dusun',
        'kt_tab_pane_1_4': 'rw',
        'kt_tab_pane_1_5': 'rt'
    };
    function updateDownloadLinks() {
        var activeTab = $('.tab-content .tab-pane.active').attr('id');
        var lvl = tabLevelMap[activeTab] || 'desa';
        var year = new Date().getFullYear();
        $('a[href*="cetak_excel"]').attr('href', site_url + 'pokja/pokja1/cetak_excel?level=' + lvl + '&tahun=' + year);
        $('a[href*="cetak_pdf"]').attr('href', site_url + 'pokja/pokja1/cetak_pdf?level=' + lvl + '&tahun=' + year);
    }
    updateDownloadLinks();
    $('button[data-bs-toggle="tab"]').on('shown.bs.tab', updateDownloadLinks);

    // Init tables per tab
    the_table = initDataTable('#dataTable_kecamatan', 'api/pokja/Api_pokja1/kecamatan',
        { "data": "Nama_Kecamatan" });

    the_table1 = initDataTable('#dataTable_desa', 'api/pokja/Api_pokja1/desa',
        { "data": "Nama_Desa", render: function(data, type, row) { return (row.Nama_Kecamatan ? row.Nama_Kecamatan + ' / ' : '') + (data || ''); } });

    the_table2 = initDataTable('#dataTable_dusun', 'api/pokja/Api_pokja1/dusun',
        { "data": "nama_dusun" });

    the_table3 = initDataTable('#dataTable_rw', 'api/pokja/Api_pokja1/rw',
        { "data": "nama_dusun", render: function(data, type, row) { return 'Dusun: ' + (data||'') + ' / RW: ' + (row.rw||''); } });

    the_table4 = initDataTable('#dataTable_rt', 'api/pokja/Api_pokja1/rt',
        { "data": "nama_dusun", render: function(data, type, row) { return 'Dusun: ' + (data||'') + ' / RW: ' + (row.rw||'') + ' / RT: ' + (row.rt||''); } });
});


function deleteYes($id) {
    toastr.clear();
    toastr.options = {
        "closeButton": false,
        "debug": false,
        "newestOnTop": false,
        "progressBar": false,
        "positionClass": "toast-top-right",
        "preventDuplicates": false,
        "onclick": null,
        "showDuration": "100",
        "hideDuration": "1000",
        "timeOut": "5000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
    };

    toastr.success("Berhasil Menghapus data", "Hapus Data");

    window.location = site_url + "api/pokja/Api_pokja1/delete/" + $id;
}
