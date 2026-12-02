<?php
/**
 * View cetak Excel POKJA III - format sesuai template "DATA KEGIATAN PKK POKJA III".
 * Total 20 kolom: NO | Nama Wilayah | Jumlah Kader(3) | Pangan(9) | Jumlah Industri(3) | Papan(2) | Keterangan.
 */
header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Content-Disposition: attachment; filename=\"pokja3_kegiatan_" . (isset($tahun) ? $tahun : '') . ".xls\"");

$tahun = isset($tahun) ? $tahun : date('Y');
$level = isset($level) ? $level : 'desa';

// Urutan 18 kolom data (tanpa NO & Nama Wilayah) => total 20 kolom
$data_cols = array(
    'kader_pangan', 'kader_sandang', 'kader_tatalaksana_rumahtangga',
    'pangan_beras', 'pangan_nonberas',
    'pangan_peternakan', 'pangan_perikanan', 'pangan_warunghidup', 'pangan_lumbunghidup', 'pangan_toga', 'pangan_tanaman_keras', 'pangan_tanaman_lainnya',
    'industri_pangan', 'insdustri_sandang', 'industri_jasa',
    'rumah_sehat', 'rumah_tidaksehat',
    'keterangan',
);
$total_kolom = 2 + count($data_cols); // 20
?>
<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel">
<head><meta charset="UTF-8"><style>
    body { font-family: Arial; font-size: 11px; }
    table { border-collapse: collapse; }
    td, th { border: 1px solid #000; padding: 3px 5px; vertical-align: middle; text-align: center; }
    .title { font-size: 14px; font-weight: bold; text-align: center; border: none; }
    .info { font-size: 12px; font-weight: bold; border: none; text-align: left; }
    .section { font-weight: bold; text-align: left; border: none; font-size: 12px; }
    .data-text { text-align: left; }
    .data-num { text-align: center; }
</style></head>
<body>
<table>
    <!-- Title -->
    <tr><td colspan="<?= $total_kolom ?>" class="title" style="text-decoration:underline; font-size:16px; padding:10px;"><b>DATA KEGIATAN PKK</b></td></tr>
    <tr><td colspan="<?= $total_kolom ?>" style="border:none; height:8px;"></td></tr>
    <!-- Info TP PKK & Tahun -->
    <tr>
        <td colspan="3" class="info" style="border:none;">TP PKK</td>
        <td colspan="2" class="info" style="border:none;">:</td>
        <td colspan="<?= $total_kolom - 5 ?>" class="info" style="border:none;"><?= isset($nama_pkk) ? $nama_pkk : '............................' ?></td>
    </tr>
    <tr>
        <td colspan="3" class="info" style="border:none;">TAHUN</td>
        <td colspan="2" class="info" style="border:none;">:</td>
        <td colspan="<?= $total_kolom - 5 ?>" class="info" style="border:none;"><?= $tahun ?></td>
    </tr>
    <tr><td colspan="<?= $total_kolom ?>" style="border:none; height:8px;"></td></tr>
    <tr><td colspan="<?= $total_kolom ?>" class="section" style="border:none; font-size:13px;"><b>POKJA III - Pangan, Sandang &amp; Papan</b></td></tr>
    <!-- Header Row 1 -->
    <tr>
        <th rowspan="3" width="30">NO</th>
        <th rowspan="3" width="120">NAMA WILAYAH<br/><small>(DUSUN/DESA/KEL/KEC/KAB/K)</small></th>
        <th colspan="3">JUMLAH KADER</th>
        <th colspan="9">PANGAN</th>
        <th colspan="3">JUMLAH INDUSTRI</th>
        <th colspan="2">PAPAN</th>
        <th rowspan="3" width="120">KETERANGAN</th>
    </tr>
    <!-- Header Row 2 -->
    <tr>
        <th rowspan="2">PANGAN</th>
        <th rowspan="2">SANDANG</th>
        <th rowspan="2">TATA LAKSANA RUMAH TANGGA</th>
        <th colspan="2">MAKANAN POKOK</th>
        <th colspan="7">PEMANFAATAN PEKARANGAN / HATINYA PKK</th>
        <th rowspan="2">PANGAN</th>
        <th rowspan="2">SANDANG</th>
        <th rowspan="2">JASA</th>
        <th rowspan="2">SEHAT DAN LAYAK HUNI</th>
        <th rowspan="2">TIDAK SEHAT DAN TIDAK LAYAK HUNI</th>
    </tr>
    <!-- Header Row 3 -->
    <tr>
        <th>BERS</th>
        <th>NON BERS</th>
        <th>PETERNAKAN</th>
        <th>PERIKANAN</th>
        <th>WARUNG HIDUP</th>
        <th>LUMBUNG HIDUP</th>
        <th>TOGA</th>
        <th>TANAMAN KERAS</th>
        <th>TANAMAN LAINNYA</th>
    </tr>
    <!-- Column numbers -->
    <tr style="font-size:9px;">
        <?php for ($i = 1; $i <= $total_kolom; $i++): ?><td><?= $i ?></td><?php endfor; ?>
    </tr>
    <!-- Data rows -->
    <?php
    $no = 1;
    foreach ($rows as $r):
        $wilayah = '';
        if (!empty($r->rt)) $wilayah .= 'RT ' . $r->rt;
        if (!empty($r->rw)) $wilayah .= ($wilayah ? ' / ' : '') . 'RW ' . $r->rw;
        if (!empty($r->nama_dusun)) $wilayah .= ($wilayah ? ' / ' : '') . $r->nama_dusun;
        if (!empty($r->Nama_Desa)) $wilayah .= ($wilayah ? ' / ' : '') . $r->Nama_Desa;
        if (!empty($r->Nama_Kecamatan)) $wilayah .= ($wilayah ? ' / ' : '') . $r->Nama_Kecamatan;
    ?>
    <tr>
        <td class="data-num"><?= $no++ ?></td>
        <td class="data-text"><?= $wilayah ?></td>
        <?php foreach ($data_cols as $col): $val = isset($r->{$col}) ? $r->{$col} : ''; ?>
        <?php if ($col === 'keterangan'): ?>
        <td class="data-text"><?= $val ?></td>
        <?php else: ?>
        <td class="data-num"><?= $val !== '' ? $val : 0 ?></td>
        <?php endif; ?>
        <?php endforeach; ?>
    </tr>
    <?php endforeach; ?>
</table>
</body></html>
