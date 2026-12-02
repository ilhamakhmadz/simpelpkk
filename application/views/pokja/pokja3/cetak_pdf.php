<?php
/**
 * View cetak PDF (print-ready) POKJA III - format sesuai template "DATA KEGIATAN PKK POKJA III".
 * Total 20 kolom: NO | Nama Wilayah | Jumlah Kader(3) | Pangan(9) | Jumlah Industri(3) | Papan(2) | Keterangan.
 */
$tahun = isset($tahun) ? $tahun : date('Y');
$level = isset($level) ? $level : 'desa';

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
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Kegiatan POKJA III - <?= $tahun ?></title>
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
        th, td { border: 1px solid #000; padding: 2px 2px; text-align: center; vertical-align: middle; font-size: 7pt; }
        th { background: #f0f0f0; font-weight: bold; }
        .col-no { width: 18px; }
        .col-wilayah { width: 100px; text-align: left; }
        .col-ket { width: 100px; text-align: left; }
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

    <div class="section-label">POKJA III - Pangan, Sandang &amp; Papan</div>

    <table>
        <thead>
            <!-- Row 1 -->
            <tr>
                <th rowspan="3" class="col-no">NO</th>
                <th rowspan="3" class="col-wilayah">NAMA WILAYAH<br/><small>(DUSUN/DESA/KEL/KEC/KAB/K)</small></th>
                <th colspan="3">JUMLAH KADER</th>
                <th colspan="9">PANGAN</th>
                <th colspan="3">JUMLAH INDUSTRI</th>
                <th colspan="2">PAPAN</th>
                <th rowspan="3" class="col-ket">KETERANGAN</th>
            </tr>
            <!-- Row 2 -->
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
            <!-- Row 3 -->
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
            <!-- Row 4: column numbers -->
            <tr style="font-size:6.5pt; background:#fafafa;">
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
                <?php if ($col === 'keterangan'): ?>
                <td class="data-text"><?= htmlspecialchars($val) ?></td>
                <?php else: ?>
                <td><?= $val !== '' ? htmlspecialchars($val) : 0 ?></td>
                <?php endif; ?>
                <?php endforeach; ?>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
