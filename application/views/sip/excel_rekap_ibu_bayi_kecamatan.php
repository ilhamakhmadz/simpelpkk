<?php echo chr(0xEF) . chr(0xBB) . chr(0xBF); // BOM UTF-8 ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        table { border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 3px 5px; text-align: center; vertical-align: middle; font-size: 9pt; }
        th { background-color: #d9e1f2; font-weight: bold; }
        .text-left { text-align: left; }
        .bold { font-weight: bold; }
        tfoot th { background-color: #bdd7ee; }
    </style>
</head>
<body>
<?php
// Jenjang laporan: 'kabupaten' = satu tabel berbaris kecamatan,
// 'kecamatan' = rekap satu kecamatan berbaris desa/kelurahan.
$jenjang = (isset($jenjang_rekap) && $jenjang_rekap === 'kabupaten') ? 'kabupaten' : 'kecamatan';
// Jenjang kabupaten menambah satu kolom JUMLAH DESA di depan kolom dusun.
$n_kolom = ($jenjang === 'kabupaten') ? 20 : 19;
// Satu halaman rekap per kecamatan saat "Semua Kecamatan" dipilih dari halaman Catatan.
$cetak = !empty($cetak_units) ? $cetak_units : array(array(
    'nama_kecamatan' => $info_kec ? $info_kec->Nama_Kecamatan : '',
    'nama_bulan'     => $nama_bulan,
    'tahun'          => $tahun,
    'rows'           => !empty($rekap_kecamatan) ? $rekap_kecamatan : array()
));
$total_cetak = count($cetak);
foreach ($cetak as $idx_cetak => $unit):
    $info_kec = (object) array('Nama_Kecamatan' => $unit['nama_kecamatan']);
    $nama_bulan = $unit['nama_bulan'];
    $tahun = $unit['tahun'];
    $rekap_kecamatan = $unit['rows'];
?>
<table style="<?php echo $idx_cetak > 0 ? 'page-break-before: always;' : ''; ?>">
    <tr>
        <td colspan="<?php echo $n_kolom; ?>" class="bold" style="text-align:center; font-size:11pt;">REKAPITULASI DATA/BUKU CATATAN</td>
    </tr>
    <tr>
        <td colspan="<?php echo $n_kolom; ?>" class="bold" style="text-align:center; font-size:11pt;">IBU HAMIL, MELAHIRKAN, NIFAS, IBU MENINGGAL, KELAHIRAN BAYI, BAYI MENINGGAL DAN KEMATIAN BALITA PADA TINGKAT TP PKK <?php echo $jenjang === 'kabupaten' ? 'KABUPATEN' : 'KECAMATAN'; ?></td>
    </tr>
    <tr><td colspan="<?php echo $n_kolom; ?>" style="border:none;"></td></tr>
    <tr>
        <td colspan="<?php echo $n_kolom; ?>" style="text-align:center; border:none; font-weight:bold;">BULAN : <?php echo strtoupper($nama_bulan); ?></td>
    </tr>
    <tr>
        <td colspan="<?php echo $n_kolom; ?>" style="text-align:center; border:none; font-weight:bold;">TAHUN : <?php echo $tahun; ?></td>
    </tr>
    <tr><td colspan="<?php echo $n_kolom; ?>" style="border:none;"></td></tr>
    <tr>
        <td colspan="6" class="text-left" style="border:none; font-weight:bold;">KAB/ KOTA</td>
        <td style="border:none;">:</td>
        <td colspan="<?php echo $n_kolom - 7; ?>" class="text-left" style="border:none;">KABUPATEN BANDUNG</td>
    </tr>
    <tr>
        <td colspan="6" class="text-left" style="border:none; font-weight:bold;">KECAMATAN</td>
        <td style="border:none;">:</td>
        <td colspan="<?php echo $n_kolom - 7; ?>" class="text-left" style="border:none;"><?php echo $jenjang === 'kabupaten' ? 'SE-KABUPATEN BANDUNG' : htmlspecialchars(strtoupper($info_kec ? $info_kec->Nama_Kecamatan : '-')); ?></td>
    </tr>
    <tr>
        <td colspan="6" class="text-left" style="border:none; font-weight:bold;">PROVINSI</td>
        <td style="border:none;">:</td>
        <td colspan="<?php echo $n_kolom - 7; ?>" class="text-left" style="border:none;">JAWA BARAT</td>
    </tr>
    <?php if ($total_cetak > 1): ?>
    <tr><td colspan="<?php echo $n_kolom; ?>" style="text-align:center; font-weight:normal;">Halaman <?php echo $idx_cetak + 1; ?> dari <?php echo $total_cetak; ?> kecamatan.</td></tr>
    <?php endif; ?>
    <tr><td colspan="<?php echo $n_kolom; ?>"></td></tr>

    <!-- Header Kolom -->
    <thead>
        <tr>
            <th rowspan="3">NO</th>
            <th rowspan="3"><?php echo $jenjang === 'kabupaten' ? 'NAMA KECAMATAN' : 'NAMA DESA/ KEL'; ?></th>
            <?php if ($jenjang === 'kabupaten'): ?>
            <th rowspan="3">DESA</th>
            <?php endif; ?>
            <th colspan="4">JUMLAH</th>
            <th colspan="4">JUMLAH IBU</th>
            <th colspan="6">JUMLAH BAYI</th>
            <th colspan="2" rowspan="2">JML BALITA MENINGGAL</th>
            <th rowspan="3">KETERANGAN</th>
        </tr>
        <tr>
            <th rowspan="2">DUSUN/LINGK</th>
            <th rowspan="2">RW</th>
            <th rowspan="2">RT</th>
            <th rowspan="2">DASA WISMA</th>
            <th rowspan="2">HAMIL</th>
            <th rowspan="2">MELAHIRKAN</th>
            <th rowspan="2">NIFAS</th>
            <th rowspan="2">MENINGGAL</th>
            <th colspan="2">LAHIR</th>
            <th colspan="2">AKTE KELAHIRAN</th>
            <th colspan="2">MENINGGAL</th>
        </tr>
        <tr>
            <th>L</th><th>P</th>
            <th>ADA</th><th>TIDAK ADA</th>
            <th>L</th><th>P</th>
            <th>L</th><th>P</th>
        </tr>
        <tr>
            <?php for ($c = 1; $c <= $n_kolom; $c++): ?>
                <th><?php echo $c; ?></th>
            <?php endfor; ?>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($rekap_kecamatan)): $no = 1;
            $t_dusun=0; $t_rw=0; $t_rt=0; $t_dsw=0; $t_desa=0;
            $t_ih=0; $t_imel=0; $t_inif=0; $t_imen=0;
            $t_bl=0; $t_bp=0; $t_aa=0; $t_at=0;
            $t_bml=0; $t_bmp=0; $t_bal_l=0; $t_bal_p=0;
            foreach ($rekap_kecamatan as $r):
                $t_desa += isset($r->jml_desa) ? $r->jml_desa : 0;
                $t_dusun += $r->jml_dusun; $t_rw += $r->jml_rw; $t_rt += $r->jml_rt; $t_dsw += $r->jml_dasawisma;
                $t_ih += $r->ibu_hamil; $t_imel += $r->ibu_melahirkan; $t_inif += $r->ibu_nifas; $t_imen += $r->ibu_meninggal;
                $t_bl += $r->bayi_lahir_l; $t_bp += $r->bayi_lahir_p; $t_aa += $r->bayi_akte_ada; $t_at += $r->bayi_akte_tidak;
                $t_bml += $r->bayi_meninggal_l; $t_bmp += $r->bayi_meninggal_p;
                $t_bal_l += $r->balita_meninggal_l; $t_bal_p += $r->balita_meninggal_p;
        ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td class="text-left bold"><?php echo htmlspecialchars($jenjang === 'kabupaten' ? $r->Nama_Kecamatan : $r->Nama_Desa); ?></td>
                <?php if ($jenjang === 'kabupaten'): ?>
                <td><?php echo $r->jml_desa; ?></td>
                <?php endif; ?>
                <td><?php echo $r->jml_dusun; ?></td>
                <td><?php echo $r->jml_rw; ?></td>
                <td><?php echo $r->jml_rt; ?></td>
                <td><?php echo $r->jml_dasawisma; ?></td>
                <td><?php echo $r->ibu_hamil; ?></td>
                <td><?php echo $r->ibu_melahirkan; ?></td>
                <td><?php echo $r->ibu_nifas; ?></td>
                <td><?php echo $r->ibu_meninggal; ?></td>
                <td><?php echo $r->bayi_lahir_l; ?></td>
                <td><?php echo $r->bayi_lahir_p; ?></td>
                <td><?php echo $r->bayi_akte_ada; ?></td>
                <td><?php echo $r->bayi_akte_tidak; ?></td>
                <td><?php echo $r->bayi_meninggal_l; ?></td>
                <td><?php echo $r->bayi_meninggal_p; ?></td>
                <td><?php echo $r->balita_meninggal_l; ?></td>
                <td><?php echo $r->balita_meninggal_p; ?></td>
                <td class="text-left"><?php echo htmlspecialchars($r->keterangan ? $r->keterangan : '-'); ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr>
            <th colspan="2">JUMLAH</th>
            <?php if ($jenjang === 'kabupaten'): ?>
            <th><?php echo $t_desa; ?></th>
            <?php endif; ?>
            <th><?php echo $t_dusun; ?></th>
            <th><?php echo $t_rw; ?></th>
            <th><?php echo $t_rt; ?></th>
            <th><?php echo $t_dsw; ?></th>
            <th><?php echo $t_ih; ?></th>
            <th><?php echo $t_imel; ?></th>
            <th><?php echo $t_inif; ?></th>
            <th><?php echo $t_imen; ?></th>
            <th><?php echo $t_bl; ?></th>
            <th><?php echo $t_bp; ?></th>
            <th><?php echo $t_aa; ?></th>
            <th><?php echo $t_at; ?></th>
            <th><?php echo $t_bml; ?></th>
            <th><?php echo $t_bmp; ?></th>
            <th><?php echo $t_bal_l; ?></th>
            <th><?php echo $t_bal_p; ?></th>
            <th></th>
        </tr>
    </tfoot>
    <?php else: ?>
        <tr><td colspan="<?php echo $n_kolom; ?>">Tidak ada data.</td></tr>
    <?php endif; ?>
</table>
<?php endforeach; ?>
</body>
</html>
