<?php

/**
 * User: Didik Kurniawan
 * Date: 11/14/17
 * Time: 07:26
 */
class Api_pokja1 extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('pokja/pokja1_model');
    }
    public function kecamatan()
    {
        $data = $this->pokja1_model->datatables_kecamatan(1);
        echo $data;
    }
    public function desa()
    {
        $data = $this->pokja1_model->datatables_kecamatan(2);
        echo $data;
    }
    public function dusun()
    {
        $data = $this->pokja1_model->datatables_kecamatan(3);
        echo $data;
    }
    public function rw()
    {
        $data = $this->pokja1_model->datatables_kecamatan(4);
        echo $data;
    }
    public function rt()
    {
        $data = $this->pokja1_model->datatables_kecamatan(5);
        echo $data;
    }

    /**
     * AJAX endpoint untuk detail program satu record.
     */
    public function detail($id = null)
    {
        if (!$id) {
            echo json_encode(null);
            return;
        }
        $row = $this->pokja1_model->get_by_id((int)$id);
        echo json_encode($row);
    }

    public function add()
    {
        if ($this->input->method('post')) {
            // Map jml_kader to kader_pkbn (format-compatible), zero out legacy
            $jml_kader = (int) $this->input->post('jml_kader');
            $id_pokja1 = $this->pokja1_model->add(array(
                'level' => $this->input->post('level'),
                'kode_kecamatan' => $this->input->post('kode_kecamatan'),
                'kode_desa' => $this->input->post('kode_desa'),
                'dusun' => $this->input->post('kd_dusun'),
                'rw' => $this->input->post('kd_rw'),
                'rt' => $this->input->post('kd_rt'),
                'kader_pkdrt' => 0,
                'kader_pkbn' => $jml_kader,
                'kader_polaasuh' => 0,
                'pkbn_klpsimulasi' => $this->input->post('pkbn_klpsimulasi'),
                'pkbn_angg' => $this->input->post('pkbn_angg'),
                'pkdrt_klpsimulasi' => $this->input->post('pkdrt_klpsimulasi'),
                'pkdrt_angg' => $this->input->post('pkdrt_angg'),
                'polaasuh_klp' => $this->input->post('polaasuh_klp'),
                'polaasuh_anggota' => $this->input->post('polaasuh_anggota'),
                'lansia_klp' => $this->input->post('lansia_klp'),
                'lansia_angg' => $this->input->post('lansia_angg'),
                'kelompok_kerjabakti' => $this->input->post('kelompok_kerjabakti'),
                'kelompok_kematian' => $this->input->post('kelompok_kematian'),
                'kelompok_keagamaan' => $this->input->post('kelompok_keagamaan'),
                'kelompok_jimpitan' => $this->input->post('kelompok_jimpitan'),
                'kelompok_arisan' => $this->input->post('kelompok_arisan'),

                // Program Baru POKJA I
                'kisah_kegiatan' => $this->input->post('kisah_kegiatan'),
                'kisah_vol_keg' => $this->input->post('kisah_vol_keg'),
                'kisah_metode' => $this->input->post('kisah_metode'),
                'kisah_jml_sasaran' => $this->input->post('kisah_jml_sasaran'),

                'krisan_kegiatan' => $this->input->post('krisan_kegiatan'),
                'krisan_vol_keg' => $this->input->post('krisan_vol_keg'),
                'krisan_metode' => $this->input->post('krisan_metode'),
                'krisan_jml_sasaran' => $this->input->post('krisan_jml_sasaran'),

                'kilas_kegiatan' => $this->input->post('kilas_kegiatan') !== null ? $this->input->post('kilas_kegiatan') : $this->input->post('kijat_kegiatan'),
                'kilas_vol_keg' => $this->input->post('kilas_vol_keg') !== null ? $this->input->post('kilas_vol_keg') : $this->input->post('kijat_vol_keg'),
                'kilas_metode' => $this->input->post('kilas_metode') !== null ? $this->input->post('kilas_metode') : $this->input->post('kijat_metode'),
                'kilas_jml_sasaran' => $this->input->post('kilas_jml_sasaran') !== null ? $this->input->post('kilas_jml_sasaran') : $this->input->post('kijat_jml_sasaran'),

                'kiat_kegiatan' => $this->input->post('kiat_kegiatan') !== null ? $this->input->post('kiat_kegiatan') : $this->input->post('kuat_kegiatan'),
                'kiat_vol_keg' => $this->input->post('kiat_vol_keg') !== null ? $this->input->post('kiat_vol_keg') : $this->input->post('kuat_vol_keg'),
                'kiat_metode' => $this->input->post('kiat_metode') !== null ? $this->input->post('kiat_metode') : $this->input->post('kuat_metode'),
                'kiat_jml_sasaran' => $this->input->post('kiat_jml_sasaran') !== null ? $this->input->post('kiat_jml_sasaran') : $this->input->post('kuat_jml_sasaran'),

                'kisak_kegiatan' => $this->input->post('kisak_kegiatan'),
                'kisak_vol_keg' => $this->input->post('kisak_vol_keg'),
                'kisak_metode' => $this->input->post('kisak_metode'),
                'kisak_jml_sasaran' => $this->input->post('kisak_jml_sasaran'),

                'pkbn_kegiatan' => $this->input->post('pkbn_kegiatan'),
                'pkbn_vol_keg' => $this->input->post('pkbn_vol_keg'),
                'pkbn_metode' => $this->input->post('pkbn_metode'),
                'pkbn_jml_sasaran' => $this->input->post('pkbn_jml_sasaran'),

                'keterangan' => $this->input->post('keterangan'),
                'created_id' => $this->session->userdata('id'),
                'date_year' => date("Y")
            ));
        } else {
            throw new Exception('Method not Allowed');
        }
        echo json_encode($id_pokja1);
    }
    public function delete($id)
    {
        $data = $this->pokja1_model->delete($id);
        redirect(site_url('pokja/pokja1'));
    }

    public function edit($id)
    {
        if ($this->input->method('post')) {
            // Map jml_kader to kader_pkbn (format-compatible), zero out legacy
            $jml_kader = (int) $this->input->post('jml_kader');
            $id_aparatur_desa = $this->pokja1_model->edit($id, array(
                'kader_pkdrt' => 0,
                'kader_pkbn' => $jml_kader,
                'kader_polaasuh' => 0,
                'pkbn_klpsimulasi' => $this->input->post('pkbn_klpsimulasi'),
                'pkbn_angg' => $this->input->post('pkbn_angg'),
                'pkdrt_klpsimulasi' => $this->input->post('pkdrt_klpsimulasi'),
                'pkdrt_angg' => $this->input->post('pkdrt_angg'),
                'polaasuh_klp' => $this->input->post('polaasuh_klp'),
                'polaasuh_anggota' => $this->input->post('polaasuh_anggota'),
                'lansia_klp' => $this->input->post('lansia_klp'),
                'lansia_angg' => $this->input->post('lansia_angg'),
                'kelompok_kerjabakti' => $this->input->post('kelompok_kerjabakti'),
                'kelompok_kematian' => $this->input->post('kelompok_kematian'),
                'kelompok_keagamaan' => $this->input->post('kelompok_keagamaan'),
                'kelompok_jimpitan' => $this->input->post('kelompok_jimpitan'),
                'kelompok_arisan' => $this->input->post('kelompok_arisan'),

                // Program Baru POKJA I
                'kisah_kegiatan' => $this->input->post('kisah_kegiatan'),
                'kisah_vol_keg' => $this->input->post('kisah_vol_keg'),
                'kisah_metode' => $this->input->post('kisah_metode'),
                'kisah_jml_sasaran' => $this->input->post('kisah_jml_sasaran'),

                'krisan_kegiatan' => $this->input->post('krisan_kegiatan'),
                'krisan_vol_keg' => $this->input->post('krisan_vol_keg'),
                'krisan_metode' => $this->input->post('krisan_metode'),
                'krisan_jml_sasaran' => $this->input->post('krisan_jml_sasaran'),

                'kilas_kegiatan' => $this->input->post('kilas_kegiatan') !== null ? $this->input->post('kilas_kegiatan') : $this->input->post('kijat_kegiatan'),
                'kilas_vol_keg' => $this->input->post('kilas_vol_keg') !== null ? $this->input->post('kilas_vol_keg') : $this->input->post('kijat_vol_keg'),
                'kilas_metode' => $this->input->post('kilas_metode') !== null ? $this->input->post('kilas_metode') : $this->input->post('kijat_metode'),
                'kilas_jml_sasaran' => $this->input->post('kilas_jml_sasaran') !== null ? $this->input->post('kilas_jml_sasaran') : $this->input->post('kijat_jml_sasaran'),

                'kiat_kegiatan' => $this->input->post('kiat_kegiatan') !== null ? $this->input->post('kiat_kegiatan') : $this->input->post('kuat_kegiatan'),
                'kiat_vol_keg' => $this->input->post('kiat_vol_keg') !== null ? $this->input->post('kiat_vol_keg') : $this->input->post('kuat_vol_keg'),
                'kiat_metode' => $this->input->post('kiat_metode') !== null ? $this->input->post('kiat_metode') : $this->input->post('kuat_metode'),
                'kiat_jml_sasaran' => $this->input->post('kiat_jml_sasaran') !== null ? $this->input->post('kiat_jml_sasaran') : $this->input->post('kuat_jml_sasaran'),

                'kisak_kegiatan' => $this->input->post('kisak_kegiatan'),
                'kisak_vol_keg' => $this->input->post('kisak_vol_keg'),
                'kisak_metode' => $this->input->post('kisak_metode'),
                'kisak_jml_sasaran' => $this->input->post('kisak_jml_sasaran'),

                'pkbn_kegiatan' => $this->input->post('pkbn_kegiatan'),
                'pkbn_vol_keg' => $this->input->post('pkbn_vol_keg'),
                'pkbn_metode' => $this->input->post('pkbn_metode'),
                'pkbn_jml_sasaran' => $this->input->post('pkbn_jml_sasaran'),

                'keterangan' => $this->input->post('keterangan'),
                'updated_id' => $this->session->userdata('id'),
                'updated_date' => date('Y-m-d h:i:s')
            ));
        } else {
            throw new Exception('Method not Allowed');
        }
        echo json_encode($id_aparatur_desa);
    }

    public function check_kecamatan($year, $kec)
    {
        echo json_encode($this->pokja1_model->check_kecamatan($year, $kec));
    }
    public function get_kecamatan($year, $kec)
    {
        echo json_encode($this->pokja1_model->get_kecamatan($year, $kec));
    }
    public function check_desa($year, $kec, $desa)
    {
        echo json_encode($this->pokja1_model->check_desa($year, $kec, $desa));
    }
    public function get_desa($year, $kec, $desa)
    {
        echo json_encode($this->pokja1_model->get_desa($year, $kec, $desa));
    }
    public function check_dusun($year, $kec,$desa,$dusun)
    {
        echo json_encode($this->pokja1_model->check_dusun($year,$kec,$desa,$dusun));
    }
    public function get_dusun($year, $kec,$desa,$dusun)
    {
        echo json_encode($this->pokja1_model->get_dusun($year,$kec,$desa,$dusun));
    }
    public function check_rw($year, $kec,$desa,$dusun,$rw)
    {
        echo json_encode($this->pokja1_model->check_rw($year,$kec,$desa,$dusun,$rw));
    }
    public function get_rw($year,$kec,$desa,$dusun,$rw)
    {
        echo json_encode($this->pokja1_model->get_rw($year,$kec,$desa,$dusun,$rw));
    }
    public function check_rt($year, $kec,$desa,$dusun,$rw,$rt)
    {
        echo json_encode($this->pokja1_model->check_rt($year,$kec,$desa,$dusun,$rw,$rt));
    }
    public function get_rt($year, $kec,$desa,$dusun,$rw,$rt)
    {
        echo json_encode($this->pokja1_model->get_rt($year,$kec,$desa,$dusun,$rw,$rt));
    }
}
