<?php

class Pokja1 extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('pokja/pokja1_model');
        // $this->load->model('pokja/aparatur_model');
        if ($this->input->post('cancel-button')) {
            redirect('auth/user/index');
        }

        $this->load->language('auth');
        $this->template
            ->set_js(bower_url('datatables/media/js/jquery.dataTables.min'))
            ->set_js(bower_url('jquery-validation/dist/jquery.validate.min.js'));
    }

    public function index()
    {
        $this->load->vars(array(
            'page_icon' => '<a class="btn btn-active-accent fw-bolder" href="' . site_url('pokja/pokja1/add/') . '"> <i class="fa fa-plus"></i> Tambah Data</a>',
            'page_title' => 'Data Kegiatan Pokja I',
            'url_home' => '<li class="breadcrumb-item"><a href="' . site_url('dashboard/home') . '" class="text-muted text-hover-primary">Home</a></li>',
            'url_page' => '<li class="breadcrumb-item text-dark">Kegiatan Pokja I</li>',
        ));

        $this->template
            ->set_css(assets_url('admin_assets/assets/plugins/custom/datatables/datatables.bundle'))
            ->set_js(assets_url('admin_assets/assets/plugins/custom/datatables/datatables.bundle.js', true))
            ->set_js(assets_url('js/app/pokja/pokja1/index.js'))
            ->build('pokja/pokja1/index');
    }


    public function add()
    {
        $this->load->vars(array(
            'page_title' => 'Tambah Data Pokja I',
            'page_icon' => '<a class="btn btn-active-accent fw-bolder" href="' . site_url('pokja/pokja1/index/') . '"> <i class="fa fa-reply"></i> Back</a>',
            'url_home' => '<li class="breadcrumb-item"><a href="' . site_url('dashboard/home') . '" class="text-muted text-hover-primary">Home</a></li>',
            'url_children' => '<li class="breadcrumb-item"><a href="' . site_url('pokja/pokja1') . '" class="text-muted text-hover-primary">Kegiatan Pokja I</a></li>',
            'url_page' => '<li class="breadcrumb-item text-dark">Tambah Kegiatan Pokja I</li>',
        ));

        if ($this->session->userdata('level_id') == 1 || $this->session->userdata('level_id') == 2) {
            $data['kecamatan'] = $this->user_model->get_kecamatan_user();
        } elseif ($this->session->userdata('level_id') == 3 || $this->session->userdata('level_id') == 4) {
            $data['kecamatan'] = $this->user_model->get_kecamatan_user_id();
            $data['desa'] = $this->user_model->get_desa_id();
        }elseif ($this->session->userdata('level_id') == 5) {
            $data['kecamatan'] = $this->user_model->get_kecamatan_user_id();
            $data['desa'] = $this->user_model->get_desa_id();
            $data['dusun'] = $this->user_model->get_dusun_id();
        }elseif ($this->session->userdata('level_id') == 6) {
            $data['kecamatan'] = $this->user_model->get_kecamatan_user_id();
            $data['desa'] = $this->user_model->get_desa_id();
            $data['dusun'] = $this->user_model->get_dusun_id();
            $data['rw'] = $this->user_model->get_rw_id();
        }elseif ($this->session->userdata('level_id') == 7) {
            $data['kecamatan'] = $this->user_model->get_kecamatan_user_id();
            $data['desa'] = $this->user_model->get_desa_id();
            $data['dusun'] = $this->user_model->get_dusun_id();
            $data['rw'] = $this->user_model->get_rw_id();
            $data['rt'] = $this->user_model->get_rt_id();
        }
        // var_dump($data) or die;
        $this->template
            ->set_css(bower_url('summernote/dist/summernote.min'))
            ->set_js(bower_url('summernote/dist/summernote.min', true))
            ->set_js(bower_url('jquery-validation/dist/jquery.validate.min.js'))
            ->set_js(assets_url('js/app/pokja/pokja1/add.js'))
            ->build('pokja/pokja1/add', $data);
    }

    public function edit($id)
    {
        $data['pokja1'] = $this->pokja1_model->get_by_id($id);
        // var_dump($data['pokja1']->dusun) or die;
        $this->load->vars(array(
            'page_title' => 'Ubah Kegiatan Pokja I',
            'page_icon' => '<a class="btn btn-active-accent fw-bolder" href="' . site_url('pokja/pokja1/'). '"> <i class="fa fa-reply"></i> Back</a>',
            'url_home' => '<li class="breadcrumb-item"><a href="' . site_url('dashboard/home') . '" class="text-muted text-hover-primary">Home</a></li>',
            'url_children' => '<li class="breadcrumb-item"><a href="' . site_url('pokja/pokja1') . '" class="text-muted text-hover-primary">Kegiatan Pokja I</a></li>',
            'url_page' => '<li class="breadcrumb-item text-dark">Ubah Kegiatan Pokja I</li>',
        ));
        
        $data['pekerjaan'] = $this->user_model->get_pekerjaan();
        $data['kecamatan'] = $this->user_model->get_kecamatan_user();
        $this->template
            ->set_js(bower_url('jquery-validation/dist/jquery.validate.min.js'))

            ->set_css(bower_url('summernote/dist/summernote.min'))
            ->set_js(bower_url('summernote/dist/summernote.min', true))
            ->set_js(assets_url('js/app/pokja/pokja1/edit.js'))
            ->build('pokja/pokja1/edit', $data);
    }
    public function view($id)
    {
        $this->load->vars(array(
            'page_title' => 'Ubah Kegiatan Pokja I',
            'page_icon' => '<a class="btn btn-active-accent fw-bolder" href="' . site_url('pokja/pokja1') . '"> <i class="fa fa-reply"></i> Back</a>',
            'url_home' => '<li class="breadcrumb-item"><a href="' . site_url('dashboard/home') . '" class="text-muted text-hover-primary">Home</a></li>',
            'url_children' => '<li class="breadcrumb-item"><a href="' . site_url('pokja/pokja1') . '" class="text-muted text-hover-primary">Kegiatan Pokja I</a></li>',
            'url_page' => '<li class="breadcrumb-item text-dark">Ubah Kegiatan Pokja I</li>',
        ));
        $data['pokja1'] = $this->pokja1_model->get_by_id($id);
        // var_dump($data['pokja1']);
        // die;
        $data['kecamatan'] = $this->user_model->get_kecamatan_user();
        $this->template
            ->set_js(bower_url('jquery-validation/dist/jquery.validate.min.js'))
            // ->set_js(assets_url('js/app/pokja/pokja1/edit.js'))
            ->build('pokja/pokja1/view', $data);
    }

    public function detail($kec, $desa)
    {
        $data['pokja1'] = $this->pokja1_model->get_pokja1($kec, $desa);
        $data['aparatur'] = $this->aparatur_model->get_by_kode($kec, $desa);
        if ($data['aparatur']->level == 'kecamatan') {
            $this->load->vars(array(
                'page_title' => 'Detail Kegiatan Pokja I Kecamatan '.$data['aparatur']->Nama_Kecamatan ));
        } else {
            $this->load->vars(array(
                'page_title' => 'Detail Kegiatan Pokja I Desa '.$data['aparatur']->Nama_Desa ));
        }
        $this->load->vars(array(
            'page_icon' => '<a class="btn btn-active-accent fw-bolder" href="' . site_url('pokja/pokja1') . '"> <i class="fa fa-reply"></i> Back</a>
                            <a class="btn btn-active-accent fw-bolder" href="' . site_url('pokja/pokja1/add/') . $kec.'/'.$desa.'"> <i class="fa fa-plus"></i> Tambah Data</a>',

            'url_home' => '<li class="breadcrumb-item"><a href="' . site_url('dashboard/home') . '" class="text-muted text-hover-primary">Home</a></li>',
            'url_children' => '<li class="breadcrumb-item"><a href="' . site_url('pokja/pokja1') . '" class="text-muted text-hover-primary">Kegiatan Pokja I</a></li>',
            'url_page' => '<li class="breadcrumb-item text-dark">Detail Kegiatan Pokja I</li>',
        ));
        // $data['pokja1'] = $this->pokja1_model->get_pokja1($kec,$desa);
        $this->template
            ->set_css(assets_url('admin_assets/assets/plugins/custom/datatables/datatables.bundle'))
            ->set_js(assets_url('admin_assets/assets/plugins/custom/datatables/datatables.bundle.js', true))
            ->set_js(bower_url('jquery-validation/dist/jquery.validate.min.js'))
            ->set_js(assets_url('js/app/pokja/pokja1/detail.js'))
            ->build('pokja/pokja1/detail', $data);
    }

    /**
     * Ambil nama wilayah TP PKK dari session user.
     */
    private function _get_nama_pkk()
    {
        $lvl = (int) $this->session->userdata('level_id');
        $kec_id = $this->session->userdata('kec_id');
        $desa_id = $this->session->userdata('desa_id');
        $dusun_id = $this->session->userdata('dusun_id');

        if ($lvl <= 2) {
            return 'TP PKK KABUPATEN';
        }

        // Ambil nama kecamatan
        $nama_kec = '';
        if ($kec_id) {
            $q = $this->db->get_where('master_kecamatan', array('Kd_Kec' => $kec_id));
            if ($q->num_rows()) $nama_kec = $q->row()->Nama_Kecamatan;
        }

        if ($lvl == 3) {
            return 'TP PKK KECAMATAN ' . strtoupper($nama_kec);
        }

        // Ambil nama desa
        $nama_desa = '';
        if ($desa_id) {
            $q = $this->db->get_where('master_desa', array('Kd_Desa' => $desa_id));
            if ($q->num_rows()) $nama_desa = $q->row()->Nama_Desa;
        }

        if ($lvl == 4) {
            return 'TP PKK DESA ' . strtoupper($nama_desa);
        }

        // Dusun/RW/RT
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
     * Cetak / Unduh format Excel sesuai format DATA KEGIATAN PKK POKJA I
     */
    public function cetak_excel()
    {
        $this->load->model('pokja/pokja1_model');
        $year = $this->input->get('tahun') ? $this->input->get('tahun') : date('Y');
        $level = $this->input->get('level') ? $this->input->get('level') : 'desa';

        // Ambil semua data pokja1 sesuai level user
        $this->db->select('tbl_keg_pokja_1.*, master_kecamatan.Nama_Kecamatan, master_desa.Nama_Desa, master_dusun.dusun as nama_dusun');
        $this->db->from('tbl_keg_pokja_1');
        $this->db->join('master_kecamatan', 'master_kecamatan.Kd_Kec = tbl_keg_pokja_1.kode_kecamatan', 'left');
        $this->db->join('master_desa', 'master_desa.Kd_Desa = tbl_keg_pokja_1.kode_desa', 'left');
        $this->db->join('master_dusun', 'master_dusun.id = tbl_keg_pokja_1.dusun', 'left');
        $this->db->where('tbl_keg_pokja_1.visible', 1);
        $this->db->where('tbl_keg_pokja_1.date_year', $year);
        $this->db->where('tbl_keg_pokja_1.level', $level);

        // Filter by user wilayah
        $lvl_id = (int) $this->session->userdata('level_id');
        if ($lvl_id >= 3 && $this->session->userdata('kec_id')) {
            $this->db->where('tbl_keg_pokja_1.kode_kecamatan', $this->session->userdata('kec_id'));
        }
        if ($lvl_id >= 4 && $this->session->userdata('desa_id')) {
            $this->db->where('tbl_keg_pokja_1.kode_desa', $this->session->userdata('desa_id'));
        }

        $this->db->order_by('master_kecamatan.Nama_Kecamatan, master_desa.Nama_Desa, nama_dusun');
        $data['rows'] = $this->db->get()->result();
        $data['tahun'] = $year;
        $data['level'] = $level;
        $data['nama_pkk'] = $this->_get_nama_pkk();

        $this->load->view('pokja/pokja1/cetak_excel', $data);
    }

    /**
     * Cetak / Print HTML sesuai format DATA KEGIATAN PKK POKJA I
     */
    public function cetak_pdf()
    {
        $this->load->model('pokja/pokja1_model');
        $year = $this->input->get('tahun') ? $this->input->get('tahun') : date('Y');
        $level = $this->input->get('level') ? $this->input->get('level') : 'desa';

        $this->db->select('tbl_keg_pokja_1.*, master_kecamatan.Nama_Kecamatan, master_desa.Nama_Desa, master_dusun.dusun as nama_dusun');
        $this->db->from('tbl_keg_pokja_1');
        $this->db->join('master_kecamatan', 'master_kecamatan.Kd_Kec = tbl_keg_pokja_1.kode_kecamatan', 'left');
        $this->db->join('master_desa', 'master_desa.Kd_Desa = tbl_keg_pokja_1.kode_desa', 'left');
        $this->db->join('master_dusun', 'master_dusun.id = tbl_keg_pokja_1.dusun', 'left');
        $this->db->where('tbl_keg_pokja_1.visible', 1);
        $this->db->where('tbl_keg_pokja_1.date_year', $year);
        $this->db->where('tbl_keg_pokja_1.level', $level);

        $lvl_id = (int) $this->session->userdata('level_id');
        if ($lvl_id >= 3 && $this->session->userdata('kec_id')) {
            $this->db->where('tbl_keg_pokja_1.kode_kecamatan', $this->session->userdata('kec_id'));
        }
        if ($lvl_id >= 4 && $this->session->userdata('desa_id')) {
            $this->db->where('tbl_keg_pokja_1.kode_desa', $this->session->userdata('desa_id'));
        }

        $this->db->order_by('master_kecamatan.Nama_Kecamatan, master_desa.Nama_Desa, nama_dusun');
        $data['rows'] = $this->db->get()->result();
        $data['tahun'] = $year;
        $data['level'] = $level;
        $data['nama_pkk'] = $this->_get_nama_pkk();

        $this->load->view('pokja/pokja1/cetak_pdf', $data);
    }
}
