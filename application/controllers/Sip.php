<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Sip extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Sip_model', 'sip_model');
        $this->load->model('auth/user_model', 'user_model');
        $this->load->library('session');
        $this->load->helper('url');
    }

    /**
     * Resolve wilayah kerja user + filter yang dipilih pada halaman catatan.
     *
     * Kabupaten/Provinsi (1,2) : bebas pilih kecamatan -> desa -> dusun
     * Kecamatan   (3)         : kecamatan terkunci, bebas pilih desa -> dusun
     * Desa        (4)         : kecamatan & desa terkunci, bebas pilih dusun
     * Dusun/RW/RT (5,6,7)     : mengikuti wilayah session user
     *
     * @param bool $with_bulan
     * @return array
     */
    private function resolve_scope($with_bulan = TRUE)
    {
        $level         = (int) $this->session->userdata('level_id');
        $session_kec   = $this->session->userdata('kec_id');
        $session_desa  = $this->session->userdata('desa_id');
        $session_dusun = $this->session->userdata('dusun_id');

        $scope = array(
            'user_level'         => $level,
            'selected_bulan'     => intval(date('m')),
            'selected_tahun'     => intval(date('Y')),
            'selected_kec'       => '',
            'selected_desa'      => '',
            'selected_dusun_id'  => '',
            'selected_dusun'     => '',
            'kecamatan_list'     => array(),
            'desa_list'          => array(),
            'dusun_list'         => array(),
            'info_kec'           => null,
            'info_desa'          => null,
            'can_pick_kec'       => ($level <= 2),
            'can_pick_desa'      => ($level <= 3),
            'can_pick_dusun'     => ($level <= 4 || empty($session_dusun)),
            // nilai '0' pada dropdown berarti "Semua ..."
            'all_kec'            => FALSE,
            'all_desa'           => FALSE,
            'all_bulan'          => FALSE,
            'all_tahun'          => FALSE,
        );

        // ---- Bulan ----
        if ($with_bulan) {
            $bulan = trim((string) $this->input->get_post('bulan'));
            if ($bulan === '0') {
                $scope['all_bulan'] = TRUE;
                $scope['selected_bulan'] = 0;
            } elseif ($bulan !== '' && (int) $bulan >= 1 && (int) $bulan <= 12) {
                $scope['selected_bulan'] = (int) $bulan;
            }
        }

        // ---- Tahun ----
        $tahun = trim((string) $this->input->get_post('tahun'));
        if ($tahun === '0') {
            $scope['all_tahun'] = TRUE;
            $scope['selected_tahun'] = 0;
        } elseif ($tahun !== '' && ctype_digit($tahun)) {
            $scope['selected_tahun'] = (int) $tahun;
        }

        // ---- Kecamatan ----
        if ($scope['can_pick_kec']) {
            $scope['kecamatan_list'] = $this->sip_model->get_all_kecamatan();
            $kec = trim((string) $this->input->get_post('kec_id'));
            $valid = array();
            foreach ($scope['kecamatan_list'] as $row) {
                $valid[] = $row->Kd_Kec;
            }
            if ($kec === '0') {
                $scope['all_kec'] = TRUE;
            } elseif ($kec !== '' && in_array($kec, $valid, TRUE)) {
                $scope['selected_kec'] = $kec;
            } else {
                $scope['selected_kec'] = isset($valid[0]) ? $valid[0] : '';
            }
        } else {
            $scope['selected_kec'] = $session_kec;
        }

        // ---- Desa ----
        if ($scope['all_kec']) {
            // "Semua Kecamatan" otomatis "Semua Desa" (filter desa disembunyikan)
            $scope['all_desa'] = TRUE;
        } elseif ($scope['can_pick_desa']) {
            $scope['desa_list'] = $this->sip_model->get_desa_scope($scope['selected_kec']);
            $desa = trim((string) $this->input->get_post('desa_id'));
            $valid = array();
            foreach ($scope['desa_list'] as $row) {
                $valid[] = $row->Kd_Desa;
            }
            if ($desa === '0') {
                $scope['all_desa'] = TRUE;
            } elseif ($desa !== '' && in_array($desa, $valid, TRUE)) {
                $scope['selected_desa'] = $desa;
            } else {
                $scope['selected_desa'] = isset($valid[0]) ? $valid[0] : '';
            }
        } else {
            $scope['selected_desa'] = $session_desa;
        }

        // ---- Dusun / Lingkungan ----
        $scope['dusun_list'] = $this->sip_model->get_dusun_scope($scope['selected_kec'], $scope['selected_desa']);
        $valid_dusun = array();
        foreach ($scope['dusun_list'] as $row) {
            $valid_dusun[] = $row->id;
        }
        if ($scope['can_pick_dusun']) {
            $dusun_id = trim((string) $this->input->get_post('dusun_id'));
            $scope['selected_dusun_id'] = ($dusun_id !== '' && $dusun_id !== '0' && in_array($dusun_id, $valid_dusun)) ? $dusun_id : '';
        } else {
            $scope['selected_dusun_id'] = in_array($session_dusun, $valid_dusun) ? $session_dusun : '';
        }
        if (!empty($scope['selected_dusun_id'])) {
            $dusun = $this->sip_model->get_dusun_by_id($scope['selected_dusun_id']);
            if ($dusun) {
                $scope['selected_dusun'] = trim($dusun->dusun);
                // Nama dusun sering berulang antar desa, jadi kunci induk wilayahnya
                if (empty($scope['selected_desa'])) {
                    $scope['selected_desa'] = $dusun->Kd_Desa;
                    $scope['all_desa'] = FALSE;
                }
                if (empty($scope['selected_kec'])) {
                    $scope['selected_kec'] = $dusun->Kd_Kec;
                    $scope['all_kec'] = FALSE;
                }
            }
        }

        // Daftar desa disusun ulang bila dusun barusan mengunci kecamatan
        if ($scope['can_pick_desa'] && $scope['all_kec'] === FALSE) {
            $scope['desa_list'] = $this->sip_model->get_desa_scope($scope['selected_kec']);
        }

        if (!empty($scope['selected_kec'])) {
            $scope['info_kec'] = $this->db->get_where('master_kecamatan', array('Kd_Kec' => $scope['selected_kec']))->row();
        }
        if (!empty($scope['selected_desa'])) {
            $scope['info_desa'] = $this->db->get_where('master_desa', array('Kd_Desa' => $scope['selected_desa']))->row();
            if (!$scope['info_kec'] && !$scope['all_kec'] && !empty($scope['info_desa']->Kd_Kec)) {
                $scope['selected_kec'] = $scope['info_desa']->Kd_Kec;
                $scope['info_kec'] = $this->db->get_where('master_kecamatan', array('Kd_Kec' => $scope['selected_kec']))->row();
            }
        }

        $this->tandai_scope_tampilan($scope, $with_bulan);

        return $scope;
    }

    /**
     * Lengkapi scope dengan label tampilan dan query string untuk tautan unduh/hapus.
     */
    private function tandai_scope_tampilan(&$scope, $with_bulan = TRUE)
    {
        $nama_bulan = array(
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        );

        $scope['show_col_kec']  = $scope['all_kec'];
        $scope['show_col_desa'] = $scope['all_desa'];
        $scope['is_rekap_periode'] = $scope['all_bulan'] || $scope['all_tahun'];

        $scope['label_kec']  = $scope['info_kec'] ? strtoupper($scope['info_kec']->Nama_Kecamatan) : 'SEMUA KECAMATAN';
        $scope['label_desa'] = $scope['info_desa'] ? strtoupper($scope['info_desa']->Nama_Desa) : 'SEMUA DESA / KELURAHAN';
        $scope['label_dusun'] = $scope['selected_dusun'] !== '' ? strtoupper($scope['selected_dusun']) : 'SEMUA DUSUN / LINGKUNGAN';

        if (!$with_bulan) {
            $scope['label_bulan'] = '';
        } elseif ($scope['all_bulan']) {
            $scope['label_bulan'] = 'Semua Bulan';
        } else {
            $scope['label_bulan'] = $nama_bulan[$scope['selected_bulan']];
        }
        $scope['label_tahun'] = $scope['all_tahun'] ? 'Semua Tahun' : $scope['selected_tahun'];
        $scope['label_periode'] = trim($scope['label_bulan'] . ' ' . $scope['label_tahun']);

        $scope['filter_qs'] = http_build_query(array(
            'kec_id'   => $scope['all_kec'] ? '0' : $scope['selected_kec'],
            'desa_id'  => $scope['all_desa'] ? '0' : $scope['selected_desa'],
            'dusun_id' => $scope['selected_dusun_id'],
            'bulan'    => $scope['all_bulan'] ? '0' : $scope['selected_bulan'],
            'tahun'    => $scope['all_tahun'] ? '0' : $scope['selected_tahun'],
        ));

        $bagian = array();
        if ($scope['all_kec']) {
            $bagian[] = 'Semua_Kecamatan';
        }
        if ($scope['all_desa']) {
            $bagian[] = 'Semua_Desa';
        } elseif ($scope['info_desa']) {
            $bagian[] = str_replace(' ', '_', $scope['info_desa']->Nama_Desa);
        }
        if ($scope['selected_dusun'] !== '') {
            $bagian[] = str_replace(' ', '_', $scope['selected_dusun']);
        }
        $scope['nama_wilayah_file'] = $bagian ? implode('_', $bagian) : 'Tanpa_Wilayah';
    }

    /**
     * Ambil baris data catatan sesuai scope. Bila ada filter periode "semua",
     * hasil sudah berupa satu baris rekap per dusun.
     *
     * @param array $scope
     * @param string $jenis 'ibu_bayi' | 'warga'
     * @return array
     */
    private function ambil_data_catatan($scope, $jenis)
    {
        $s = array(
            'kec_id'     => $scope['selected_kec'],
            'desa_id'    => $scope['selected_desa'],
            'nama_dusun' => $scope['selected_dusun'],
            'bulan'      => $scope['selected_bulan'],
            'tahun'      => $scope['selected_tahun'],
        );

        if ($jenis === 'ibu_bayi') {
            return $this->sip_model->get_catatan_ibu_bayi_by_scope($s);
        }

        unset($s['bulan']);
        return $this->sip_model->get_catatan_warga_by_scope($s);
    }

    /**
     * Susun unit cetak mengikuti format resmi yang berlaku pada tiap jenjang:
     *
     * - Semua Kecamatan (kabupaten/super admin/pengelola website) : satu tabel
     *   rekapitulasi berbaris kecamatan se-kabupaten, tanpa pemisahan halaman.
     * - Semua Desa dengan kecamatan terpilih : format DESA/KELURAHAN
     *   (baris = dusun), satu halaman per desa.
     * - Satu desa terpilih : format DESA/KELURAHAN satu halaman.
     *
     * Sumber baris tetap sama dengan yang ditampilkan di layar, jadi angka
     * tampilan dan hasil cetak tidak berbeda.
     *
     * @param array  $data  hasil resolve_scope() (dilewati by reference)
     * @param array  $rows  baris per dusun
     * @param string $jenis 'ibu_bayi' | 'warga'
     * @return void
     */
    private function siapkan_cetak(&$data, $rows, $jenis)
    {
        $units = array();

        if (!empty($data['all_kec']) && !empty($data['all_desa'])) {
            // Kabupaten: satu tabel berbaris kecamatan
            $kecamatan = $this->sip_model->rekap_per_kecamatan($rows, $jenis);
            $units[] = array(
                'nama_kecamatan'   => '',
                'jumlah_kecamatan' => count($kecamatan),
                'nama_bulan'       => $data['label_bulan'],
                'tahun'            => $data['label_tahun'],
                'label_periode'    => $data['label_periode'],
                'rows'             => $kecamatan
            );

            $data['cetak_format'] = 'kabupaten';
            $data['cetak_units'] = $units;
            return;
        }

        if (!empty($data['all_desa']) && empty($data['all_kec'])) {
            // Kecamatan: satu tabel gabungan berbaris desa (Lampiran 4.17b)
            $desa_rows = $this->sip_model->rekap_per_desa($rows, $jenis);
            $units[] = array(
                'nama_kecamatan'   => $data['label_kec'],
                'jumlah_kecamatan' => 1,
                'nama_bulan'       => $data['label_bulan'],
                'tahun'            => $data['label_tahun'],
                'label_periode'    => $data['label_periode'],
                'rows'             => $desa_rows
            );

            $data['cetak_format'] = 'kecamatan';
            $data['cetak_units'] = $units;
            return;
        }

        foreach ($this->sip_model->unit_cetak_desa($rows) as $u) {
            $units[] = array(
                'label_desa'     => !empty($u['nama_desa']) ? strtoupper($u['nama_desa']) : 'DESA TIDAK DIKENAL',
                'label_kec'      => !empty($u['nama_kecamatan']) ? strtoupper($u['nama_kecamatan']) : $data['label_kec'],
                'label_dusun'    => $data['label_dusun'],
                'label_bulan'    => $data['label_bulan'],
                'label_tahun'    => $data['label_tahun'],
                'label_periode'  => $data['label_periode'],
                'show_col_desa'  => FALSE,
                'show_col_kec'   => FALSE,
                'rows'           => $u['rows']
            );
        }
        if (!$units) {
            $units[] = array(
                'label_desa'    => $data['label_desa'],
                'label_kec'     => $data['label_kec'],
                'label_dusun'   => $data['label_dusun'],
                'label_bulan'   => $data['label_bulan'],
                'label_tahun'   => $data['label_tahun'],
                'label_periode' => $data['label_periode'],
                'show_col_desa' => $data['show_col_desa'],
                'show_col_kec'  => $data['show_col_kec'],
                'rows'          => array()
            );
        }

        $data['cetak_format'] = 'desa';
        $data['cetak_units'] = $units;
    }

    /**
     * Resolve scope untuk halaman rekapitulasi.
     * User kabupaten bebas pilih kecamatan atau memakai "Semua Kecamatan"
     * (baris laporan menjadi per kecamatan), user kecamatan terkunci pada
     * kecamatannya sendiri.
     *
     * @param bool $with_bulan
     * @return array
     */
    private function resolve_rekap_scope($with_bulan = TRUE)
    {
        $level       = (int) $this->session->userdata('level_id');
        $session_kec = $this->session->userdata('kec_id');

        $scope = array(
            'user_level'     => $level,
            'selected_bulan' => intval(date('m')),
            'selected_tahun' => intval(date('Y')),
            'kecamatan_list' => $this->sip_model->get_all_kecamatan(),
            'can_pick_kec'   => ($level <= 2),
            'selected_kec'   => '',
            'all_kec'        => FALSE,
            'all_bulan'      => FALSE,
            'info_kec'       => null,
        );

        if ($with_bulan) {
            $bulan = trim((string) $this->input->get_post('bulan'));
            if ($bulan === '0') {
                // nilai '0' berarti gabungan semua bulan pada tahun terpilih
                $scope['all_bulan'] = TRUE;
                $scope['selected_bulan'] = 0;
            } elseif ($bulan !== '' && (int) $bulan >= 1 && (int) $bulan <= 12) {
                $scope['selected_bulan'] = (int) $bulan;
            }
        }
        $tahun = $this->input->get_post('tahun');
        if (!empty($tahun)) {
            $scope['selected_tahun'] = intval($tahun);
        }

        if ($scope['can_pick_kec']) {
            $kec = trim((string) $this->input->get_post('kec_id'));
            $valid = array();
            foreach ($scope['kecamatan_list'] as $row) {
                $valid[] = $row->Kd_Kec;
            }
            if ($kec === '0') {
                $scope['all_kec'] = TRUE;
            } elseif ($kec !== '' && in_array($kec, $valid, TRUE)) {
                $scope['selected_kec'] = $kec;
            } else {
                $scope['selected_kec'] = isset($valid[0]) ? $valid[0] : '';
            }
        } else {
            $scope['selected_kec'] = $session_kec;
        }

        if (!empty($scope['selected_kec'])) {
            $scope['info_kec'] = $this->db->get_where('master_kecamatan', array('Kd_Kec' => $scope['selected_kec']))->row();
        }

        return $scope;
    }

    /**
     * SIP 6: Rekapitulasi Data/Buku Catatan Ibu Hamil, Melahirkan, Nifas, Bayi & Balita
     */
    public function sip6()
    {
        $this->load->vars(array(
            'page_title' => 'REKAPITULASI DATA/BUKU CATATAN IBU HAMIL, MELAHIRKAN, NIFAS, BAYI & BALITA',
            'url_home' => '<li class="breadcrumb-item"><a href="' . base_url('dashboard/home') . '" class="text-muted text-hover-primary">Home</a></li>',
            'url_page' => '<li class="breadcrumb-item text-dark">Catatan Ibu Hamil & Bayi</li>',
        ));

        $scope = $this->resolve_scope(TRUE);
        $data = $scope;

        $rows = $this->ambil_data_catatan($data, 'ibu_bayi');
        $this->siapkan_cetak($data, $rows, 'ibu_bayi');
        // Jenjang kabupaten: daftar di layar langsung rekap per kecamatan
        $data['catatan_ibu_bayi'] = ($data['cetak_format'] === 'kabupaten')
            ? $data['cetak_units'][0]['rows']
            : $rows;
        $data['master_counts'] = (object) ['jml_rw' => 0, 'jml_rt' => 0, 'jml_dasawisma' => 0];
        if (!empty($data['selected_desa'])) {
            $data['master_counts'] = $this->sip_model->get_master_wilayah_counts($data['selected_desa'], $data['selected_dusun_id']);
        }

        $data['months'] = array(
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        );

        $current_year = intval(date('Y'));
        $data['years'] = range($current_year, $current_year - 5);

        $this->template
            ->set_css(assets_url('admin_assets/assets/plugins/custom/datatables/datatables.bundle'))
            ->set_js(assets_url('admin_assets/assets/plugins/custom/datatables/datatables.bundle.js', true))
            ->build('sip/sip6', $data);
    }

    /**
     * SIP 6: Simpan / Update Catatan Ibu Hamil & Bayi
     */
    public function sip6_save()
    {
        $id = $this->input->post('id');
        $kec_id = $this->input->post('kec_id');
        $desa_id = $this->input->post('desa_id');
        $bulan = $this->input->post('bulan');
        $tahun = $this->input->post('tahun');
        $dusun_id = $this->input->post('dusun_id');

        if (empty($desa_id) || empty($bulan) || empty($tahun)) {
            $this->session->set_flashdata('error', 'Desa, Bulan, dan Tahun wajib diisi.');
            redirect("sip/sip6?kec_id={$kec_id}&desa_id={$desa_id}&dusun_id={$dusun_id}&bulan={$bulan}&tahun={$tahun}");
        }

        // Nama dusun diambil dari master bila dusun_id dipilih, agar cocok dengan filter dusun
        $nama_dusun = trim((string) $this->input->post('nama_dusun'));
        if (!empty($dusun_id)) {
            $dusun = $this->sip_model->get_dusun_by_id($dusun_id);
            if ($dusun) {
                $nama_dusun = trim($dusun->dusun);
            }
        }

        // Kode kecamatan mengikuti induk desa, bukan kiriman form
        $desa = $this->db->get_where('master_desa', array('Kd_Desa' => $desa_id))->row();
        if ($desa && !empty($desa->Kd_Kec)) {
            $kec_id = $desa->Kd_Kec;
        }

        $data = array(
            'kode_kecamatan' => $kec_id ? $kec_id : $this->session->userdata('kec_id'),
            'kode_desa' => $desa_id,
            'nama_dusun' => $nama_dusun,
            'bulan' => (int) $bulan,
            'tahun' => (int) $tahun,
            'jml_rw' => (int) $this->input->post('jml_rw'),
            'jml_rt' => (int) $this->input->post('jml_rt'),
            'jml_dasawisma' => (int) $this->input->post('jml_dasawisma'),
            'ibu_hamil' => (int) $this->input->post('ibu_hamil'),
            'ibu_melahirkan' => (int) $this->input->post('ibu_melahirkan'),
            'ibu_nifas' => (int) $this->input->post('ibu_nifas'),
            'ibu_meninggal' => (int) $this->input->post('ibu_meninggal'),
            'bayi_lahir_l' => (int) $this->input->post('bayi_lahir_l'),
            'bayi_lahir_p' => (int) $this->input->post('bayi_lahir_p'),
            'bayi_akte_ada' => (int) $this->input->post('bayi_akte_ada'),
            'bayi_akte_tidak' => (int) $this->input->post('bayi_akte_tidak'),
            'bayi_meninggal_l' => (int) $this->input->post('bayi_meninggal_l'),
            'bayi_meninggal_p' => (int) $this->input->post('bayi_meninggal_p'),
            'balita_meninggal_l' => (int) $this->input->post('balita_meninggal_l'),
            'balita_meninggal_p' => (int) $this->input->post('balita_meninggal_p'),
            'keterangan' => $this->input->post('keterangan') ? $this->input->post('keterangan') : ''
        );

        if ($this->sip_model->save_catatan_ibu_bayi($data, $id)) {
            $this->session->set_flashdata('success', 'Data Catatan Ibu Hamil & Bayi berhasil disimpan.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan data.');
        }

        redirect("sip/sip6?kec_id={$kec_id}&desa_id={$desa_id}&dusun_id={$dusun_id}&bulan={$bulan}&tahun={$tahun}");
    }

    /**
     * SIP 6: Hapus Catatan Ibu Hamil & Bayi
     */
    public function sip6_delete($id = null)
    {
        $kec_id = $this->input->get('kec_id');
        $desa_id = $this->input->get('desa_id');
        $dusun_id = $this->input->get('dusun_id');
        $bulan = $this->input->get('bulan');
        $tahun = $this->input->get('tahun');

        if (!empty($id) && $this->sip_model->delete_catatan_ibu_bayi($id)) {
            $this->session->set_flashdata('success', 'Data Catatan Ibu Hamil & Bayi berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Data tidak ditemukan atau gagal dihapus.');
        }

        redirect("sip/sip6?kec_id={$kec_id}&desa_id={$desa_id}&dusun_id={$dusun_id}&bulan={$bulan}&tahun={$tahun}");
    }

    /**
     * SIP 6: Export PDF Catatan Ibu Hamil & Bayi
     */
    public function sip6_pdf()
    {
        // Scope filter identik dengan halaman tampilan
        $data = $this->resolve_scope(TRUE);
        $data['catatan_ibu_bayi'] = $this->ambil_data_catatan($data, 'ibu_bayi');
        $data['nama_dusun'] = $data['selected_dusun'];
        $data['nama_bulan'] = $data['label_bulan'];
        $data['tahun'] = $data['label_tahun'];
        $this->siapkan_cetak($data, $data['catatan_ibu_bayi'], 'ibu_bayi');

        // "Semua Kecamatan" memakai rekap kabupaten, "Semua Desa" di kecamatan memakai rekap kecamatan
        $rekap_kab = ($data['cetak_format'] === 'kabupaten');
        $rekap_kec = ($data['cetak_format'] === 'kecamatan');
        $data['jenjang_rekap'] = $rekap_kab ? 'kabupaten' : ($rekap_kec ? 'kecamatan' : '');
        $view = ($rekap_kab || $rekap_kec) ? 'sip/pdf_rekap_ibu_bayi_kecamatan' : 'sip/pdf_sip6';
        $html = $this->load->view($view, $data, TRUE);
        $nama_file = $rekap_kab
            ? 'Rekap_Ibu_Hamil_Bayi_Kabupaten_'
            : ($rekap_kec ? 'Rekap_Ibu_Hamil_Bayi_Kecamatan_' : 'Catatan_Ibu_Hamil_Bayi_');
        $filename = $nama_file . $data['nama_wilayah_file']
            . '_' . str_replace(' ', '_', $data['label_periode']);

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4-L',
            'margin_left' => 10,
            'margin_right' => 10,
            'margin_top' => 12,
            'margin_bottom' => 12,
        ]);

        $mpdf->SetTitle("Rekapitulasi Data/Buku Catatan Ibu Hamil, Melahirkan, Nifas, Bayi & Balita");
        $mpdf->SetFooter('Catatan Ibu Hamil & Bayi TP PKK|Cetak: ' . date("d-m-Y H:i") . '|Halaman {PAGENO}');
        $mpdf->WriteHTML($html);
        $mpdf->Output($filename . '.pdf', 'I');
    }

    /**
     * SIP 6: Export Excel Catatan Ibu Hamil & Bayi
     */
    public function sip6_excel()
    {
        // Scope filter identik dengan halaman tampilan
        $data = $this->resolve_scope(TRUE);
        $data['catatan_ibu_bayi'] = $this->ambil_data_catatan($data, 'ibu_bayi');
        $data['nama_dusun'] = $data['selected_dusun'];
        $data['nama_bulan'] = $data['label_bulan'];
        $data['tahun'] = $data['label_tahun'];
        $this->siapkan_cetak($data, $data['catatan_ibu_bayi'], 'ibu_bayi');

        // "Semua Kecamatan" memakai rekap kabupaten, "Semua Desa" di kecamatan memakai rekap kecamatan
        $rekap_kab = ($data['cetak_format'] === 'kabupaten');
        $rekap_kec = ($data['cetak_format'] === 'kecamatan');
        $data['jenjang_rekap'] = $rekap_kab ? 'kabupaten' : ($rekap_kec ? 'kecamatan' : '');
        $view = ($rekap_kab || $rekap_kec) ? 'sip/excel_rekap_ibu_bayi_kecamatan' : 'sip/excel_sip6';
        $nama_file = $rekap_kab
            ? 'Rekap_Ibu_Hamil_Bayi_Kabupaten_'
            : ($rekap_kec ? 'Rekap_Ibu_Hamil_Bayi_Kecamatan_' : 'Catatan_Ibu_Hamil_Bayi_');
        $filename = $nama_file . $data['nama_wilayah_file']
            . '_' . str_replace(' ', '_', $data['label_periode']) . '.xls';

        header("Content-Type: application/vnd.ms-excel; charset=utf-8");
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header("Cache-Control: max-age=0");

        $this->load->view($view, $data);
    }

    /**
     * SIP 7: Rekapitulasi Hasil Kegiatan Posyandu
     */
    public function sip7()
    {
        $this->load->vars(array(
            'page_title' => 'CATATAN DATA DAN KEGIATAN WARGA TP PKK DESA/KELURAHAN',
            'url_home' => '<li class="breadcrumb-item"><a href="' . base_url('dashboard/home') . '" class="text-muted text-hover-primary">Home</a></li>',
            'url_page' => '<li class="breadcrumb-item text-dark">Catatan Warga TP PKK</li>',
        ));

        $scope = $this->resolve_scope(FALSE);
        $data = $scope;

        // Ambil data catatan warga sesuai scope wilayah & tahun terpilih
        $rows = $this->ambil_data_catatan($data, 'warga');
        $this->siapkan_cetak($data, $rows, 'warga');
        // Jenjang kabupaten: daftar di layar langsung rekap per kecamatan
        $data['catatan_warga'] = ($data['cetak_format'] === 'kabupaten')
            ? $data['cetak_units'][0]['rows']
            : $rows;
        $data['master_counts'] = (object) ['jml_rw' => 0, 'jml_rt' => 0, 'jml_dasawisma' => 0];
        if (!empty($data['selected_desa'])) {
            $data['master_counts'] = $this->sip_model->get_master_wilayah_counts($data['selected_desa'], $data['selected_dusun_id']);
        }

        // List tahun
        $current_year = intval(date('Y'));
        $data['years'] = range($current_year, $current_year - 5);

        // Render view
        $this->template
            ->set_css(assets_url('admin_assets/assets/plugins/custom/datatables/datatables.bundle'))
            ->set_js(assets_url('admin_assets/assets/plugins/custom/datatables/datatables.bundle.js', true))
            ->build('sip/sip7', $data);
    }

    /**
     * SIP 7: Get data Catatan Warga by ID via AJAX
     */
    public function sip7_get($id)
    {
        $item = $this->sip_model->get_catatan_warga_by_id($id);
        header('Content-Type: application/json');
        if ($item) {
            echo json_encode(array('status' => true, 'data' => $item));
        } else {
            echo json_encode(array('status' => false, 'message' => 'Data tidak ditemukan'));
        }
        exit;
    }

    /**
     * SIP 7: Simpan / Edit data Catatan Warga Total Desa (CRUD Form)
     */
    public function sip7_save()
    {
        $id = $this->input->post('id');
        $desa_id = $this->input->post('desa_id');
        $tahun = $this->input->post('tahun');
        $kec_id = $this->input->post('kec_id');
        $dusun_id = $this->input->post('dusun_id');

        if (empty($desa_id) || empty($tahun)) {
            $this->session->set_flashdata('error', 'Desa dan Tahun wajib diisi.');
            redirect('sip/sip7?kec_id=' . $kec_id . '&desa_id=' . $desa_id . '&dusun_id=' . $dusun_id . '&tahun=' . $tahun);
        }

        // Nama dusun diambil dari master bila dusun_id dipilih, agar cocok dengan filter dusun
        $nama_dusun = trim((string) $this->input->post('nama_dusun'));
        if (!empty($dusun_id)) {
            $dusun = $this->sip_model->get_dusun_by_id($dusun_id);
            if ($dusun) {
                $nama_dusun = trim($dusun->dusun);
            }
        }

        // Kode kecamatan mengikuti induk desa, bukan kiriman form
        $desa = $this->db->get_where('master_desa', array('Kd_Desa' => $desa_id))->row();
        if ($desa && !empty($desa->Kd_Kec)) {
            $kec_id = $desa->Kd_Kec;
        }

        $data = array(
            'kode_kecamatan' => $kec_id ? $kec_id : $this->session->userdata('kec_id'),
            'kode_desa' => $desa_id,
            'nama_dusun' => $nama_dusun,
            'tahun' => (int) $tahun,
            'jml_rw' => (int) $this->input->post('jml_rw'),
            'jml_rt' => (int) $this->input->post('jml_rt'),
            'jml_dasawisma' => (int) $this->input->post('jml_dasawisma'),
            'jml_krt' => (int) $this->input->post('jml_krt'),
            'jml_kk' => (int) $this->input->post('jml_kk'),
            'total_l' => (int) $this->input->post('total_l'),
            'total_p' => (int) $this->input->post('total_p'),
            'balita_l' => (int) $this->input->post('balita_l'),
            'balita_p' => (int) $this->input->post('balita_p'),
            'pus' => (int) $this->input->post('pus'),
            'wus' => (int) $this->input->post('wus'),
            'ibu_hamil' => (int) $this->input->post('ibu_hamil'),
            'ibu_menyusui' => (int) $this->input->post('ibu_menyusui'),
            'lansia' => (int) $this->input->post('lansia'),
            'buta_l' => (int) $this->input->post('buta_l'),
            'buta_p' => (int) $this->input->post('buta_p'),
            'buta' => (int) $this->input->post('buta_l') + (int) $this->input->post('buta_p'),
            'sehat_layak_huni' => (int) $this->input->post('sehat_layak_huni'),
            'tidak_sehat_layak_huni' => (int) $this->input->post('tidak_sehat_layak_huni'),
            'tempat_sampah' => (int) $this->input->post('tempat_sampah'),
            'spal' => (int) $this->input->post('spal'),
            'pdam' => (int) $this->input->post('pdam'),
            'sumur' => (int) $this->input->post('sumur'),
            'sungai' => (int) $this->input->post('sungai'),
            'dll' => (int) $this->input->post('dll'),
            'jamban' => (int) $this->input->post('jamban'),
            'beras' => (int) $this->input->post('beras'),
            'non_beras' => (int) $this->input->post('non_beras'),
            'up2k' => (int) $this->input->post('up2k'),
            'pemanfaatan_tanah' => (int) $this->input->post('pemanfaatan_tanah'),
            'industri_rumah_tangga' => (int) $this->input->post('industri_rumah_tangga'),
            'kesling' => (int) $this->input->post('kesling'),
            'keterangan' => $this->input->post('keterangan') ? $this->input->post('keterangan') : ''
        );

        if ($this->sip_model->save_catatan_warga($data, $id)) {
            $this->session->set_flashdata('success', 'Data Catatan Warga TP PKK berhasil disimpan.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan data Catatan Warga.');
        }

        redirect('sip/sip7?kec_id=' . $kec_id . '&desa_id=' . $desa_id . '&dusun_id=' . $dusun_id . '&tahun=' . $tahun);
    }

    /**
     * SIP 7: Hapus data Catatan Warga
     */
    public function sip7_delete($id = null)
    {
        $kec_id = $this->input->get('kec_id');
        $desa_id = $this->input->get('desa_id');
        $dusun_id = $this->input->get('dusun_id');
        $tahun = $this->input->get('tahun');

        if (!empty($id) && $this->sip_model->delete_catatan_warga($id)) {
            $this->session->set_flashdata('success', 'Data Catatan Warga berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Data tidak ditemukan atau gagal dihapus.');
        }

        redirect('sip/sip7?kec_id=' . $kec_id . '&desa_id=' . $desa_id . '&dusun_id=' . $dusun_id . '&tahun=' . $tahun);
    }

    /**
     * SIP 7: Export PDF Catatan Data dan Kegiatan Warga TP PKK Desa/Kelurahan
     */
    public function sip7_pdf()
    {
        // Scope filter identik dengan halaman tampilan
        $data = $this->resolve_scope(FALSE);
        $data['catatan_warga'] = $this->ambil_data_catatan($data, 'warga');
        $data['nama_dusun'] = $data['selected_dusun'];
        $data['tahun'] = $data['label_tahun'];
        $this->siapkan_cetak($data, $data['catatan_warga'], 'warga');

        // Render dynamic HTML for mPDF
        // "Semua Kecamatan" memakai rekap kabupaten, "Semua Desa" di kecamatan memakai rekap kecamatan
        $rekap_kab = ($data['cetak_format'] === 'kabupaten');
        $rekap_kec = ($data['cetak_format'] === 'kecamatan');
        $data['jenjang_rekap'] = $rekap_kab ? 'kabupaten' : ($rekap_kec ? 'kecamatan' : '');
        $view = ($rekap_kab || $rekap_kec) ? 'sip/pdf_rekap_kecamatan' : 'sip/pdf_sip7';
        $html = $this->load->view($view, $data, TRUE);

        // Instantiate mPDF and generate layout
        $nama_file = $rekap_kab
            ? 'Rekap_Kegiatan_Warga_Kabupaten_'
            : ($rekap_kec ? 'Rekap_Kegiatan_Warga_Kecamatan_' : 'Catatan_Kegiatan_Warga_');
        $filename = $nama_file . $data['nama_wilayah_file']
            . '_' . str_replace(' ', '_', $data['label_periode']);

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8', 
            'format' => 'A4-L', // Landscape A4 matching PKK requirements
            'margin_left' => 10,
            'margin_right' => 10,
            'margin_top' => 12,
            'margin_bottom' => 12,
        ]);

        $mpdf->SetTitle("Catatan Data dan Kegiatan Warga TP PKK Desa/Kelurahan");
        $mpdf->SetFooter('Catatan Data & Kegiatan Warga TP PKK|Cetak: ' . date("d-m-Y H:i") . '|Halaman {PAGENO}');
        $mpdf->WriteHTML($html);
        $mpdf->Output($filename . '.pdf', 'I'); // Display in browser for printing
    }

    /**
     * SIP 7: Export Excel Catatan Data dan Kegiatan Warga TP PKK Desa/Kelurahan
     */
    public function sip7_excel()
    {
        // Scope filter identik dengan halaman tampilan
        $data = $this->resolve_scope(FALSE);
        $data['catatan_warga'] = $this->ambil_data_catatan($data, 'warga');
        $data['nama_dusun'] = $data['selected_dusun'];
        $data['tahun'] = $data['label_tahun'];
        $this->siapkan_cetak($data, $data['catatan_warga'], 'warga');

        // "Semua Kecamatan" memakai rekap kabupaten, "Semua Desa" di kecamatan memakai rekap kecamatan
        $rekap_kab = ($data['cetak_format'] === 'kabupaten');
        $rekap_kec = ($data['cetak_format'] === 'kecamatan');
        $data['jenjang_rekap'] = $rekap_kab ? 'kabupaten' : ($rekap_kec ? 'kecamatan' : '');
        $view = ($rekap_kab || $rekap_kec) ? 'sip/excel_rekap_kecamatan' : 'sip/excel_sip7';
        $nama_file = $rekap_kab
            ? 'Rekap_Kegiatan_Warga_Kabupaten_'
            : ($rekap_kec ? 'Rekap_Kegiatan_Warga_Kecamatan_' : 'Catatan_Kegiatan_Warga_');
        $filename = $nama_file . $data['nama_wilayah_file']
            . '_' . str_replace(' ', '_', $data['label_periode']) . '.xls';

        header("Content-Type: application/vnd.ms-excel; charset=utf-8");
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header("Cache-Control: max-age=0");

        $this->load->view($view, $data);
    }

    /**
     * Rekapitulasi Catatan Data dan Kegiatan Warga TP PKK Tingkat Kecamatan (Lampiran 4.17a)
     */
    public function rekap_kecamatan()
    {
        $this->load->vars(array(
            'page_title' => 'REKAPITULASI CATATAN DATA DAN KEGIATAN WARGA TP PKK KECAMATAN',
            'url_home' => '<li class="breadcrumb-item"><a href="' . base_url('dashboard/home') . '" class="text-muted text-hover-primary">Home</a></li>',
            'url_page' => '<li class="breadcrumb-item text-dark">Rekap Kecamatan</li>',
        ));

        $data = $this->resolve_rekap_scope(FALSE);
        // Tanpa kecamatan terpilih: rekap semua kecamatan se-kabupaten
        $jenjang = $data['all_kec'] ? 'kecamatan' : 'desa';
        $data['jenjang_rekap'] = $data['all_kec'] ? 'kabupaten' : '';
        $data['rekap_kecamatan'] = $this->sip_model->get_rekap_kecamatan($data['selected_kec'], $data['selected_tahun'], $jenjang);

        $current_year = intval(date('Y'));
        $data['years'] = range($current_year, $current_year - 5);

        $this->template
            ->set_css(assets_url('admin_assets/assets/plugins/custom/datatables/datatables.bundle'))
            ->set_js(assets_url('admin_assets/assets/plugins/custom/datatables/datatables.bundle.js', true))
            ->build('sip/rekap_kecamatan', $data);
    }

    /**
     * Export PDF Rekapitulasi TP PKK Kecamatan
     */
    public function rekap_kecamatan_pdf()
    {
        $kec_id = trim((string) $this->input->get('kec_id'));
        $tahun = $this->input->get('tahun');

        if ($kec_id === '' || empty($tahun)) {
            show_error('Parameter laporan tidak lengkap.', 400);
        }
        if ((int) $this->session->userdata('level_id') >= 3) {
            $kec_id = $this->session->userdata('kec_id');
        }

        // kec_id '0' : rekap semua kecamatan se-kabupaten, baris laporan = kecamatan
        $semua_kec = ($kec_id === '0');
        $data['jenjang_rekap'] = $semua_kec ? 'kabupaten' : '';
        if ($semua_kec) {
            $data['info_kec'] = null;
        } else {
            $data['info_kec'] = $this->db->get_where('master_kecamatan', array('Kd_Kec' => $kec_id))->row();
            if (!$data['info_kec']) {
                show_error('Kecamatan tidak ditemukan.', 404);
            }
        }
        $data['rekap_kecamatan'] = $this->sip_model->get_rekap_kecamatan(
            $semua_kec ? '' : $kec_id, $tahun, $semua_kec ? 'kecamatan' : 'desa'
        );
        $data['tahun'] = $tahun;

        $html = $this->load->view('sip/pdf_rekap_kecamatan', $data, TRUE);
        $nama_wilayah = $semua_kec ? 'KABUPATEN_BANDUNG' : str_replace(' ', '_', $data['info_kec']->Nama_Kecamatan);
        $filename = ($semua_kec ? 'Rekap_Per_Kecamatan_' : 'Rekap_Kecamatan_') . $nama_wilayah . "_{$tahun}";

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4-L',
            'margin_left' => 8,
            'margin_right' => 8,
            'margin_top' => 12,
            'margin_bottom' => 12,
        ]);

        $mpdf->SetTitle("Rekapitulasi Catatan Data dan Kegiatan Warga TP PKK Kecamatan");
        $mpdf->SetFooter('Rekapitulasi TP PKK Kecamatan|Cetak: ' . date("d-m-Y H:i") . '|Halaman {PAGENO}');
        $mpdf->WriteHTML($html);
        $mpdf->Output($filename . '.pdf', 'I');
    }

    /**
     * Export Excel Rekapitulasi TP PKK Kecamatan
     */
    public function rekap_kecamatan_excel()
    {
        $kec_id = trim((string) $this->input->get('kec_id'));
        $tahun = $this->input->get('tahun');

        if ($kec_id === '' || empty($tahun)) {
            show_error('Parameter laporan tidak lengkap.', 400);
        }
        if ((int) $this->session->userdata('level_id') >= 3) {
            $kec_id = $this->session->userdata('kec_id');
        }

        // kec_id '0' : rekap semua kecamatan se-kabupaten, baris laporan = kecamatan
        $semua_kec = ($kec_id === '0');
        $data['jenjang_rekap'] = $semua_kec ? 'kabupaten' : '';
        if ($semua_kec) {
            $data['info_kec'] = null;
        } else {
            $data['info_kec'] = $this->db->get_where('master_kecamatan', array('Kd_Kec' => $kec_id))->row();
            if (!$data['info_kec']) {
                show_error('Kecamatan tidak ditemukan.', 404);
            }
        }
        $data['rekap_kecamatan'] = $this->sip_model->get_rekap_kecamatan(
            $semua_kec ? '' : $kec_id, $tahun, $semua_kec ? 'kecamatan' : 'desa'
        );
        $data['tahun'] = $tahun;

        $nama_wilayah = $semua_kec ? 'KABUPATEN_BANDUNG' : str_replace(' ', '_', $data['info_kec']->Nama_Kecamatan);
        $filename = ($semua_kec ? 'Rekap_Per_Kecamatan_' : 'Rekap_Kecamatan_') . $nama_wilayah . "_{$tahun}.xls";

        header("Content-Type: application/vnd.ms-excel; charset=utf-8");
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header("Cache-Control: max-age=0");

        $this->load->view('sip/excel_rekap_kecamatan', $data);
    }

    /**
     * Rekapitulasi Catatan Ibu Hamil, Melahirkan, Nifas, Bayi & Balita Tingkat Kecamatan (Lampiran 4.19b)
     */
    public function rekap_ibu_bayi_kecamatan()
    {
        $this->load->vars(array(
            'page_title' => 'REKAPITULASI CATATAN IBU HAMIL, MELAHIRKAN, NIFAS, BAYI & BALITA TP PKK KECAMATAN',
            'url_home' => '<li class="breadcrumb-item"><a href="' . base_url('dashboard/home') . '" class="text-muted text-hover-primary">Home</a></li>',
            'url_page' => '<li class="breadcrumb-item text-dark">Rekap Ibu Hamil & Bayi Kecamatan</li>',
        ));

        $data = $this->resolve_rekap_scope(TRUE);
        // Tanpa kecamatan terpilih: rekap semua kecamatan se-kabupaten
        $jenjang = $data['all_kec'] ? 'kecamatan' : 'desa';
        $data['jenjang_rekap'] = $data['all_kec'] ? 'kabupaten' : '';
        $data['rekap_kecamatan'] = $this->sip_model->get_rekap_ibu_bayi_kecamatan($data['selected_kec'], $data['selected_bulan'], $data['selected_tahun'], $jenjang);

        $data['months'] = array(
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        );
        $data['nama_bulan'] = $data['all_bulan'] ? 'Semua Bulan' : $data['months'][$data['selected_bulan']];
        $current_year = intval(date('Y'));
        $data['years'] = range($current_year, $current_year - 5);

        $this->template
            ->set_css(assets_url('admin_assets/assets/plugins/custom/datatables/datatables.bundle'))
            ->set_js(assets_url('admin_assets/assets/plugins/custom/datatables/datatables.bundle.js', true))
            ->build('sip/rekap_ibu_bayi_kecamatan', $data);
    }

    /**
     * Export PDF Rekapitulasi Ibu Hamil & Bayi TP PKK Kecamatan
     */
    public function rekap_ibu_bayi_kecamatan_pdf()
    {
        $kec_id = trim((string) $this->input->get('kec_id'));
        $bulan = trim((string) $this->input->get('bulan'));
        $tahun = $this->input->get('tahun');

        if ($kec_id === '' || $bulan === '' || !ctype_digit($bulan) || empty($tahun)) {
            show_error('Parameter laporan tidak lengkap.', 400);
        }
        if ($bulan !== '0' && ((int) $bulan < 1 || (int) $bulan > 12)) {
            show_error('Bulan laporan tidak valid.', 400);
        }
        // nilai '0' pada bulan berarti gabungan semua bulan
        $semua_bulan = ($bulan === '0');
        if ((int) $this->session->userdata('level_id') >= 3) {
            $kec_id = $this->session->userdata('kec_id');
        }

        // kec_id '0' : rekap semua kecamatan se-kabupaten, baris laporan = kecamatan
        $semua_kec = ($kec_id === '0');
        $data['jenjang_rekap'] = $semua_kec ? 'kabupaten' : '';
        if ($semua_kec) {
            $data['info_kec'] = null;
        } else {
            $data['info_kec'] = $this->db->get_where('master_kecamatan', array('Kd_Kec' => $kec_id))->row();
            if (!$data['info_kec']) {
                show_error('Kecamatan tidak ditemukan.', 404);
            }
        }
        $data['rekap_kecamatan'] = $this->sip_model->get_rekap_ibu_bayi_kecamatan(
            $semua_kec ? '' : $kec_id, $bulan, $tahun, $semua_kec ? 'kecamatan' : 'desa'
        );

        $months = array(
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        );
        $data['nama_bulan'] = $semua_bulan ? 'Semua Bulan' : $months[intval($bulan)];
        $data['tahun'] = $tahun;
        $data['is_rekap_periode'] = $semua_bulan;
        $data['label_periode'] = $data['nama_bulan'] . ' ' . $tahun;

        $html = $this->load->view('sip/pdf_rekap_ibu_bayi_kecamatan', $data, TRUE);
        $nama_wilayah = $semua_kec ? 'Kabupaten' : 'Kecamatan_' . str_replace(' ', '_', $data['info_kec']->Nama_Kecamatan);
        $filename = "Rekap_Ibu_Hamil_Bayi_{$nama_wilayah}_" . str_replace(' ', '_', $data['nama_bulan']) . "_{$tahun}";

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4-L',
            'margin_left' => 10,
            'margin_right' => 10,
            'margin_top' => 12,
            'margin_bottom' => 12,
        ]);

        $mpdf->SetTitle("Rekapitulasi Catatan Ibu Hamil, Melahirkan, Nifas, Bayi & Balita TP PKK Kecamatan");
        $mpdf->SetFooter('Rekap Ibu Hamil & Bayi TP PKK Kecamatan|Cetak: ' . date("d-m-Y H:i") . '|Halaman {PAGENO}');
        $mpdf->WriteHTML($html);
        $mpdf->Output($filename . '.pdf', 'I');
    }

    /**
     * Export Excel Rekapitulasi Ibu Hamil & Bayi TP PKK Kecamatan
     */
    public function rekap_ibu_bayi_kecamatan_excel()
    {
        $kec_id = trim((string) $this->input->get('kec_id'));
        $bulan = trim((string) $this->input->get('bulan'));
        $tahun = $this->input->get('tahun');

        if ($kec_id === '' || $bulan === '' || !ctype_digit($bulan) || empty($tahun)) {
            show_error('Parameter laporan tidak lengkap.', 400);
        }
        if ($bulan !== '0' && ((int) $bulan < 1 || (int) $bulan > 12)) {
            show_error('Bulan laporan tidak valid.', 400);
        }
        // nilai '0' pada bulan berarti gabungan semua bulan
        $semua_bulan = ($bulan === '0');
        if ((int) $this->session->userdata('level_id') >= 3) {
            $kec_id = $this->session->userdata('kec_id');
        }

        // kec_id '0' : rekap semua kecamatan se-kabupaten, baris laporan = kecamatan
        $semua_kec = ($kec_id === '0');
        $data['jenjang_rekap'] = $semua_kec ? 'kabupaten' : '';
        if ($semua_kec) {
            $data['info_kec'] = null;
        } else {
            $data['info_kec'] = $this->db->get_where('master_kecamatan', array('Kd_Kec' => $kec_id))->row();
            if (!$data['info_kec']) {
                show_error('Kecamatan tidak ditemukan.', 404);
            }
        }
        $data['rekap_kecamatan'] = $this->sip_model->get_rekap_ibu_bayi_kecamatan(
            $semua_kec ? '' : $kec_id, $bulan, $tahun, $semua_kec ? 'kecamatan' : 'desa'
        );

        $months = array(
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        );
        $data['nama_bulan'] = $semua_bulan ? 'Semua Bulan' : $months[intval($bulan)];
        $data['tahun'] = $tahun;
        $data['is_rekap_periode'] = $semua_bulan;
        $data['label_periode'] = $data['nama_bulan'] . ' ' . $tahun;

        $nama_wilayah = $semua_kec ? 'Kabupaten' : 'Kecamatan_' . str_replace(' ', '_', $data['info_kec']->Nama_Kecamatan);
        $filename = "Rekap_Ibu_Hamil_Bayi_{$nama_wilayah}_" . str_replace(' ', '_', $data['nama_bulan']) . "_{$tahun}.xls";

        header("Content-Type: application/vnd.ms-excel; charset=utf-8");
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header("Cache-Control: max-age=0");

        $this->load->view('sip/excel_rekap_ibu_bayi_kecamatan', $data);
    }
}
