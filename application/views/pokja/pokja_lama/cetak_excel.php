<?php
/**
 * View UNDUH EXCEL - Kegiatan Pokja PKK (Lama), sumber data tabel _old.
 * Mengekspor SEMUA kolom data lama: No | Tahun | Nama Wilayah | <semua kolom> .
 * $cols = peta dbColumn => Label (dikirim controller). $rows = hasil query tabel _old.
 */
header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Content-Disposition: attachment; filename=\"pokja" . (isset($pokja_no) ? $pokja_no : '') . "_lama_" . (isset($tahun) ? $tahun : '') . "_" . (isset($level) ? $level : '') . ".xls\"");

$tahun = isset($tahun) ? $tahun : date('Y');
$level = isset($level) ? $level : 'desa';
$cols = isset($cols) ? $cols : array();
$rows = isset($rows) ? $rows : array();
$jml_kolom = 3 + count($cols); // No + Tahun + Nama Wilayah + kolom data
?>
<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel">
<head><meta charset="UTF-8"><style>
    body { font-family: Arial; font-size: 11px; }
    table { border-collapse: collapse; }
    td, th { border: 1px solid #000; padding: 3px 5px; vertical-align: middle; text-align: center; }
    .title { font-size: 15px; font-weight: bold; text-align: center; border: none; }
    .info { font-size: 12px; font-weight: bold; border: none; text-align: left; }
    .data-text { text-align: left; }
</style></head>
<body>
<table>
    <tr><td colspan="<?= $jml_kolom ?>" class="title" style="text-decoration:underline; padding:10px;"><b><?= isset($judul) ? $judul : 'DATA KEGIATAN POKJA (VERSI LAMA)' ?></b></td></tr>
    <tr><td colspan="<?= $jml_kolom ?>" style="border:none; height:8px;"></td></tr>
    <tr>
        <td colspan="3" class="info" style="border:none;">TP PKK</td>
        <td colspan="<?= $jml_kolom - 3 ?>" class="info" style="border:none;">: <?= isset($nama_pkk) ? $nama_pkk : '' ?></td>
    </tr>
    <tr>
        <td colspan="3" class="info" style="border:none;">Tahun / Level</td>
        <td colspan="<?= $jml_kolom - 3 ?>" class="info" style="border:none;">: <?= $tahun ?> / <?= strtoupper($level) ?></td>
    </tr>
    <tr><td colspan="<?= $jml_kolom ?>" style="border:none; height:8px;"></td></tr>
    <!-- Header kolom -->
    <tr>
        <th>NO</th>
        <th>Tahun</th>
        <th>Nama Wilayah</th>
        <?php foreach ($cols as $label): ?>
        <th><?= $label ?></th>
        <?php endforeach; ?>
    </tr>
    <!-- Baris data -->
    <?php
    $no = 1;
    foreach ($rows as $r):
        $wilayah = '';
        if (!empty($r->Nama_Kecamatan)) $wilayah .= $r->Nama_Kecamatan;
        if (!empty($r->Nama_Desa)) $wilayah .= ($wilayah ? ' / ' : '') . $r->Nama_Desa;
        if (!empty($r->nama_dusun)) $wilayah .= ($wilayah ? ' / ' : '') . $r->nama_dusun;
        if (!empty($r->rw)) $wilayah .= ($wilayah ? ' / RW ' : 'RW ') . $r->rw;
        if (!empty($r->rt)) $wilayah .= ($wilayah ? ' / RT ' : 'RT ') . $r->rt;
    ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= isset($r->date_year) ? $r->date_year : '' ?></td>
        <td class="data-text"><?= $wilayah ?></td>
        <?php foreach ($cols as $col => $label): ?>
        <td class="data-text"><?= isset($r->{$col}) ? $r->{$col} : '' ?></td>
        <?php endforeach; ?>
    </tr>
    <?php endforeach; ?>
</table>
</body></html>
