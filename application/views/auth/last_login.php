<style>
.login-activity-card {
    border-radius: 1.25rem;
    border: 1px solid #f1f5f9;
    box-shadow: 0 4px 24px rgba(0,0,0,0.04);
    overflow: hidden;
}
.login-activity-card .card-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    padding: 1.5rem 2rem;
}
.avatar-circle {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 0.85rem;
    background: rgba(102,126,234,.1);
    color: #667eea;
    flex-shrink: 0;
}
#kt_table_last_login thead th {
    text-transform: uppercase;
    font-size: 0.75rem;
    letter-spacing: 0.5px;
}
</style>

<div class="d-flex flex-column flex-column-fluid">
    <div class="content fs-6 d-flex flex-column-fluid" id="kt_content">
        <div class="container">

            <!--begin::Card-->
            <div class="card login-activity-card">
                <div class="card-header">
                    <h3 class="card-title text-white mb-0">
                        <i class="fa fa-user-circle me-2"></i>Last Login Activity
                    </h3>
                    <p class="text-white opacity-75 mb-0 mt-1 fs-7">User Operator (RT/RW/Dusun), Kecamatan &amp; Desa</p>
                </div>
                <div class="card-body p-5">
                    <!--begin::Pencarian-->
                    <div class="mb-5">
                        <input type="text" id="cari_last_login" class="form-control form-control-solid"
                               style="max-width:400px;border-radius:.65rem;"
                               placeholder="Cari nama, desa, kecamatan, atau level...">
                    </div>
                    <!--end::Pencarian-->

                    <div class="table-responsive">
                        <table class="table table-row-bordered table-row-gray-300 align-middle gs-0 gy-3" id="kt_table_last_login">
                            <thead>
                                <tr class="text-muted fw-bold">
                                    <th>Nama User</th>
                                    <th>Level</th>
                                    <th>Desa</th>
                                    <th>Kecamatan</th>
                                    <th>Terakhir Login</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $level_names = array(3 => 'Kecamatan', 4 => 'Desa', 7 => 'Operator');
                                if (empty($last_login)): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-10">
                                        <i class="fa fa-inbox fa-2x mb-3 d-block"></i>
                                        Belum ada data last login.
                                    </td>
                                </tr>
                                <?php else:
                                    foreach ($last_login as $user):
                                    $nama_lengkap = trim($user->first_name . ' ' . $user->last_name);
                                ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-circle me-3"><?= strtoupper(substr($nama_lengkap, 0, 1)) ?></div>
                                            <span class="fw-bold text-gray-800"><?= htmlspecialchars($nama_lengkap) ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ($user->level_id == 7): ?>
                                        <span class="badge bg-light-success text-success"><?= $level_names[$user->level_id] ?? '-' ?></span>
                                        <?php else: ?>
                                        <span class="badge bg-light-primary text-primary"><?= $level_names[$user->level_id] ?? '-' ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($user->desa ?? '-') ?></td>
                                    <td><?= htmlspecialchars($user->kecamatan ?? '-') ?></td>
                                    <td data-order="<?= htmlspecialchars($user->last_login ?: '0000-00-00 00:00:00') ?>">
                                        <span class="badge bg-light fw-bold text-gray-800 login-time" data-time="<?= $user->last_login ?>">
                                            <i class="fa fa-clock-o me-1"></i><?= $user->last_login ? date('d M Y H:i', strtotime($user->last_login)) : '-' ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!--end::Card-->

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Relative time display
    if (typeof moment !== 'undefined') {
        document.querySelectorAll('.login-time').forEach(function(el) {
            var t = el.getAttribute('data-time');
            if (t) {
                el.innerHTML = '<i class="fa fa-clock-o me-1"></i>' + moment(t).fromNow();
            }
        });
    }

    // Initialize DataTables with search
    if (typeof $ !== 'undefined' && $.fn.DataTable) {
        var table = $('#kt_table_last_login').DataTable({
            paging: true,
            pageLength: 25,
            lengthMenu: [10, 25, 50, 100],
            // 'l' = pilihan jumlah data, 't' = tabel, 'i' = info, 'p' = pagination.
            // 'f' (filter bawaan) sengaja tidak dipakai karena sudah ada kotak pencarian kustom.
            dom: "<'row'<'col-sm-12 col-md-6'l>><'row'<'col-sm-12'tr>><'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
            order: [[4, 'desc']],
            language: {
                search: 'Cari:',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ user',
                infoEmpty: 'Tidak ada data',
                infoFiltered: '(difilter dari _MAX_ total user)',
                zeroRecords: 'Tidak ada data yang cocok',
                lengthMenu: 'Tampilkan _MENU_ data',
                paginate: {
                    first: 'Awal',
                    last: 'Akhir',
                    previous: 'Sebelumnya',
                    next: 'Berikutnya'
                }
            }
        });

        // Custom search input
        $('#cari_last_login').on('keyup', function() {
            table.search(this.value).draw();
        });
    }
});
</script>
