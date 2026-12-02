<?php
/**
 * View cetak PDF (print-ready) POKJA IV - format sesuai template "DATA KEGIATAN PKK POKJA IV".
 * Total 27 kolom. Field yang tidak masuk format (kader_penyuluhan_narkoba,
 * kes_posyandu_terintegrasi, kes_posyandu_klp, kes_posyandu_lansia_anggota,
 * kes_posyandu_lansia_kartu_gratis, keterangan) tidak ditampilkan.
 */
$tahun = isset($tahun) ? $tahun : date('Y');
$level = isset($level) ? $level : 'desa';

$data_cols = array(
    'kader_kesling', 'kader_gizi', 'kader_kb', 'kader_phbs', 'kader_posyandu',
    'kes_posyandu_jml', 'imunisasi_bayi_balita', 'pkg', 'tbc',
    'rumah_jamban', 'rumah_spai', 'rumah_pembuangan_sampah', 'jml_mck',
    'krt_pdam', 'krt_sumur', 'krt_lainnya',
    'jum_pus', 'jum_wus', 'akseptor_kb_l', 'akseptor_kb_p', 'pnya_tab_keluarga', 'kk_asuransi_kesehatan',
    'prog_kesehatan', 'prog_kelestarian', 'prog_perencanaan_sehat',
);
$total_kolom = 2 + count($data_cols); // 27
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Kegiatan POKJA IV - <?= $tahun ?></title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; font-size: 9pt; padding: 15px; }
        .no-print { text-align: right; margin-bottom: 10px; }
        .no-print button { padding: 6px 16px; font-size: 11pt; cursor: pointer; }
        .title { text-align: center; font-size: 14pt; font-weight: bold; text-decoration: underline; margin-bottom: 5px; }
        .info-line { margin: 2px 0; font-size: 11pt; font-weight: bold; padding-left: 40px; }
        .info-line span { display: inline-block; width: 80px; }
        .section-label { font-weight: bold; font-size: 11pt; margin: 10px 0 4px 0; }
        table { border-collapse: collapse; width: 100%; margin-top: 4px; }
        th, td { border: 1px solid #000; padding: 2px 2px; text-align: center; vertical-align: middle; font-size: 6.5pt; }
        th { background: #f0f0f0; font-weight: bold; }
        .col-no { width: 18px; }
        .col-wilayah { width: 90px; text-align: left; }
        .data-text { text-align: left; }
        @media print {
            .no-print { display: none; }
            @page { size: A4 landscape; margin: 6mm; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()">Cetak / Print</button>
    </div>

    <div class="title">DATA KEGIATAN PKK</div>

    <div style="margin-top:12px;">
        <div class="info-line"><span>TP PKK</span> : <?= isset($nama_pkk) ? htmlspecialchars($nama_pkk) : '.............................................................' ?></div>
        <div class="info-line"><span>TAHUN</span> : <?= $tahun ?></div>
    </div>

    <div class="section-label">POKJA IV - Kesehatan, Kelestarian Lingkungan Hidup, Perencanaan Sehat, Program Unggulan (GKSTTB)</div>

    <table>
        <thead>
            <!-- Row 1 -->
            <tr>
                <th rowspan="4" class="col-no">NO</th>
                <th rowspan="4" class="col-wilayah">NAMA WILAYAH<br/><small>(DUSUN/DESA/KEL/KEC/KAB/K)</small></th>
                <th colspan="9">KESEHATAN</th>
                <th colspan="7">KELESTARIAN LINGKUNGAN HIDUP</th>
                <th colspan="6">PERENCANAAN SEHAT</th>
                <th colspan="3">PROGRAM UNGGULAN / GKSTTB</th>
            </tr>
            <!-- Row 2 -->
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
            <!-- Row 3 -->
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
            <!-- Row 4 -->
            <tr>
                <th>GIZI</th>
                <th>KELUARGA / KB</th>
                <th>PHBS</th>
                <th>POSYANDU</th>
            </tr>
            <!-- Row 5: column numbers -->
            <tr style="font-size:6pt; background:#fafafa;">
                <?php for ($i = 1; $i <= $total_kolom; $i++): ?><td><?= $i ?></td><?php endfor; ?>
            </tr>
        </thead>
        <tbody>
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
                <td><?= $no++ ?></td>
                <td class="data-text"><?= htmlspecialchars($wilayah) ?></td>
                <?php foreach ($data_cols as $col): $val = isset($r->{$col}) ? $r->{$col} : ''; ?>
                <td><?= $val !== '' ? htmlspecialchars($val) : 0 ?></td>
                <?php endforeach; ?>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
