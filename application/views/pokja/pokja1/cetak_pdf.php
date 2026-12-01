<?php
/**
 * View cetak PDF (print-ready) POKJA I - format sesuai template resmi.
 * Kolom: NO | Nama Wilayah | Jml. Kader | 6 Program × 4 sub-kolom = 27 kolom
 */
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
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Kegiatan POKJA I - <?= $tahun ?></title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; font-size: 9pt; padding: 15px; }
        .no-print { text-align: right; margin-bottom: 10px; }
        .no-print button { padding: 6px 16px; font-size: 11pt; cursor: pointer; }
        .title { text-align: center; font-size: 14pt; font-weight: bold; text-decoration: underline; margin-bottom: 5px; }
        .info-line { margin: 2px 0; font-size: 11pt; font-weight: bold; padding-left: 60px; }
        .info-line span { display: inline-block; width: 80px; }
        .section-label { font-weight: bold; font-size: 11pt; margin: 10px 0 4px 0; }
        table { border-collapse: collapse; width: 100%; margin-top: 4px; }
        th, td { border: 1px solid #000; padding: 2px 3px; text-align: center; vertical-align: middle; font-size: 7.5pt; }
        th { background: #f0f0f0; font-weight: bold; }
        .col-no { width: 20px; }
        .col-wilayah { width: 100px; text-align: left; }
        .col-kader { width: 30px; }
        .data-text { text-align: left; }
        @media print {
            .no-print { display: none; }
            @page { size: landscape; margin: 8mm; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()">Cetak / Print</button>
    </div>

    <div class="title">DATA KEGIATAN POKJA I</div>

    <div style="margin-top:12px;">
        <div class="info-line"><span>TP PKK</span> : <?= isset($nama_pkk) ? htmlspecialchars($nama_pkk) : '.............................................................' ?></div>
        <div class="info-line"><span>TAHUN</span> : <?= $tahun ?></div>
    </div>

    <div class="section-label">POKJA I</div>

    <table>
        <thead>
            <!-- Row 1: Main headers + spanning "Penghayatan..." -->
            <tr>
                <th rowspan="3" class="col-no">NO</th>
                <th rowspan="3" class="col-wilayah">Nama Wilayah<br/><small>(Dusun/Desa/Kel/Kec/Kab/Kota/Prov)</small></th>
                <th rowspan="3" class="col-kader">Jml.<br/>Kader</th>
                <th colspan="24">Penghayatan dan Pengamalan Pancasila dan Gotong Royong</th>
            </tr>
            <!-- Row 2: Program names -->
            <tr>
                <?php foreach ($prog_list as $label): ?>
                <th colspan="4"><?= $label ?></th>
                <?php endforeach; ?>
            </tr>
            <!-- Row 3: Sub column headers -->
            <tr>
                <?php for ($p = 0; $p < 6; $p++): foreach ($sub_headers as $sh): ?>
                <th><?= $sh ?></th>
                <?php endforeach; endfor; ?>
            </tr>
            <!-- Row 4: Column numbers -->
            <tr style="font-size:7pt; background:#fafafa;">
                <td>1</td><td>2</td><td>3</td>
                <?php for ($i = 4; $i <= 27; $i++): ?><td><?= $i ?></td><?php endfor; ?>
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
                $jml_kader = (int)$r->kader_pkbn + (int)$r->kader_pkdrt + (int)$r->kader_polaasuh;
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td class="data-text"><?= htmlspecialchars($wilayah) ?></td>
                <td><?= $jml_kader ?></td>
                <?php foreach ($prog_list as $key => $label): ?>
                <td class="data-text"><?= htmlspecialchars($r->{$key.'_kegiatan'} ?? '') ?></td>
                <td><?= (int)($r->{$key.'_vol_keg'} ?? 0) ?></td>
                <td class="data-text"><?= htmlspecialchars($r->{$key.'_metode'} ?? '') ?></td>
                <td><?= (int)($r->{$key.'_jml_sasaran'} ?? 0) ?></td>
                <?php endforeach; ?>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
