<?php
/**
 * View cetak Excel POKJA II - format sesuai template "DATA KEGIATAN PKK POKJA II".
 * Total 36 kolom: NO | Nama Wilayah | ... | KET.
 * Catatan: kolom BKB "Jml. Ibu" & "Peserta" digabung menjadi 1 (bkbibupeserta).
 */
header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Content-Disposition: attachment; filename=\"pokja2_kegiatan_" . (isset($tahun) ? $tahun : '') . ".xls\"");

$tahun = isset($tahun) ? $tahun : date('Y');
$level = isset($level) ? $level : 'desa';

// Urutan 34 kolom data (tanpa NO & Nama Wilayah) => total 36 kolom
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
    <tr><td colspan="<?= $total_kolom ?>" class="title" style="text-decoration:underline; font-size:16px; padding:10px;"><b>DATA KEGIATAN PKK POKJA II</b></td></tr>
    <tr><td colspan="<?= $total_kolom ?>" style="border:none; height:10px;"></td></tr>
    <!-- Info TP PKK & Tahun -->
    <tr>
        <td colspan="4" class="info" style="border:none;">TP PKK</td>
        <td colspan="5" class="info" style="border:none;">:</td>
        <td colspan="<?= $total_kolom - 9 ?>" class="info" style="border:none;"><?= isset($nama_pkk) ? $nama_pkk : '........................................' ?></td>
    </tr>
    <tr>
        <td colspan="4" class="info" style="border:none;">TAHUN</td>
        <td colspan="5" class="info" style="border:none;">:</td>
        <td colspan="<?= $total_kolom - 9 ?>" class="info" style="border:none;"><?= $tahun ?></td>
    </tr>
    <tr><td colspan="<?= $total_kolom ?>" style="border:none; height:10px;"></td></tr>
    <tr><td colspan="<?= $total_kolom ?>" class="section" style="border:none; font-size:13px;"><b>POKJA II - Pendidikan, Keterampilan, Koperasi &amp; Keamanan Pangan</b></td></tr>
    <!-- Header Row 1 -->
    <tr>
        <th rowspan="3" width="30">NO</th>
        <th rowspan="3" width="120">Nama Wilayah<br/><small>(Dusun/Desa/Kel/Kec/Kab/Kota/Prov)</small></th>
        <th rowspan="3" width="40">Buta<br/>Huruf</th>
        <th colspan="8">KELOMPOK BELAJAR / KEAKSARAAN</th>
        <th rowspan="3" width="40">PAUD<br/>Sejenis</th>
        <th rowspan="3" width="40">Taman<br/>Bacaan</th>
        <th colspan="4">BINA KELUARGA BALITA (BKB)</th>
        <th colspan="5">KADER KHUSUS</th>
        <th colspan="3">JUMLAH KADER DILATIH</th>
        <th colspan="8">RA KOPERASI / USAHA BERSAMA / UP2K</th>
        <th colspan="2">KOPERASI BERBADAN HUKUM</th>
        <th rowspan="3" width="120">KET.</th>
    </tr>
    <!-- Header Row 2 -->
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
    <!-- Header Row 3 -->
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
