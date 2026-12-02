<?php
/**
 * View cetak Excel POKJA IV - format sesuai template "DATA KEGIATAN PKK POKJA IV".
 * Total 27 kolom: NO | Nama Wilayah |
 *  KESEHATAN (9): Kader Kesehatan(1) + Kader Yang Ada(4) + Posyandu/Imunisasi/PKG/TBC(4)
 *  KELESTARIAN LINGKUNGAN HIDUP (7): Rumah(3) + MCK(1) + KRT Air(3)
 *  PERENCANAAN SEHAT (6): PUS + WUS + Akseptor KB(2) + Tabungan + Asuransi
 *  PROGRAM UNGGULAN / GKSTTB (3)
 * Field kader_penyuluhan_narkoba, kes_posyandu_terintegrasi, kes_posyandu_klp,
 * kes_posyandu_lansia_anggota, kes_posyandu_lansia_kartu_gratis, keterangan tidak masuk format => tidak ditampilkan.
 */
header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Content-Disposition: attachment; filename=\"pokja4_kegiatan_" . (isset($tahun) ? $tahun : '') . ".xls\"");

$tahun = isset($tahun) ? $tahun : date('Y');
$level = isset($level) ? $level : 'desa';

// Urutan 25 kolom data (tanpa NO & Nama Wilayah) => total 27 kolom
$data_cols = array(
    // KESEHATAN - JUMLAH KADER
    'kader_kesling', 'kader_gizi', 'kader_kb', 'kader_phbs', 'kader_posyandu',
    // KESEHATAN - Posyandu, Imunisasi, PKG, TBC
    'kes_posyandu_jml', 'imunisasi_bayi_balita', 'pkg', 'tbc',
    // KELESTARIAN - JUMLAH RUMAH, MCK, JUMLAH KRT AIR
    'rumah_jamban', 'rumah_spai', 'rumah_pembuangan_sampah', 'jml_mck',
    'krt_pdam', 'krt_sumur', 'krt_lainnya',
    // PERENCANAAN SEHAT
    'jum_pus', 'jum_wus', 'akseptor_kb_l', 'akseptor_kb_p', 'pnya_tab_keluarga', 'kk_asuransi_kesehatan',
    // PROGRAM UNGGULAN / GKSTTB
    'prog_kesehatan', 'prog_kelestarian', 'prog_perencanaan_sehat',
);
$total_kolom = 2 + count($data_cols); // 27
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
    <tr><td colspan="<?= $total_kolom ?>" class="section" style="border:none; font-size:13px;"><b>POKJA IV - Kesehatan, Kelestarian Lingkungan Hidup, Perencanaan Sehat, Program Unggulan (GKSTTB)</b></td></tr>
    <!-- Header Row 1 -->
    <tr>
        <th rowspan="4" width="30">NO</th>
        <th rowspan="4" width="120">NAMA WILAYAH<br/><small>(DUSUN/DESA/KEL/KEC/KAB/K)</small></th>
        <th colspan="9">KESEHATAN</th>
        <th colspan="7">KELESTARIAN LINGKUNGAN HIDUP</th>
        <th colspan="6">PERENCANAAN SEHAT</th>
        <th colspan="3">PROGRAM UNGGULAN / GKSTTB</th>
    </tr>
    <!-- Header Row 2 -->
    <tr>
        <th colspan="5">JUMLAH KADER</th>
        <th rowspan="3">POSYANDU</th>
        <th rowspan="3">IMUNISASI / VAKSINASI BAYI/BALITA</th>
        <th rowspan="3">PKG</th>
        <th rowspan="3">TBC</th>
        <th colspan="3">JUMLAH RUMAH</th>
        <th rowspan="3">MCK</th>
        <th colspan="3">JUMLAH KRT AIR</th>
        <th rowspan="3">PUS</th>
        <th rowspan="3">WUS</th>
        <th colspan="2">JUMLAH AKSEPTOR KB</th>
        <th rowspan="3">TABUNGAN KELUARGA</th>
        <th rowspan="3">ASURANSI KESEHATAN</th>
        <th rowspan="3">KESEHATAN</th>
        <th rowspan="3">KELESTARIAN</th>
        <th rowspan="3">PERENCANAAN</th>
    </tr>
    <!-- Header Row 3 -->
    <tr>
        <th rowspan="2">KADER KESEHATAN</th>
        <th colspan="4">KADER YANG ADA</th>
        <th rowspan="2">JAMBAN</th>
        <th rowspan="2">SPAL</th>
        <th rowspan="2">TEMPAT SAMPAH</th>
        <th rowspan="2">PDAM</th>
        <th rowspan="2">SUMUR</th>
        <th rowspan="2">LAINNYA</th>
        <th rowspan="2">L</th>
        <th rowspan="2">P</th>
    </tr>
    <!-- Header Row 4 -->
    <tr>
        <th>GIZI</th>
        <th>KELUARGA / KB</th>
        <th>PHBS</th>
        <th>POSYANDU</th>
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
        <td class="data-num"><?= $val !== '' ? $val : 0 ?></td>
        <?php endforeach; ?>
    </tr>
    <?php endforeach; ?>
</table>
</body></html>
