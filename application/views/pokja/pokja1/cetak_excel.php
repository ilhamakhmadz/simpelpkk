<?php
/**
 * View cetak Excel POKJA I - format sesuai template resmi.
 * Kolom: NO | Nama Wilayah | Jml. Kader | 6 Program × 4 sub-kolom = 27 kolom
 */
header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Content-Disposition: attachment; filename=\"pokja1_kegiatan_" . (isset($tahun) ? $tahun : '') . ".xls\"");

$tahun = isset($tahun) ? $tahun : date('Y');
$level = isset($level) ? $level : 'desa';

$prog_list = array(
    'kisah' => 'KISAH',
    'krisan' => 'KRISAN',
    'kilas' => 'KILAS',
    'kiat' => 'KIAT',
    'kisak' => 'KISAK',
    'pkbn' => 'PKBN'
);
$sub_headers = array('Kegiatan', 'Vol. Keg', 'Metode', 'Jml. Sasaran');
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
    <tr><td colspan="27" class="title" style="text-decoration:underline; font-size:16px; padding:10px;"><b>DATA KEGIATAN POKJA I</b></td></tr>
    <tr><td colspan="27" style="border:none; height:10px;"></td></tr>
    <!-- Info TP PKK & Tahun -->
    <tr>
        <td colspan="4" class="info" style="border:none;">TP PKK</td>
        <td colspan="5" class="info" style="border:none;">:</td>
        <td colspan="18" class="info" style="border:none;"><?= isset($nama_pkk) ? $nama_pkk : '........................................' ?></td>
    </tr>
    <tr>
        <td colspan="4" class="info" style="border:none;">TAHUN</td>
        <td colspan="5" class="info" style="border:none;">:</td>
        <td colspan="18" class="info" style="border:none;"><?= $tahun ?></td>
    </tr>
    <tr><td colspan="27" style="border:none; height:10px;"></td></tr>
    <!-- Section header -->
    <tr><td colspan="27" class="section" style="border:none; font-size:13px;"><b>POKJA I</b></td></tr>
    <!-- Header Row 1: Penghayatan... spanning programs -->
    <tr>
        <th rowspan="3" width="30">NO</th>
        <th rowspan="3" width="120">Nama Wilayah<br/><small>(Dusun/Desa/Kel/Kec/Kab/Kota/Prov)</small></th>
        <th rowspan="3" width="50">Jml.<br/>Kader</th>
        <th colspan="24">Penghayatan dan Pengamalan Pancasila dan Gotong Royong</th>
    </tr>
    <!-- Header Row 2: Program names -->
    <tr>
        <?php foreach ($prog_list as $label): ?>
        <th colspan="4"><?= $label ?></th>
        <?php endforeach; ?>
    </tr>
    <!-- Header Row 3: Sub columns -->
    <tr>
        <?php for ($p = 0; $p < 6; $p++): foreach ($sub_headers as $sh): ?>
        <th><?= $sh ?></th>
        <?php endforeach; endfor; ?>
    </tr>
    <!-- Column numbers -->
    <tr>
        <td>1</td><td>2</td><td>3</td>
        <?php for ($i = 4; $i <= 27; $i++): ?><td><?= $i ?></td><?php endfor; ?>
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
        $jml_kader = (int)$r->kader_pkbn + (int)$r->kader_pkdrt + (int)$r->kader_polaasuh;
    ?>
    <tr>
        <td class="data-num"><?= $no++ ?></td>
        <td class="data-text"><?= $wilayah ?></td>
        <td class="data-num"><?= $jml_kader ?></td>
        <?php foreach ($prog_list as $key => $label): ?>
        <td class="data-text"><?= isset($r->{$key.'_kegiatan'}) ? $r->{$key.'_kegiatan'} : '' ?></td>
        <td class="data-num"><?= isset($r->{$key.'_vol_keg'}) ? $r->{$key.'_vol_keg'} : 0 ?></td>
        <td class="data-text"><?= isset($r->{$key.'_metode'}) ? $r->{$key.'_metode'} : '' ?></td>
        <td class="data-num"><?= isset($r->{$key.'_jml_sasaran'}) ? $r->{$key.'_jml_sasaran'} : 0 ?></td>
        <?php endforeach; ?>
    </tr>
    <?php endforeach; ?>
</table>
</body></html>
