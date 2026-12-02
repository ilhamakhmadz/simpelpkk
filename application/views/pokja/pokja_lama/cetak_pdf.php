<?php
/**
 * View CETAK PDF (print-ready) - Kegiatan Pokja PKK (Lama), sumber data tabel _old.
 * Menampilkan SEMUA kolom data lama: No | Tahun | Nama Wilayah | <semua kolom>.
 */
$tahun = isset($tahun) ? $tahun : date('Y');
$level = isset($level) ? $level : 'desa';
$cols = isset($cols) ? $cols : array();
$rows = isset($rows) ? $rows : array();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title><?= isset($judul) ? $judul : 'Data Kegiatan Pokja (Versi Lama)' ?> - <?= $tahun ?></title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; font-size: 9pt; padding: 15px; }
        .no-print { text-align: right; margin-bottom: 10px; }
        .no-print button { padding: 6px 16px; font-size: 11pt; cursor: pointer; }
        .title { text-align: center; font-size: 14pt; font-weight: bold; text-decoration: underline; margin-bottom: 5px; }
        .info-line { margin: 2px 0; font-size: 11pt; font-weight: bold; padding-left: 60px; }
        .info-line span { display: inline-block; width: 110px; }
        table { border-collapse: collapse; width: 100%; margin-top: 8px; }
        th, td { border: 1px solid #000; padding: 2px 3px; text-align: center; vertical-align: middle; font-size: 7.5pt; }
        th { background: #f0f0f0; font-weight: bold; }
        .col-no { width: 22px; }
        .col-tahun { width: 40px; }
        .col-wilayah { width: 120px; text-align: left; }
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

    <div class="title"><?= isset($judul) ? $judul : 'DATA KEGIATAN POKJA (VERSI LAMA)' ?></div>

    <div style="margin-top:12px;">
        <div class="info-line"><span>TP PKK</span> : <?= isset($nama_pkk) ? htmlspecialchars($nama_pkk) : '' ?></div>
        <div class="info-line"><span>Tahun / Level</span> : <?= htmlspecialchars($tahun) ?> / <?= strtoupper($level) ?></div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="col-no">NO</th>
                <th class="col-tahun">Tahun</th>
                <th class="col-wilayah">Nama Wilayah</th>
                <?php foreach ($cols as $label): ?>
                <th><?= htmlspecialchars($label) ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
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
                <td><?= isset($r->date_year) ? htmlspecialchars($r->date_year) : '' ?></td>
                <td class="data-text"><?= htmlspecialchars($wilayah) ?></td>
                <?php foreach ($cols as $col => $label): ?>
                <td class="data-text"><?= isset($r->{$col}) ? htmlspecialchars($r->{$col}) : '' ?></td>
                <?php endforeach; ?>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
