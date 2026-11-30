$(document).ready(function() {
    // Samakan gaya kontrol DataTables dengan palette ungu dashboard
    function themeDataTablesControls(tableId) {
        var $w = $('#' + tableId).closest('.dataTables_wrapper');
        $w.find('.dataTables_filter input')
            .attr('placeholder', 'Cari data...')
            .addClass('form-control form-control-sm');
        $w.find('.dataTables_length select').addClass('form-select form-select-sm');
    }

    var dashLang = {
        "lengthMenu": "Tampilkan _MENU_ data",
        "search": "Cari:",
        "info": "Menampilkan _START_ - _END_ dari _TOTAL_ data",
        "infoEmpty": "Tidak ada data",
        "infoFiltered": "(difilter dari _MAX_ total data)",
        "zeroRecords": "Tidak ada data yang cocok",
        "paginate": {
            "previous": "&lsaquo;",
            "next": "&rsaquo;"
        }
    };

    var dashDom = "<'row'" +
        "<'col-sm-6 d-flex align-items-center justify-content-start'l>" +
        "<'col-sm-6 d-flex align-items-center justify-content-end'f>" +
        ">" +
        "<'table-responsive'tr>" +
        "<'row'" +
        "<'col-sm-12 col-md-5 d-flex align-items-center justify-content-center justify-content-md-start'i>" +
        "<'col-sm-12 col-md-7 d-flex align-items-center justify-content-center justify-content-md-end'p>" +
        ">";

    the_table = $("#dataTable_Desa").DataTable({
        responsive: true,
        searching: true,
        pageLength: 5,
        lengthMenu: [
            [5, 10, 20, -1],
            [5, 10, 20, 'Semua']
        ],
        "language": dashLang,
        "dom": dashDom,
        stateSave: true,
        data: window.dataDesa ? window.dataDesa : [],
        columns: [
            {
                data: null,
                render: function(data, type, row) {
                    return '<span class="text-gray-800 fw-bolder fs-6">' + row.nama_desa + '</span><span class="text-muted fw-bold d-block mt-1 fs-7">' + row.nama_kecamatan + '</span>';
                }
            },
            {
                data: 'laki',
                render: function(data) {
                    return '<span class="badge bg-light-primary text-primary fw-bold">' + data + '</span>';
                }
            },
            {
                data: 'perempuan',
                render: function(data) {
                    return '<span class="badge bg-light-warning text-warning fw-bold">' + data + '</span>';
                }
            },
            {
                data: 'penduduk',
                className: 'text-end pe-0',
                render: function(data) {
                    return '<span class="fw-bolder fs-6" style="color:#667eea;">' + data + '</span>';
                }
            }
        ]
    });

    the_table2 = $("#dataTable_Kecamatan").DataTable({
        responsive: true,
        searching: true,
        pageLength: 5,
        lengthMenu: [
            [5, 10, 20, -1],
            [5, 10, 20, 'Semua']
        ],
        "language": dashLang,
        "dom": dashDom,
        stateSave: true,
        data: window.dataKecamatan ? window.dataKecamatan : [],
        columns: [
            {
                data: null,
                render: function(data, type, row) {
                    return '<span class="text-gray-800 fw-bolder fs-6">' + row.nama_kecamatan + '</span>';
                }
            },
            {
                data: 'laki',
                render: function(data) {
                    return '<span class="badge bg-light-primary text-primary fw-bold">' + data + '</span>';
                }
            },
            {
                data: 'perempuan',
                render: function(data) {
                    return '<span class="badge bg-light-warning text-warning fw-bold">' + data + '</span>';
                }
            },
            {
                data: 'penduduk',
                className: 'text-end pe-0',
                render: function(data) {
                    return '<span class="fw-bolder fs-6" style="color:#667eea;">' + data + '</span>';
                }
            }
        ]
    });

    themeDataTablesControls('dataTable_Desa');
    themeDataTablesControls('dataTable_Kecamatan');
});
