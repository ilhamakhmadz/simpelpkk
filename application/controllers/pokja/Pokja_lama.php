<?php

/**
 * Pokja_lama
 *
 * Menu "Kegiatan Pokja PKK (Lama)" - tampilan daftar data Pokja I-IV versi sebelum
 * penyesuaian format cetak, diambil dari TABEL LAMA (tbl_keg_pokja_X_old) berisi data
 * riil hasil import. Murni VIEW ONLY: tidak ada tombol tambah/edit/hapus.
 *
 * Daftar dimuat lewat endpoint Api_pokja_lamaX (api/pokja/Api_pokja_lamaX/{level})
 * sehingga tetap mengikuti pembatasan wilayah (region-scoping) sesuai level user.
 *
 * Tambahan: fitur UNDUH (cetak_excel & cetak_pdf) yang mengekspor SEMUA kolom data
 * lama dari tabel _old, mengikuti tab level aktif + tahun terpilih + wilayah user.
 */
class Pokja_lama extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->language('auth');
    }

    public function index()
    {
        redirect('pokja/pokja_lama/pokja1');
    }

    /** Nama tabel lama (sumber data riil) untuk sebuah Pokja. */
    private function _get_table($no)
    {
        return 'tbl_keg_pokja_' . (int) $no . '_old';
    }

    /**
     * Render satu halaman view-only untuk sebuah Pokja.
     *
     * @param int    $no pokja (1-4)
     * @param string $js path JS daftar (relatif assets/js/app/pokja/)
     */
    private function _render($no, $js)
    {
        $judul = array(1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV');
        $roman = $judul[$no];

        // Daftar tahun yang tersedia pada tabel lama (untuk dropdown unduhan).
        $years = $this->_get_years($no);

        // Tanpa tombol "Tambah Data" => read-only.
        $this->load->vars(array(
            'page_icon' => '<span class="badge badge-light-info fw-bolder px-4 py-3"><i class="fa fa-eye"></i> Hanya Lihat (Versi Lama)</span>',
            'page_title' => 'Data Kegiatan Pokja ' . $roman . ' (Lama)',
            'url_home' => '<li class="breadcrumb-item"><a href="' . base_url('dashboard/home') . '" class="text-muted text-hover-primary">Home</a></li>',
            'url_children' => '<li class="breadcrumb-item"><a href="' . base_url('pokja/pokja_lama/pokja' . $no) . '" class="text-muted text-hover-primary">Kegiatan Pokja ' . $roman . ' (Lama)</a></li>',
            'url_page' => '<li class="breadcrumb-item text-dark">Kegiatan Pokja ' . $roman . ' (Lama)</li>',
            'lama_no' => $no,
            'lama_years' => $years,
        ));

        $this->template
            ->set_css(assets_url('admin_assets/assets/plugins/custom/datatables/datatables.bundle'))
            ->set_js(assets_url('admin_assets/assets/plugins/custom/datatables/datatables.bundle.js', true))
            ->set_js(assets_url('js/app/pokja/' . $js))
            ->build('pokja/pokja_lama/pokja' . $no);
    }

    public function pokja1()
    {
        // Semua Pokja memakai JS versi lama yang mengarah ke Api_pokja_lamaX
        // (sumber data tabel *_old), bukan index.js versi aktif.
        $this->_render(1, 'pokja_lama/pokja1.js');
    }

    public function pokja2()
    {
        $this->_render(2, 'pokja_lama/pokja2.js');
    }

    public function pokja3()
    {
        $this->_render(3, 'pokja_lama/pokja3.js');
    }

    public function pokja4()
    {
        $this->_render(4, 'pokja_lama/pokja4.js');
    }

    /* =====================================================================
     *  FITUR UNDUH (versi lama): ekspor semua kolom tabel _old
     * ===================================================================== */

    /** Daftar tahun distinct pada tabel lama sesuai wilayah user (terbaru dulu). */
    private function _get_years($no)
    {
        $tbl = $this->_get_table($no);
        $this->db->distinct()->select('date_year')->from($tbl)->where('visible', 1);
        $this->_scope_region($tbl);
        $this->db->order_by('date_year', 'desc');
        $rows = $this->db->get()->result_array();
        $years = array();
        foreach ($rows as $r) {
            if (!empty($r['date_year'])) {
                $years[] = $r['date_year'];
            }
        }
        if (empty($years)) {
            $years = array(date('Y'));
        }
        return $years;
    }

    /** Pembatasan wilayah (region-scoping) pada query $this->db, sama dgn daftar lama. */
    private function _scope_region($tbl)
    {
        $lid = (int) $this->session->userdata('level_id');
        $rid = (int) $this->session->userdata('role_id');
        if ($rid == 3) {
            if ($lid >= 3 && $this->session->userdata('kec_id')) {
                $this->db->where($tbl . '.kode_kecamatan', $this->session->userdata('kec_id'));
            }
            if ($lid >= 4 && $this->session->userdata('desa_id')) {
                $this->db->where($tbl . '.kode_desa', $this->session->userdata('desa_id'));
            }
            if ($lid >= 5 && $this->session->userdata('dusun_id')) {
                $this->db->where($tbl . '.dusun', $this->session->userdata('dusun_id'));
            }
            if ($lid >= 6 && $this->session->userdata('rw')) {
                $this->db->where($tbl . '.rw', $this->session->userdata('rw'));
            }
            if ($lid >= 7 && $this->session->userdata('rt')) {
                $this->db->where($tbl . '.rt', $this->session->userdata('rt'));
            }
        }
    }

    /** Nama TP PKK sesuai wilayah login user (untuk judul dokumen). */
    private function _get_nama_pkk()
    {
        $lvl = (int) $this->session->userdata('level_id');
        $kec_id = $this->session->userdata('kec_id');
        $desa_id = $this->session->userdata('desa_id');
        $dusun_id = $this->session->userdata('dusun_id');

        if ($lvl <= 2) {
            return 'TP PKK KABUPATEN';
        }

        $nama_kec = '';
        if ($kec_id) {
            $q = $this->db->get_where('master_kecamatan', array('Kd_Kec' => $kec_id));
            if ($q->num_rows()) $nama_kec = $q->row()->Nama_Kecamatan;
        }
        if ($lvl == 3) {
            return 'TP PKK KECAMATAN ' . strtoupper($nama_kec);
        }

        $nama_desa = '';
        if ($desa_id) {
            $q = $this->db->get_where('master_desa', array('Kd_Desa' => $desa_id));
            if ($q->num_rows()) $nama_desa = $q->row()->Nama_Desa;
        }
        if ($lvl == 4) {
            return 'TP PKK DESA ' . strtoupper($nama_desa);
        }

        $nama_dusun = '';
        if ($dusun_id) {
            $q = $this->db->get_where('master_dusun', array('id' => $dusun_id));
            if ($q->num_rows()) $nama_dusun = $q->row()->dusun;
        }
        if ($lvl == 5) {
            return 'TP PKK DUSUN ' . strtoupper($nama_dusun) . ', DESA ' . strtoupper($nama_desa);
        }
        if ($lvl == 6) {
            return 'TP PKK RW ' . $this->session->userdata('rw') . ' DUSUN ' . strtoupper($nama_dusun);
        }
        return 'TP PKK RT ' . $this->session->userdata('rt') . ' RW ' . $this->session->userdata('rw');
    }

    /**
     * Peta kolom ekspor SEMUA data lama per Pokja: dbColumn => Label header.
     * Kolom keterangan selalu paling akhir.
     */
    private function _get_cetak_cols($no)
    {
        $cols = array();
        switch ((int) $no) {
            case 1:
                $cols = array(
                    'kader_pkdrt' => 'Kader PKDRT',
                    'kader_pkbn' => 'Kader PKBN',
                    'kader_polaasuh' => 'Kader Pola Asuh',
                    'pkbn_klpsimulasi' => 'PKBN Kelas Simulasi',
                    'pkbn_angg' => 'PKBN Anggota',
                    'pkdrt_klpsimulasi' => 'PKDRT Kelas Simulasi',
                    'pkdrt_angg' => 'PKDRT Anggota',
                    'polaasuh_klp' => 'Pola Asuh Kelompok',
                    'polaasuh_anggota' => 'Pola Asuh Anggota',
                    'lansia_klp' => 'Lansia Kelompok',
                    'lansia_angg' => 'Lansia Anggota',
                    'kelompok_kerjabakti' => 'Kelompok Kerja Bakti',
                    'kelompok_kematian' => 'Kelompok Kematian',
                    'kelompok_keagamaan' => 'Kelompok Keagamaan',
                    'kelompok_jimpitan' => 'Kelompok Jimpitan',
                    'kelompok_arisan' => 'Kelompok Arisan',
                );
                break;
            case 2:
                $cols = array(
                    'butahuruf' => 'Buta Huruf',
                    'paketAklpbelajar' => 'Paket A Kelompok Belajar',
                    'paketAwargabelajar' => 'Paket A Warga Belajar',
                    'paketBklpbelajar' => 'Paket B Kelompok Belajar',
                    'paketBwargabelajar' => 'Paket B Warga Belajar',
                    'paketCklpbelajar' => 'Paket C Kelompok Belajar',
                    'paketCwargabelajar' => 'Paket C Warga Belajar',
                    'kfklpbelajar' => 'KF Kelompok Belajar',
                    'kfwargabelajar' => 'KF Warga Belajar',
                    'paudsejenis' => 'PAUD Sejenis',
                    'jmltamanbacaan' => 'Jumlah Taman Bacaan',
                    'bkbklp' => 'BKB Kelompok',
                    'bkbibupeserta' => 'BKB Ibu Peserta',
                    'bkbape' => 'BKB APE',
                    'bkbsimulasi' => 'BKB Simulasi',
                    'kaderkhusus_tutorkf' => 'Kader Khusus Tutor KF',
                    'kaderkhusus_tutorpaud' => 'Kader Khusus Tutor PAUD',
                    'kaderkhusus_bkb' => 'Kader Khusus BKB',
                    'kaderkhusus_koperasi' => 'Kader Khusus Koperasi',
                    'kaderkhusus_keterampilan' => 'Kader Khusus Keterampilan',
                    'kaderdilatih_lp3pkk' => 'Kader Dilatih LP3 PKK',
                    'kaderdilatih_tpk3pkk' => 'Kader Dilatih TP K3 PKK',
                    'kaderdilatih_damaspkk' => 'Kader Dilatih DAMAS PKK',
                    'koperasi_pemula_klp' => 'Koperasi Pemula Kelompok',
                    'koperasi_pemula_peserta' => 'Koperasi Pemula Peserta',
                    'koperasi_madya_klp' => 'Koperasi Madya Kelompok',
                    'koperasi_madya_peserta' => 'Koperasi Madya Peserta',
                    'koperasi_utama_klp' => 'Koperasi Utama Kelompok',
                    'koperasi_utama_peserta' => 'Koperasi Utama Peserta',
                    'koperasi_mandiri_klp' => 'Koperasi Mandiri Kelompok',
                    'koperasi_mandiri_peserta' => 'Koperasi Mandiri Peserta',
                    'koperasi_badanhukum_klp' => 'Koperasi Badan Hukum Kelompok',
                    'koperasi_badanhukum_angg' => 'Koperasi Badan Hukum Anggota',
                );
                break;
            case 3:
                $cols = array(
                    'kader_pangan' => 'Kader Pangan',
                    'kader_sandang' => 'Kader Sandang',
                    'kader_tatalaksana_rumahtangga' => 'Kader Tatalaksana Rumah Tangga',
                    'pangan_beras' => 'Pangan Beras',
                    'pangan_nonberas' => 'Pangan Non Beras',
                    'pangan_peternakan' => 'Pangan Peternakan',
                    'pangan_perikanan' => 'Pangan Perikanan',
                    'pangan_warunghidup' => 'Pangan Warung Hidup',
                    'pangan_lumbunghidup' => 'Pangan Lumbung Hidup',
                    'pangan_toga' => 'Pangan TOGA',
                    'pangan_tanaman_keras' => 'Pangan Tanaman Keras',
                    'industri_pangan' => 'Industri Pangan',
                    'insdustri_sandang' => 'Industri Sandang',
                    'industri_jasa' => 'Industri Jasa',
                    'rumah_sehat' => 'Rumah Sehat',
                    'rumah_tidaksehat' => 'Rumah Tidak Sehat',
                );
                break;
            case 4:
                $cols = array(
                    'kader_posyandu' => 'Kader Posyandu',
                    'kader_gizi' => 'Kader Gizi',
                    'kader_kesling' => 'Kader Kesling',
                    'kader_penyuluhan_narkoba' => 'Kader Penyuluhan Narkoba',
                    'kader_phbs' => 'Kader PHBS',
                    'kader_kb' => 'Kader KB',
                    'kes_posyandu_jml' => 'Posyandu Jumlah',
                    'kes_posyandu_terintegrasi' => 'Posyandu Terintegrasi',
                    'kes_posyandu_klp' => 'Posyandu Kelompok',
                    'kes_posyandu_lansia_anggota' => 'Posyandu Lansia Anggota',
                    'kes_posyandu_lansia_kartu_gratis' => 'Posyandu Lansia Kartu Gratis',
                    'rumah_jamban' => 'Rumah Jamban',
                    'rumah_spai' => 'Rumah SPAL',
                    'rumah_pembuangan_sampah' => 'Rumah Pembuangan Sampah',
                    'jml_mck' => 'Jumlah MCK',
                    'krt_pdam' => 'KRT Air PDAM',
                    'krt_sumur' => 'KRT Air Sumur',
                    'krt_lainnya' => 'KRT Air Lainnya',
                    'jum_pus' => 'Jumlah PUS',
                    'jum_wus' => 'Jumlah WUS',
                    'akseptor_kb_l' => 'Akseptor KB L',
                    'akseptor_kb_p' => 'Akseptor KB P',
                    'pnya_tab_keluarga' => 'Punya Tabungan Keluarga',
                );
                break;
        }
        // Keterangan selalu di akhir untuk semua pokja.
        $cols['keterangan'] = 'Keterangan';
        return $cols;
    }

    /** Judul section dokumen per Pokja. */
    private function _get_judul_cetak($no)
    {
        $judul = array(1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV');
        return 'DATA KEGIATAN POKJA ' . $judul[(int) $no] . ' (VERSI LAMA)';
    }

    /**
     * Ambil baris data lama untuk diekspor.
     * @return array(array('rows'=>..., 'tahun'=>..., 'level'=>..., 'nama_pkk'=>..., 'cols'=>..., 'judul'=>...))
     */
    private function _get_cetak_data()
    {
        $no = (int) ($this->input->get('pokja') ? $this->input->get('pokja') : 1);
        if ($no < 1 || $no > 4) {
            $no = 1;
        }
        $years = $this->_get_years($no);
        $year = $this->input->get('tahun') ? $this->input->get('tahun') : $years[0];
        $level = $this->input->get('level') ? $this->input->get('level') : 'desa';

        $tbl = $this->_get_table($no);
        $this->db->select($tbl . '.*, master_kecamatan.Nama_Kecamatan, master_desa.Nama_Desa, master_dusun.dusun as nama_dusun');
        $this->db->from($tbl);
        $this->db->join('master_kecamatan', 'master_kecamatan.Kd_Kec = ' . $tbl . '.kode_kecamatan', 'left');
        $this->db->join('master_desa', 'master_desa.Kd_Desa = ' . $tbl . '.kode_desa', 'left');
        $this->db->join('master_dusun', 'master_dusun.id = ' . $tbl . '.dusun', 'left');
        $this->db->where($tbl . '.visible', 1);
        $this->db->where($tbl . '.date_year', $year);
        $this->db->where($tbl . '.level', $level);
        $this->_scope_region($tbl);
        $this->db->order_by('master_kecamatan.Nama_Kecamatan, master_desa.Nama_Desa, nama_dusun, ' . $tbl . '.rw, ' . $tbl . '.rt');

        return array(
            'rows' => $this->db->get()->result(),
            'tahun' => $year,
            'level' => $level,
            'nama_pkk' => $this->_get_nama_pkk(),
            'cols' => $this->_get_cetak_cols($no),
            'judul' => $this->_get_judul_cetak($no),
            'pokja_no' => $no,
        );
    }

    public function cetak_excel()
    {
        $data = $this->_get_cetak_data();
        $this->load->view('pokja/pokja_lama/cetak_excel', $data);
    }

    public function cetak_pdf()
    {
        $data = $this->_get_cetak_data();
        $this->load->view('pokja/pokja_lama/cetak_pdf', $data);
    }
}
