<?php
/**
 * Partial toolbar UNDUH untuk halaman Kegiatan Pokja PKK (Lama).
 * Dipakai pokja1..4. Menonjolkan dropdown tahun + tombol Unduh Excel & Cetak yang
 * URL-nya ikut tab level aktif (level = suffix #kt_tab_pane_1_X) + tahun terpilih.
 * Butuh var: $lama_no (1-4), $lama_years (array tahun).
 */
$lama_no = isset($lama_no) ? (int) $lama_no : 1;
$lama_years = isset($lama_years) && is_array($lama_years) ? $lama_years : array(date('Y'));
$base_excel = site_url('pokja/pokja_lama/cetak_excel');
$base_pdf = site_url('pokja/pokja_lama/cetak_pdf');
?>
<div class="ms-4 d-flex align-items-center">
    <select id="lama_tahun_<?= $lama_no ?>" class="form-select form-select-sm fw-bolder me-2" style="width:auto;">
        <?php foreach ($lama_years as $y): ?>
        <option value="<?= htmlspecialchars($y) ?>"><?= htmlspecialchars($y) ?></option>
        <?php endforeach; ?>
    </select>
    <a id="lama_btn_excel_<?= $lama_no ?>" href="<?= $base_excel ?>?pokja=<?= $lama_no ?>&level=desa&tahun=<?= htmlspecialchars($lama_years[0]) ?>" class="btn btn-sm btn-light-success fw-bolder me-2" target="_blank">
        <i class="fa fa-file-excel"></i> Unduh Excel
    </a>
    <a id="lama_btn_pdf_<?= $lama_no ?>" href="<?= $base_pdf ?>?pokja=<?= $lama_no ?>&level=desa&tahun=<?= htmlspecialchars($lama_years[0]) ?>" class="btn btn-sm btn-light-danger fw-bolder" target="_blank">
        <i class="fa fa-print"></i> Cetak
    </a>
</div>
<script>
$(document).ready(function () {
    var levelMap = { 1: 'kecamatan', 2: 'desa', 3: 'dusun', 4: 'rw', 5: 'rt' };
    var no = <?= $lama_no ?>;
    var baseExcel = '<?= $base_excel ?>';
    var basePdf = '<?= $base_pdf ?>';
    var currentLevel = 'desa';

    function levelFromActiveTab() {
        var $a = $('.nav-pills button.active');
        if ($a.length) {
            var m = ($a.attr('href') || '').match(/_1_(\d)$/);
            if (m) return levelMap[parseInt(m[1], 10)] || currentLevel;
        }
        return currentLevel;
    }

    function refresh() {
        currentLevel = levelFromActiveTab();
        var yr = $('#lama_tahun_<?= $lama_no ?>').val() || '';
        var q = '?pokja=' + no + '&level=' + currentLevel + '&tahun=' + encodeURIComponent(yr);
        $('#lama_btn_excel_<?= $lama_no ?>').attr('href', baseExcel + q);
        $('#lama_btn_pdf_<?= $lama_no ?>').attr('href', basePdf + q);
    }

    $('#lama_tahun_<?= $lama_no ?>').on('change', refresh);
    $('button[data-bs-toggle="tab"]').on('shown.bs.tab', refresh);
    refresh();
});
</script>
