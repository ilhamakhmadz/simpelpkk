<?php
/**
 * View cetak PDF (print-ready) POKJA II - format sesuai template "DATA KEGIATAN PKK POKJA II".
 * Total 36 kolom: NO | Nama Wilayah | ... | KET.
 * Catatan: kolom BKB "Jml. Ibu" & "Peserta" digabung menjadi 1 (bkbibupeserta).
 */
$tahun = isset($tahun) ? $tahun : date('Y');
$level = isset($level) ? $level : 'desa';

$data_cols = array(
    'butahuruf',
    'paketAklpbelajar', 'paketAwargabelajar',
    'paketBklpbelajar', 'paketBwargabelajar',
    'paketCklpbelajar', 'paketCwargabelajar',
    'kfklpbelajar', 'kfwargabelajar',
    'paudsejenis',
    'jmltamanbacaan',
    'bkbklp', 'bkbibupeserta', 'bkbape', 'bkbsimulasi',
    'kaderkhusus_tutorkf', 'kaderkhusus_tutorpaud', 'kaderkhusus_bkb', 'kaderkhusus_koperasi', 'kaderkhusus_keterampilan',
    'kaderdilatih_lp3pkk', 'kaderdilatih_tpk3pkk', 'kaderdilatih_damaspkk',
    'koperasi_pemula_klp', 'koperasi_pemula_peserta',
    'koperasi_madya_klp', 'koperasi_madya_peserta',
    'koperasi_utama_klp', 'koperasi_utama_peserta',
    'koperasi_mandiri_klp', 'koperasi_mandiri_peserta',
    'koperasi_badanhukum_klp', 'koperasi_badanhukum_angg',
    'keterangan',
);
$total_kolom = 2 + count($data_cols); // 36
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Kegiatan POKJA II - <?= $tahun ?></title>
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
        .col-ket { width: 90px; text-align: left; }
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

    <div class="title">DATA KEGIATAN PKK POKJA II</div>

    <div style="margin-top:12px;">
        <div class="info-line"><span>TP PKK</span> : <?= isset($nama_pkk) ? htmlspecialchars($nama_pkk) : '.............................................................' ?></div>
        <div class="info-line"><span>TAHUN</span> : <?= $tahun ?></div>
    </div>

    <div class="section-label">POKJA II - Pendidikan, Keterampilan, Koperasi &amp; Keamanan Pangan</div>

    <table>
        <thead>
            <!-- Row 1 -->
            <tr>
                <th rowspan="3" class="col-no">NO</th>
                <th rowspan="3" class="col-wilayah">Nama Wilayah<br/><small>(Dusun/Desa/Kel/Kec/Kab/Kota/Prov)</small></th>
                <th rowspan="3">Buta<br/>Huruf</th>
                <th colspan="8">KELOMPOK BELAJAR / KEAKSARAAN</th>
                <th rowspan="3">PAUD<br/>Sejenis</th>
                <th rowspan="3">Taman<br/>Bacaan</th>
                <th colspan="4">BINA KELUARGA BALITA (BKB)</th>
                <th colspan="5">KADER KHUSUS</th>
                <th colspan="3">JUMLAH KADER DILATIH</th>
                <th colspan="8">RA KOPERASI / USAHA BERSAMA / UP2K</th>
                <th colspan="2">KOPERASI BERBADAN HUKUM</th>
                <th rowspan="3" class="col-ket">KET.</th>
            </tr>
            <!-- Row 2 -->
            <tr>
                <th colspan="2">Paket A</th>
                <th colspan="2">Paket B</th>
                <th colspan="2">Paket C</th>
                <th colspan="2">Keaksaraan Fungsional</th>
                <th rowspan="2">Kel.</th>
                <th rowspan="2">Ibu Peserta</th>
                <th rowspan="2">APE (Set)</th>
                <th rowspan="2">Kel. Simulasi</th>
                <th rowspan="2">Tutor KF</th>
                <th rowspan="2">Tutor PAUD</th>
                <th rowspan="2">BKB</th>
                <th rowspan="2">Koperasi</th>
                <th rowspan="2">Keterampilan</th>
                <th rowspan="2">LP3 PKK</th>
                <th rowspan="2">TPK3 PKK</th>
                <th rowspan="2">DAMAS PKK</th>
                <th colspan="2">Pemula</th>
                <th colspan="2">Madya</th>
                <th colspan="2">Utama</th>
                <th colspan="2">Mandiri</th>
                <th rowspan="2">Kelompok</th>
                <th rowspan="2">Anggota</th>
            </tr>
            <!-- Row 3 -->
            <tr>
                <th>Kel.</th><th>Warga</th>
                <th>Kel.</th><th>Warga</th>
                <th>Kel.</th><th>Warga</th>
                <th>Kel.</th><th>Warga</th>
                <th>Kel.</th><th>Peserta</th>
                <th>Kel.</th><th>Peserta</th>
                <th>Kel.</th><th>Peserta</th>
                <th>Kel.</th><th>Peserta</th>
            </tr>
            <!-- Row 4: column numbers -->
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
