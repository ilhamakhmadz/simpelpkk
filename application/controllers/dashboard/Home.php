<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Home controller - Dashboard with comprehensive data.
 *
 * @package App
 * @category Controller
 * @author Ardi Soebrata
 */
class Home extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->language('auth');
        $this->template
            ->set_js(bower_url('jquery-validation/dist/jquery.validate.min.js'));
    }

    public function index()
    {
        $this->load->vars(array(
            'page_title' => 'Dashboard',
            'ui_controller' => 'home',
        ));
        $this->load->model('desa/profil_model');
        $this->load->model('dashboard/home_model');

        $this->load->driver('cache', array('adapter' => 'file', 'backup' => 'dummy'));

        $level_id = (int) $this->session->userdata('level_id');

        // === Filter tahun (default: Semua Tahun) ===
        $years = $this->profil_model->get_years();
        $year  = trim((string) $this->input->get('year'));
        if ($year === '' || strtolower($year) === 'all') {
            $year = 'all';
        } elseif (!preg_match('/^\d{4}$/', $year)) {
            $year = 'all';
        }

        // === Scope wilayah berdasarkan level user yang login ===
        // level_id: 1=kabupaten, 2=provinsi (keduanya lihat semua),
        //           3=kecamatan, 4=desa, 5=dusun, 6=rw, 7=rt.
        $kec_s   = $this->session->userdata('kec_id');
        $desa_s  = $this->session->userdata('desa_id');
        $dusun_s = $this->session->userdata('dusun_id');
        $rw_s    = $this->session->userdata('rw');
        $rt_s    = $this->session->userdata('rt');

        $level_map = array(3 => 'kecamatan', 4 => 'desa', 5 => 'dusun', 6 => 'rw', 7 => 'rt');
        $regional  = isset($level_map[$level_id]);
        $scope     = array('level' => $regional ? $level_map[$level_id] : 'kecamatan');
        if ($regional && !empty($kec_s)) {
            $scope['kode_kecamatan'] = $kec_s;
        }
        if ($regional && $level_id >= 4 && !empty($desa_s)) {
            $scope['kode_desa'] = $desa_s;
        }
        if ($regional && $level_id >= 5 && !empty($dusun_s)) {
            $scope['dusun'] = $dusun_s;
        }
        if ($regional && $level_id >= 6 && !empty($rw_s)) {
            $scope['rw'] = $rw_s;
        }
        if ($regional && $level_id >= 7 && !empty($rt_s)) {
            $scope['rt'] = $rt_s;
        }

        // Filter kolom wilayah untuk tabel modul (nama kolom beda-beda).
        $reg_pkk = array();  // utk pkk_anggota / aparatur / pokja (kode_kecamatan, kode_desa)
        $reg_kel = array();  // utk data_keluarga (kecamatan, desa)
        if (!empty($scope['kode_kecamatan'])) { $reg_pkk['kode_kecamatan'] = $scope['kode_kecamatan']; $reg_kel['kecamatan'] = $scope['kode_kecamatan']; }
        if (!empty($scope['kode_desa']))      { $reg_pkk['kode_desa'] = $scope['kode_desa']; $reg_kel['desa'] = $scope['kode_desa']; }
        if (!empty($scope['dusun']))          { $reg_pkk['dusun'] = $scope['dusun']; $reg_kel['dusun'] = $scope['dusun']; }
        if (!empty($scope['rw']))             { $reg_pkk['rw'] = $scope['rw']; $reg_kel['rw'] = $scope['rw']; }
        if (!empty($scope['rt']))             { $reg_pkk['rt'] = $scope['rt']; $reg_kel['rt'] = $scope['rt']; }

        // === Core Statistics (cache HANYA utk view kabupaten; user daerah query langsung) ===
        if (! $regional) {
            $ck = 'dasboard_jumlah_penduduk_' . $year;
            if (! $jumlah_penduduk = $this->cache->get($ck)) {
                $jumlah_penduduk = $this->profil_model->get_all_penduduk($year, $scope);
                $this->cache->save($ck, $jumlah_penduduk, 3600);
            }
        } else {
            $jumlah_penduduk = $this->profil_model->get_all_penduduk($year, $scope);
        }
        $data['jumlah_penduduk'] = $jumlah_penduduk;

        if (! $regional) {
            $ck = 'dasboard_jumlah_by_desa_' . $year;
            if (! $jumlah_by_desa = $this->cache->get($ck)) {
                $jumlah_by_desa = $this->profil_model->get_by_desa($year, $scope);
                $this->cache->save($ck, $jumlah_by_desa, 3600);
            }
        } else {
            $jumlah_by_desa = $this->profil_model->get_by_desa($year, $scope);
        }
        $data['jumlah_by_desa'] = $jumlah_by_desa;

        if (! $regional) {
            $ck = 'dasboard_jumlah_by_kecamatan_' . $year;
            if (! $jumlah_by_kecamatan = $this->cache->get($ck)) {
                $jumlah_by_kecamatan = $this->profil_model->get_by_kecamatan($year, $scope);
                $this->cache->save($ck, $jumlah_by_kecamatan, 3600);
            }
        } else {
            $jumlah_by_kecamatan = $this->profil_model->get_by_kecamatan($year, $scope);
        }
        $data['jumlah_by_kecamatan'] = $jumlah_by_kecamatan;

        // === PKK Overview Stats ===
        $data['stat'] = (object) array(
            'jml_kec'       => $this->home_model->get_jml_kec($year, $scope),
            'jml_desa'      => $this->home_model->get_jml_desa($year, $scope),
            'jml_rw'        => $this->home_model->get_jml_rw($year, $scope),
            'jml_rt'        => $this->home_model->get_jml_rt($year, $scope),
            'jml_dasawisma' => $this->home_model->get_jml_dasawisma($year, $scope),
            'jml_krt'       => $this->home_model->get_jml_krt($year, $scope),
            'jml_kk'        => $this->home_model->get_jml_kk($year, $scope),
            'jml_kader'     => $this->home_model->get_jml_kader($year, $scope),
        );

        // === Module Data Counts ===
        $this->load->model('desa/anggota_model');
        $this->load->model('desa/aparatur_model');
        $this->load->model('pokja/pokja1_model');
        $this->load->model('pokja/pokja2_model');
        $this->load->model('pokja/pokja3_model');
        $this->load->model('pokja/pokja4_model');
        $this->load->model('dasawisma/keluarga_model');

        // Count difilter per wilayah user ( utk user daerah ),
        // untuk kabupaten/provinsi $reg_pkk/$reg_kel kosong => sama dgn count_all().
        $data['module_counts'] = (object) array(
            'anggota'    => $this->anggota_model->count_filtered($reg_pkk),
            'aparatur'   => $this->aparatur_model->count_filtered($reg_pkk),
            'pokja1'     => $this->pokja1_model->count_filtered($reg_pkk),
            'pokja2'     => $this->pokja2_model->count_filtered($reg_pkk),
            'pokja3'     => $this->pokja3_model->count_filtered($reg_pkk),
            'pokja4'     => $this->pokja4_model->count_filtered($reg_pkk),
            'keluarga'   => $this->keluarga_model->count_filtered($reg_kel),
        );

        $data['level_id'] = $level_id;
        $data['filter_year'] = $year;
        $data['filter_years'] = $years;

        $this->template
            ->set_css(assets_url('admin_assets/assets/plugins/custom/datatables/datatables.bundle'))
            ->set_js(assets_url('admin_assets/assets/plugins/custom/datatables/datatables.bundle.js', true))
            ->set_js('https://cdn.jsdelivr.net/npm/chart.js')
            ->set_js(assets_url('js/app/dashboard/home/graph.js'))
            ->set_js(assets_url('js/app/dashboard/home/index.js'))
            ->build('dashboard/index', $data);
    }
}
