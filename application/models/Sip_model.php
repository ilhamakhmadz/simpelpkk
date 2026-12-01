<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Sip_model extends MY_Model
{
    protected $table = 'posyandu';
    protected $kegiatan_table = 'posyandu_kegiatan';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Check if current user has write access (strictly Level 6 - RW)
     */
    public function can_write()
    {
        return $this->session->userdata('level_id') == 6;
    }

    /**
     * Get list of Posyandu with regional filters matching user rights
     */
    public function get_posyandu_list()
    {
        $this->db->select('posyandu.*, master_kecamatan.Nama_Kecamatan, master_desa.Nama_Desa, master_dusun.dusun as nama_dusun');
        $this->db->from($this->table);
        $this->db->join('master_kecamatan', 'master_kecamatan.Kd_Kec = posyandu.kode_kecamatan', 'left');
        $this->db->join('master_desa', 'master_desa.Kd_Desa = posyandu.kode_desa', 'left');
        $this->db->join('master_dusun', 'master_dusun.id = posyandu.dusun_id', 'left');
        $this->db->where('posyandu.visible', 1);

        $level_id = $this->session->userdata('level_id');
        $kec_id = $this->session->userdata('kec_id');
        $desa_id = $this->session->userdata('desa_id');
        $dusun_id = $this->session->userdata('dusun_id');
        $rw = $this->session->userdata('rw');
        $rt = $this->session->userdata('rt');

        if ($level_id == 3) {
            $this->db->where('posyandu.kode_kecamatan', $kec_id);
        } elseif ($level_id == 4) {
            $this->db->where('posyandu.kode_kecamatan', $kec_id);
            $this->db->where('posyandu.kode_desa', $desa_id);
        } elseif ($level_id == 5) {
            $this->db->where('posyandu.kode_kecamatan', $kec_id);
            $this->db->where('posyandu.kode_desa', $desa_id);
            $this->db->where('posyandu.dusun_id', $dusun_id);
        } elseif ($level_id == 6) {
            $this->db->where('posyandu.kode_kecamatan', $kec_id);
            $this->db->where('posyandu.kode_desa', $desa_id);
            $this->db->where('posyandu.dusun_id', $dusun_id);
            $this->db->where('posyandu.rw', $rw);
        } elseif ($level_id == 7) {
            $this->db->where('posyandu.kode_kecamatan', $kec_id);
            $this->db->where('posyandu.kode_desa', $desa_id);
            $this->db->where('posyandu.dusun_id', $dusun_id);
            $this->db->where('posyandu.rw', $rw);
            $this->db->where('posyandu.rt', $rt);
        }

        $this->db->order_by('posyandu.nama_posyandu', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * Get single Posyandu by ID, verifying access
     */
    public function get_posyandu_by_id($id)
    {
        $this->db->select('posyandu.*, master_kecamatan.Nama_Kecamatan, master_desa.Nama_Desa, master_dusun.dusun as nama_dusun');
        $this->db->from($this->table);
        $this->db->join('master_kecamatan', 'master_kecamatan.Kd_Kec = posyandu.kode_kecamatan', 'left');
        $this->db->join('master_desa', 'master_desa.Kd_Desa = posyandu.kode_desa', 'left');
        $this->db->join('master_dusun', 'master_dusun.id = posyandu.dusun_id', 'left');
        $this->db->where('posyandu.id', $id);
        $this->db->where('posyandu.visible', 1);

        $level_id = $this->session->userdata('level_id');
        $kec_id = $this->session->userdata('kec_id');
        $desa_id = $this->session->userdata('desa_id');
        $dusun_id = $this->session->userdata('dusun_id');
        $rw = $this->session->userdata('rw');
        $rt = $this->session->userdata('rt');

        if ($level_id == 3) {
            $this->db->where('posyandu.kode_kecamatan', $kec_id);
        } elseif ($level_id == 4) {
            $this->db->where('posyandu.kode_kecamatan', $kec_id);
            $this->db->where('posyandu.kode_desa', $desa_id);
        } elseif ($level_id == 5) {
            $this->db->where('posyandu.kode_kecamatan', $kec_id);
            $this->db->where('posyandu.kode_desa', $desa_id);
            $this->db->where('posyandu.dusun_id', $dusun_id);
        } elseif ($level_id == 6) {
            $this->db->where('posyandu.kode_kecamatan', $kec_id);
            $this->db->where('posyandu.kode_desa', $desa_id);
            $this->db->where('posyandu.dusun_id', $dusun_id);
            $this->db->where('posyandu.rw', $rw);
        } elseif ($level_id == 7) {
            $this->db->where('posyandu.kode_kecamatan', $kec_id);
            $this->db->where('posyandu.kode_desa', $desa_id);
            $this->db->where('posyandu.dusun_id', $dusun_id);
            $this->db->where('posyandu.rw', $rw);
            $this->db->where('posyandu.rt', $rt);
        }

        return $this->db->get()->row();
    }

    public function get_recap_sip6($level)
    {
        $kec_id = $this->session->userdata('kec_id');
        $desa_id = $this->session->userdata('desa_id');
        
        $this->db->select('COUNT(posyandu.id) as total_posyandu, SUM(posyandu.jumlah_kader) as total_kader');
        $this->db->from($this->table);
        $this->db->where('posyandu.visible', 1);

        $level_id = $this->session->userdata('level_id');

        if ($level == 'kecamatan') {
            $this->db->select('master_kecamatan.Nama_Kecamatan as wilayah');
            $this->db->join('master_kecamatan', 'master_kecamatan.Kd_Kec = posyandu.kode_kecamatan', 'left');
            $this->db->group_by(array('posyandu.kode_kecamatan', 'master_kecamatan.Nama_Kecamatan'));
            if ($level_id >= 3) $this->db->where('posyandu.kode_kecamatan', $kec_id);
        } elseif ($level == 'desa') {
            $this->db->select('master_desa.Nama_Desa as wilayah, master_kecamatan.Nama_Kecamatan as parent');
            $this->db->join('master_desa', 'master_desa.Kd_Desa = posyandu.kode_desa', 'left');
            $this->db->join('master_kecamatan', 'master_kecamatan.Kd_Kec = posyandu.kode_kecamatan', 'left');
            $this->db->group_by(array('posyandu.kode_desa', 'master_desa.Nama_Desa', 'master_kecamatan.Nama_Kecamatan'));
            if ($level_id >= 3) $this->db->where('posyandu.kode_kecamatan', $kec_id);
            if ($level_id >= 4) $this->db->where('posyandu.kode_desa', $desa_id);
        } elseif ($level == 'dusun') {
            $this->db->select('master_dusun.dusun as wilayah, master_desa.Nama_Desa as parent');
            $this->db->join('master_dusun', 'master_dusun.id = posyandu.dusun_id', 'left');
            $this->db->join('master_desa', 'master_desa.Kd_Desa = posyandu.kode_desa', 'left');
            $this->db->group_by(array('posyandu.dusun_id', 'master_dusun.dusun', 'master_desa.Nama_Desa'));
            if ($level_id >= 3) $this->db->where('posyandu.kode_kecamatan', $kec_id);
            if ($level_id >= 4) $this->db->where('posyandu.kode_desa', $desa_id);
        }

        return $this->db->get()->result();
    }

    public function get_recap_sip7($level, $bulan, $tahun)
    {
        $kec_id = $this->session->userdata('kec_id');
        $desa_id = $this->session->userdata('desa_id');
        $level_id = $this->session->userdata('level_id');
        
        $this->db->select('
            SUM(frekuensi) as sum_frekuensi, 
            SUM(pengunjung_l) as sum_pengunjung_l,
            SUM(pengunjung_p) as sum_pengunjung_p,
            SUM(petugas_l) as sum_petugas_l,
            SUM(petugas_p) as sum_petugas_p
        ');
        $this->db->from($this->kegiatan_table);
        $this->db->join('posyandu', 'posyandu.id = '.$this->kegiatan_table.'.posyandu_id', 'inner');
        $this->db->where($this->kegiatan_table.'.bulan', $bulan);
        $this->db->where($this->kegiatan_table.'.tahun', $tahun);
        $this->db->where('posyandu.visible', 1);

        if ($level == 'kecamatan') {
            $this->db->select('master_kecamatan.Nama_Kecamatan as wilayah');
            $this->db->join('master_kecamatan', 'master_kecamatan.Kd_Kec = posyandu.kode_kecamatan', 'left');
            $this->db->group_by(array('posyandu.kode_kecamatan', 'master_kecamatan.Nama_Kecamatan'));
            if ($level_id >= 3) $this->db->where('posyandu.kode_kecamatan', $kec_id);
        } elseif ($level == 'desa') {
            $this->db->select('master_desa.Nama_Desa as wilayah, master_kecamatan.Nama_Kecamatan as parent');
            $this->db->join('master_desa', 'master_desa.Kd_Desa = posyandu.kode_desa', 'left');
            $this->db->join('master_kecamatan', 'master_kecamatan.Kd_Kec = posyandu.kode_kecamatan', 'left');
            $this->db->group_by(array('posyandu.kode_desa', 'master_desa.Nama_Desa', 'master_kecamatan.Nama_Kecamatan'));
            if ($level_id >= 3) $this->db->where('posyandu.kode_kecamatan', $kec_id);
            if ($level_id >= 4) $this->db->where('posyandu.kode_desa', $desa_id);
        } elseif ($level == 'dusun') {
            $this->db->select('master_dusun.dusun as wilayah, master_desa.Nama_Desa as parent');
            $this->db->join('master_dusun', 'master_dusun.id = posyandu.dusun_id', 'left');
            $this->db->join('master_desa', 'master_desa.Kd_Desa = posyandu.kode_desa', 'left');
            $this->db->group_by(array('posyandu.dusun_id', 'master_dusun.dusun', 'master_desa.Nama_Desa'));
            if ($level_id >= 3) $this->db->where('posyandu.kode_kecamatan', $kec_id);
            if ($level_id >= 4) $this->db->where('posyandu.kode_desa', $desa_id);
        }

        return $this->db->get()->result();
    }

    /**
     * Add new Posyandu (RW level only)
     */
    public function add_posyandu($data)
    {
        if (!$this->can_write()) {
            return false;
        }
        return $this->db->insert($this->table, $data);
    }

    /**
     * Update Posyandu (RW level only)
     */
    public function update_posyandu($id, $data)
    {
        if (!$this->can_write()) {
            return false;
        }
        
        // Ensure this Posyandu is owned by/accessible to the RW user
        $posyandu = $this->get_posyandu_by_id($id);
        if (!$posyandu) {
            return false;
        }

        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    /**
     * Delete Posyandu (RW level only, soft delete)
     */
    public function delete_posyandu($id)
    {
        if (!$this->can_write()) {
            return false;
        }

        $posyandu = $this->get_posyandu_by_id($id);
        if (!$posyandu) {
            return false;
        }

        $this->db->where('id', $id);
        return $this->db->update($this->table, array('visible' => 0));
    }

    /**
     * Get activities list for a specific posyandu, month, and year
     */
    public function get_activities($posyandu_id, $bulan, $tahun)
    {
        // Enforce access verification on the Posyandu first
        $posyandu = $this->get_posyandu_by_id($posyandu_id);
        if (!$posyandu) {
            return array();
        }

        $this->db->select('*');
        $this->db->from($this->kegiatan_table);
        $this->db->where('posyandu_id', $posyandu_id);
        $this->db->where('bulan', $bulan);
        $this->db->where('tahun', $tahun);
        $this->db->where('visible', 1);
        $results = $this->db->get()->result_array();

        // 6 Standard Services
        $standard_services = array(
            'Pelayanan Sosial',
            'Pelayanan Trantibumlinmas',
            'Pelayanan Kesehatan',
            'Pelayanan Pekerjaan Umum',
            'Pelayanan Perumahan Rakyat',
            'Pelayanan Pendidikan'
        );

        // Map standard services and fill missing ones with zero defaults
        $mapped = array();
        foreach ($standard_services as $service) {
            $found = null;
            foreach ($results as $r) {
                if ($r['jenis_kegiatan'] == $service) {
                    $found = $r;
                    break;
                }
            }

            if ($found) {
                $mapped[] = $found;
            } else {
                $mapped[] = array(
                    'id' => null,
                    'posyandu_id' => $posyandu_id,
                    'bulan' => $bulan,
                    'tahun' => $tahun,
                    'jenis_kegiatan' => $service,
                    'frekuensi' => 0,
                    'pengunjung_l' => 0,
                    'pengunjung_p' => 0,
                    'petugas_l' => 0,
                    'petugas_p' => 0,
                    'keterangan' => '-'
                );
            }
        }

        // Add any other custom activities not in the 6 standard ones
        foreach ($results as $r) {
            if (!in_array($r['jenis_kegiatan'], $standard_services)) {
                $mapped[] = $r;
            }
        }

        return $mapped;
    }

    /**
     * Save an activity record (insert or update, RW level only)
     */
    public function save_kegiatan($data)
    {
        if (!$this->can_write()) {
            return false;
        }

        // Verify access to the Posyandu
        $posyandu = $this->get_posyandu_by_id($data['posyandu_id']);
        if (!$posyandu) {
            return false;
        }

        // Check if already exists
        $this->db->where('posyandu_id', $data['posyandu_id']);
        $this->db->where('bulan', $data['bulan']);
        $this->db->where('tahun', $data['tahun']);
        $this->db->where('jenis_kegiatan', $data['jenis_kegiatan']);
        $query = $this->db->get($this->kegiatan_table);

        if ($query->num_rows() > 0) {
            $row = $query->row();
            $this->db->where('id', $row->id);
            return $this->db->update($this->kegiatan_table, $data);
        } else {
            return $this->db->insert($this->kegiatan_table, $data);
        }
    }

    /**
     * Delete an activity record (soft delete, RW level only)
     */
    public function delete_kegiatan($id)
    {
        if (!$this->can_write()) {
            return false;
        }

        // Verify that the user owns the Posyandu of this activity
        $this->db->where('id', $id);
        $keg = $this->db->get($this->kegiatan_table)->row();
        if (!$keg) {
            return false;
        }

        $posyandu = $this->get_posyandu_by_id($keg->posyandu_id);
        if (!$posyandu) {
            return false;
        }

        $this->db->where('id', $id);
        return $this->db->update($this->kegiatan_table, array('visible' => 0));
    }

    /**
     * Get Catatan Data dan Kegiatan Warga TP PKK Desa/Kelurahan
     * Mengambil data baru langsung dari tabel catatan_warga_tp_pkk
     * $nama_dusun opsional: bila diisi hanya data dusun/lingkungan tersebut yang diambil
     */
    public function get_catatan_warga_desa($kode_desa, $tahun, $nama_dusun = null)
    {
        $this->db->select('c.*, md.Nama_Desa, mk.Nama_Kecamatan');
        $this->db->from('catatan_warga_tp_pkk c');
        $this->db->join('master_desa md', 'md.Kd_Desa = c.kode_desa', 'left');
        $this->db->join('master_kecamatan mk', 'mk.Kd_Kec = c.kode_kecamatan', 'left');
        $this->db->where('c.kode_desa', $kode_desa);
        $this->db->where('c.tahun', $tahun);
        $this->db->where('c.visible', 1);
        if (!empty($nama_dusun)) {
            $this->db->where('c.nama_dusun', $nama_dusun);
        }
        $this->db->order_by('c.nama_dusun', 'ASC');
        $this->db->order_by('c.id', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Rekapitulasi Catatan Data dan Kegiatan Warga TP PKK Tingkat Kecamatan (35 Kolom)
     * Agregasi dari catatan_warga_tp_pkk per Desa/Kelurahan dalam satu Kecamatan.
     * Bila $jenjang diisi 'kecamatan', barisnya menjadi per kecamatan se-kabupaten.
     *
     * @param string $kode_kecamatan kosong berarti semua kecamatan
     * @param int    $tahun
     * @param string $jenjang 'desa' | 'kecamatan'
     * @return array
     */
    public function get_rekap_kecamatan($kode_kecamatan, $tahun, $jenjang = 'desa')
    {
        $per_kecamatan = ($jenjang === 'kecamatan');

        $angka = '
            SUM(c.jml_rw) as jml_rw,
            SUM(c.jml_rt) as jml_rt,
            SUM(c.jml_dasawisma) as jml_dasawisma,
            SUM(c.jml_krt) as jml_krt,
            SUM(c.jml_kk) as jml_kk,
            SUM(c.total_l) as total_l,
            SUM(c.total_p) as total_p,
            SUM(c.balita_l) as balita_l,
            SUM(c.balita_p) as balita_p,
            SUM(c.pus) as pus,
            SUM(c.wus) as wus,
            SUM(c.ibu_hamil) as ibu_hamil,
            SUM(c.ibu_menyusui) as ibu_menyusui,
            SUM(c.lansia) as lansia,
            SUM(c.buta) as buta,
            SUM(c.buta_l) as buta_l,
            SUM(c.buta_p) as buta_p,
            SUM(c.sehat_layak_huni) as sehat_layak_huni,
            SUM(c.tidak_sehat_layak_huni) as tidak_sehat_layak_huni,
            SUM(c.tempat_sampah) as tempat_sampah,
            SUM(c.spal) as spal,
            SUM(c.pdam) as pdam,
            SUM(c.sumur) as sumur,
            SUM(c.sungai) as sungai,
            SUM(c.dll) as dll,
            SUM(c.jamban) as jamban,
            SUM(c.beras) as beras,
            SUM(c.non_beras) as non_beras,
            SUM(c.up2k) as up2k,
            SUM(c.pemanfaatan_tanah) as pemanfaatan_tanah,
            SUM(c.industri_rumah_tangga) as industri_rumah_tangga,
            SUM(c.kesling) as kesling,
            GROUP_CONCAT(DISTINCT NULLIF(c.keterangan, "") SEPARATOR "; ") as keterangan
        ';

        if ($per_kecamatan) {
            $kepala = '
                mk.Kd_Kec,
                mk.Nama_Kecamatan,
                COUNT(DISTINCT c.kode_desa) as jml_desa,
                COUNT(DISTINCT c.kode_desa, c.nama_dusun) as jml_dusun,
            ';
        } else {
            $kepala = '
                md.Kd_Desa,
                md.Nama_Desa,
                COUNT(c.id) as jml_dusun,
            ';
        }

        $this->db->select($kepala . $angka);
        $this->db->from('catatan_warga_tp_pkk c');
        if ($per_kecamatan) {
            $this->db->join('master_kecamatan mk', 'mk.Kd_Kec = c.kode_kecamatan', 'left');
        } else {
            $this->db->join('master_desa md', 'md.Kd_Desa = c.kode_desa', 'left');
        }
        if (!empty($kode_kecamatan)) {
            $this->db->where('c.kode_kecamatan', $kode_kecamatan);
        }
        $this->db->where('c.tahun', $tahun);
        $this->db->where('c.visible', 1);

        if ($per_kecamatan) {
            $this->db->group_by(array('c.kode_kecamatan', 'mk.Kd_Kec', 'mk.Nama_Kecamatan'));
            $this->db->order_by('mk.Nama_Kecamatan', 'ASC');
        } else {
            $this->db->group_by(array('c.kode_desa', 'md.Kd_Desa', 'md.Nama_Desa'));
            $this->db->order_by('md.Nama_Desa', 'ASC');
        }
        return $this->db->get()->result();
    }

    /**
     * Ambil jumlah master RW, RT, Dasawisma dari tabel master untuk pengisian form
     * Bila $dusun_id diisi, jumlah dibatasi hanya untuk dusun tersebut
     */
    public function get_master_wilayah_counts($kode_desa, $dusun_id = null)
    {
        $this->db->where('Kd_Desa', $kode_desa);
        if (!empty($dusun_id)) {
            $this->db->where('Kd_Dusun', $dusun_id);
        }
        $jml_rw = $this->db->count_all_results('master_rw');

        $this->db->where('Kd_Desa', $kode_desa);
        if (!empty($dusun_id)) {
            $this->db->where('Kd_Dusun', $dusun_id);
        }
        $jml_rt = $this->db->count_all_results('master_rt');

        $this->db->where('Kd_Desa', $kode_desa);
        if (!empty($dusun_id)) {
            $this->db->where('Kd_Dusun', $dusun_id);
        }
        $jml_dasawisma = $this->db->count_all_results('master_dasawisma');

        return (object) [
            'jml_rw' => $jml_rw,
            'jml_rt' => $jml_rt,
            'jml_dasawisma' => $jml_dasawisma
        ];
    }

    /**
     * Helper to get list of Kecamatan for dropdown filter
     */
    public function get_all_kecamatan()
    {
        $this->db->where('visible', 1);
        $this->db->order_by('Nama_Kecamatan', 'ASC');
        return $this->db->get('master_kecamatan')->result();
    }

    /**
     * Helper to get list of Desa by Kecamatan
     */
    public function get_desa_by_kecamatan($kd_kec)
    {
        $this->db->where('Kd_Kec', $kd_kec);
        $this->db->where('visible', 1);
        $this->db->order_by('Nama_Desa', 'ASC');
        return $this->db->get('master_desa')->result();
    }

    /**
     * Helper to get list of Dusun / Lingkungan by Desa
     */
    public function get_dusun_by_desa($kd_desa)
    {
        if (empty($kd_desa)) {
            return array();
        }
        $this->db->where('Kd_Desa', $kd_desa);
        $this->db->order_by('dusun', 'ASC');
        return $this->db->get('master_dusun')->result();
    }

    /**
     * Helper to get a single Dusun by ID
     */
    public function get_dusun_by_id($id)
    {
        if (empty($id)) {
            return null;
        }
        $this->db->where('id', $id);
        return $this->db->get('master_dusun')->row();
    }

    /**
     * Daftar desa untuk filter. $kd_kec kosong = semua desa se-kabupaten.
     */
    public function get_desa_scope($kd_kec = '')
    {
        $this->db->where('visible', 1);
        if (!empty($kd_kec)) {
            $this->db->where('Kd_Kec', $kd_kec);
        }
        $this->db->order_by('Nama_Desa', 'ASC');
        return $this->db->get('master_desa')->result();
    }

    /**
     * Daftar dusun untuk filter mengikuti scope desa / kecamatan terpilih.
     * Keduanya kosong (semua kecamatan & semua desa) menghasilkan daftar kosong
     * karena jumlah dusun se-kabupaten terlalu besar untuk sebuah dropdown.
     */
    public function get_dusun_scope($kd_kec = '', $kd_desa = '')
    {
        if (!empty($kd_desa)) {
            return $this->get_dusun_by_desa($kd_desa);
        }
        if (empty($kd_kec)) {
            return array();
        }
        $this->db->where('Kd_Kec', $kd_kec);
        $this->db->order_by('dusun', 'ASC');
        return $this->db->get('master_dusun')->result();
    }

    /**
     * Catatan Ibu Hamil & Bayi untuk semua kombinasi filter wilayah/periode.
     * Nilai kosong / 0 pada tiap filter berarti "semua". Bila bulan atau tahun
     * "semua", baris digabung menjadi satu baris rekap per dusun.
     *
     * @param array $s kec_id, desa_id, nama_dusun, bulan, tahun
     * @return array
     */
    public function get_catatan_ibu_bayi_by_scope($s)
    {
        $this->db->select('c.*, md.Nama_Desa, mk.Nama_Kecamatan');
        $this->db->from('catatan_ibu_bayi_tp_pkk c');
        $this->db->join('master_desa md', 'md.Kd_Desa = c.kode_desa', 'left');
        $this->db->join('master_kecamatan mk', 'mk.Kd_Kec = c.kode_kecamatan', 'left');
        $this->db->where('c.visible', 1);
        if (!empty($s['kec_id'])) {
            $this->db->where('c.kode_kecamatan', $s['kec_id']);
        }
        if (!empty($s['desa_id'])) {
            $this->db->where('c.kode_desa', $s['desa_id']);
        }
        if (!empty($s['nama_dusun'])) {
            $this->db->where('c.nama_dusun', $s['nama_dusun']);
        }
        if (!empty($s['bulan'])) {
            $this->db->where('c.bulan', (int) $s['bulan']);
        }
        if (!empty($s['tahun'])) {
            $this->db->where('c.tahun', (int) $s['tahun']);
        }
        $this->db->order_by('mk.Nama_Kecamatan', 'ASC');
        $this->db->order_by('md.Nama_Desa', 'ASC');
        $this->db->order_by('c.nama_dusun', 'ASC');
        $this->db->order_by('c.tahun', 'ASC');
        $this->db->order_by('c.bulan', 'ASC');
        $rows = $this->db->get()->result();

        if (!empty($s['bulan']) && !empty($s['tahun'])) {
            return $rows;
        }

        return $this->gabung_periode($rows, array(
            'ibu_hamil', 'ibu_melahirkan', 'ibu_nifas', 'ibu_meninggal',
            'bayi_lahir_l', 'bayi_lahir_p', 'bayi_akte_ada', 'bayi_akte_tidak',
            'bayi_meninggal_l', 'bayi_meninggal_p', 'balita_meninggal_l', 'balita_meninggal_p'
        ), array('jml_rw', 'jml_rt', 'jml_dasawisma'));
    }

    /**
     * Catatan Kegiatan Warga untuk semua kombinasi filter wilayah/tahun.
     * Tabel ini adalah snapshot tahunan (tanpa kolom bulan), sehingga pilihan
     * "Semua Tahun" memakai nilai tahun terakhir tiap dusun, bukan penjumlahan.
     *
     * @param array $s kec_id, desa_id, nama_dusun, tahun
     * @return array
     */
    public function get_catatan_warga_by_scope($s)
    {
        $this->db->select('c.*, md.Nama_Desa, mk.Nama_Kecamatan');
        $this->db->from('catatan_warga_tp_pkk c');
        $this->db->join('master_desa md', 'md.Kd_Desa = c.kode_desa', 'left');
        $this->db->join('master_kecamatan mk', 'mk.Kd_Kec = c.kode_kecamatan', 'left');
        $this->db->where('c.visible', 1);
        if (!empty($s['kec_id'])) {
            $this->db->where('c.kode_kecamatan', $s['kec_id']);
        }
        if (!empty($s['desa_id'])) {
            $this->db->where('c.kode_desa', $s['desa_id']);
        }
        if (!empty($s['nama_dusun'])) {
            $this->db->where('c.nama_dusun', $s['nama_dusun']);
        }
        if (!empty($s['tahun'])) {
            $this->db->where('c.tahun', (int) $s['tahun']);
        }
        $this->db->order_by('mk.Nama_Kecamatan', 'ASC');
        $this->db->order_by('md.Nama_Desa', 'ASC');
        $this->db->order_by('c.nama_dusun', 'ASC');
        $this->db->order_by('c.tahun', 'ASC');
        $rows = $this->db->get()->result();

        if (!empty($s['tahun'])) {
            return $rows;
        }

        return $this->gabung_periode($rows, array(), array(), 'terbaru');
    }

    /**
     * Gabung beberapa baris periode menjadi satu baris per dusun.
     * $jumlah dijumlah, $maks diambil nilai tertingginya (data stok agar tidak
     * berlipat jumlah periode), mode 'terbaru' memakai baris periode terakhir.
     */
    private function gabung_periode($rows, $jumlah = array(), $maks = array(), $mode = 'jumlah')
    {
        $groups = array();
        foreach ($rows as $r) {
            $key = $r->kode_kecamatan . '|' . $r->kode_desa . '|' . trim((string) $r->nama_dusun);
            if (!isset($groups[$key])) {
                $groups[$key] = array();
            }
            $groups[$key][] = $r;
        }

        $result = array();
        foreach ($groups as $list) {
            $terakhir = $list[count($list) - 1];
            $c = clone $terakhir;

            if ($mode !== 'terbaru') {
                $c = clone $list[0];
                foreach ($jumlah as $col) {
                    $c->{$col} = 0;
                }
                foreach ($maks as $col) {
                    $c->{$col} = 0;
                }
                foreach ($list as $r) {
                    foreach ($jumlah as $col) {
                        $c->{$col} += (int) $r->{$col};
                    }
                    foreach ($maks as $col) {
                        $c->{$col} = max((int) $c->{$col}, (int) $r->{$col});
                    }
                }
                $c->keterangan = '';
                foreach ($list as $r) {
                    if (trim((string) $r->keterangan) !== '') {
                        $c->keterangan = $r->keterangan;
                        break;
                    }
                }
                // Baris hasil gabungan tidak lagi mewakili satu record tunggal
                $c->id = 0;
                $c->tahun = 0;
                if (property_exists($c, 'bulan')) {
                    $c->bulan = 0;
                }
            }

            $c->is_rekap = 1;
            $c->jumlah_periode = count($list);
            $c->periode_awal = (int) $list[0]->tahun;
            $c->periode_akhir = (int) $terakhir->tahun;
            $result[] = $c;
        }

        return $result;
    }

    /**
     * Get single Catatan Warga record by ID
     */
    public function get_catatan_warga_by_id($id)
    {
        $this->db->where('id', $id);
        $this->db->where('visible', 1);
        return $this->db->get('catatan_warga_tp_pkk')->row();
    }

    /**
     * Save Catatan Warga Total Desa (Insert or Update)
     */
    public function save_catatan_warga($data, $id = null)
    {
        if (!empty($id)) {
            $this->db->where('id', $id);
            $data['updated_at'] = date('Y-m-d H:i:s');
            $data['updated_by'] = $this->session->userdata('user_id');
            return $this->db->update('catatan_warga_tp_pkk', $data);
        } else {
            $data['created_by'] = $this->session->userdata('user_id');
            $data['visible'] = 1;
            return $this->db->insert('catatan_warga_tp_pkk', $data);
        }
    }

    /**
     * Soft delete Catatan Warga record
     */
    public function delete_catatan_warga($id)
    {
        $this->db->where('id', $id);
        return $this->db->update('catatan_warga_tp_pkk', array(
            'visible' => 0,
            'updated_at' => date('Y-m-d H:i:s'),
            'updated_by' => $this->session->userdata('user_id')
        ));
    }

    /**
     * Get Catatan Ibu Hamil, Melahirkan, Nifas, Bayi & Balita TP PKK Desa/Kelurahan
     * $nama_dusun opsional: bila diisi hanya data dusun/lingkungan tersebut yang diambil
     */
    public function get_catatan_ibu_bayi($kode_desa, $bulan, $tahun, $nama_dusun = null)
    {
        $this->db->select('c.*, md.Nama_Desa, mk.Nama_Kecamatan');
        $this->db->from('catatan_ibu_bayi_tp_pkk c');
        $this->db->join('master_desa md', 'md.Kd_Desa = c.kode_desa', 'left');
        $this->db->join('master_kecamatan mk', 'mk.Kd_Kec = c.kode_kecamatan', 'left');
        $this->db->where('c.kode_desa', $kode_desa);
        $this->db->where('c.bulan', $bulan);
        $this->db->where('c.tahun', $tahun);
        $this->db->where('c.visible', 1);
        if (!empty($nama_dusun)) {
            $this->db->where('c.nama_dusun', $nama_dusun);
        }
        $this->db->order_by('c.nama_dusun', 'ASC');
        $this->db->order_by('c.id', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Save Catatan Ibu Hamil, Melahirkan, Nifas, Bayi & Balita (Insert or Update)
     */
    public function save_catatan_ibu_bayi($data, $id = null)
    {
        if (!empty($id)) {
            $this->db->where('id', $id);
            $data['updated_at'] = date('Y-m-d H:i:s');
            $data['updated_by'] = $this->session->userdata('user_id');
            return $this->db->update('catatan_ibu_bayi_tp_pkk', $data);
        } else {
            $data['created_by'] = $this->session->userdata('user_id');
            $data['visible'] = 1;
            return $this->db->insert('catatan_ibu_bayi_tp_pkk', $data);
        }
    }

    /**
     * Soft delete Catatan Ibu Hamil & Bayi record
     */
    public function delete_catatan_ibu_bayi($id)
    {
        $this->db->where('id', $id);
        return $this->db->update('catatan_ibu_bayi_tp_pkk', array(
            'visible' => 0,
            'updated_at' => date('Y-m-d H:i:s'),
            'updated_by' => $this->session->userdata('user_id')
        ));
    }

    /**
     * Rekapitulasi Catatan Ibu Hamil, Melahirkan, Nifas, Bayi & Balita Tingkat Kecamatan
     * (Lampiran 4.19b - 19 Kolom). Bila $jenjang diisi 'kecamatan', barisnya menjadi
     * per kecamatan se-kabupaten.
     *
     * @param string $kode_kecamatan kosong berarti semua kecamatan
     * @param int    $bulan
     * @param int    $tahun
     * @param string $jenjang 'desa' | 'kecamatan'
     * @return array
     */
    public function get_rekap_ibu_bayi_kecamatan($kode_kecamatan, $bulan, $tahun, $jenjang = 'desa')
    {
        $per_kecamatan = ($jenjang === 'kecamatan');

        $angka = '
            SUM(c.jml_rw) as jml_rw,
            SUM(c.jml_rt) as jml_rt,
            SUM(c.jml_dasawisma) as jml_dasawisma,
            SUM(c.ibu_hamil) as ibu_hamil,
            SUM(c.ibu_melahirkan) as ibu_melahirkan,
            SUM(c.ibu_nifas) as ibu_nifas,
            SUM(c.ibu_meninggal) as ibu_meninggal,
            SUM(c.bayi_lahir_l) as bayi_lahir_l,
            SUM(c.bayi_lahir_p) as bayi_lahir_p,
            SUM(c.bayi_akte_ada) as bayi_akte_ada,
            SUM(c.bayi_akte_tidak) as bayi_akte_tidak,
            SUM(c.bayi_meninggal_l) as bayi_meninggal_l,
            SUM(c.bayi_meninggal_p) as bayi_meninggal_p,
            SUM(c.balita_meninggal_l) as balita_meninggal_l,
            SUM(c.balita_meninggal_p) as balita_meninggal_p,
            GROUP_CONCAT(DISTINCT NULLIF(c.keterangan, "") SEPARATOR "; ") as keterangan
        ';

        if ($per_kecamatan) {
            $kepala = '
                mk.Kd_Kec,
                mk.Nama_Kecamatan,
                COUNT(DISTINCT c.kode_desa) as jml_desa,
                COUNT(DISTINCT c.kode_desa, c.nama_dusun) as jml_dusun,
            ';
        } else {
            $kepala = '
                md.Kd_Desa,
                md.Nama_Desa,
                COUNT(c.id) as jml_dusun,
            ';
        }

        $this->db->select($kepala . $angka);
        $this->db->from('catatan_ibu_bayi_tp_pkk c');
        if ($per_kecamatan) {
            $this->db->join('master_kecamatan mk', 'mk.Kd_Kec = c.kode_kecamatan', 'left');
        } else {
            $this->db->join('master_desa md', 'md.Kd_Desa = c.kode_desa', 'left');
        }
        if (!empty($kode_kecamatan)) {
            $this->db->where('c.kode_kecamatan', $kode_kecamatan);
        }
        if (!empty($bulan)) {
            $this->db->where('c.bulan', $bulan);
        }
        $this->db->where('c.tahun', $tahun);
        $this->db->where('c.visible', 1);

        if ($per_kecamatan) {
            $this->db->group_by(array('c.kode_kecamatan', 'mk.Kd_Kec', 'mk.Nama_Kecamatan'));
            $this->db->order_by('mk.Nama_Kecamatan', 'ASC');
        } else {
            $this->db->group_by(array('c.kode_desa', 'md.Kd_Desa', 'md.Nama_Desa'));
            $this->db->order_by('md.Nama_Desa', 'ASC');
        }
        return $this->db->get()->result();
    }

    /**
     * Daftar kolom yang dijumlahkan saat baris dusun diringkas ke tingkat desa.
     *
     * @param string $jenis 'ibu_bayi' | 'warga'
     * @return array
     */
    private function kolom_cetak_satuan($jenis)
    {
        if ($jenis === 'ibu_bayi') {
            return array(
                'jml_rw', 'jml_rt', 'jml_dasawisma',
                'ibu_hamil', 'ibu_melahirkan', 'ibu_nifas', 'ibu_meninggal',
                'bayi_lahir_l', 'bayi_lahir_p', 'bayi_akte_ada', 'bayi_akte_tidak',
                'bayi_meninggal_l', 'bayi_meninggal_p',
                'balita_meninggal_l', 'balita_meninggal_p'
            );
        }

        return array(
            'jml_rw', 'jml_rt', 'jml_dasawisma', 'jml_krt', 'jml_kk',
            'total_l', 'total_p', 'balita_l', 'balita_p', 'pus', 'wus',
            'ibu_hamil', 'ibu_menyusui', 'lansia', 'buta', 'buta_l', 'buta_p',
            'sehat_layak_huni', 'tidak_sehat_layak_huni', 'tempat_sampah', 'spal',
            'pdam', 'sumur', 'sungai', 'dll', 'jamban', 'beras', 'non_beras',
            'up2k', 'pemanfaatan_tanah', 'industri_rumah_tangga', 'kesling'
        );
    }

    /**
     * Bagi baris per dusun menjadi unit per desa untuk cetak format
     * desa/kelurahan. Baris tidak diubah, hanya dikelompokkan, agar tiap desa
     * bisa dicetak pada halaman sendiri.
     *
     * @param array $rows baris hasil get_catatan_*_by_scope()
     * @return array
     */
    public function unit_cetak_desa($rows)
    {
        $units = array();
        foreach ($rows as $r) {
            $key = $r->kode_kecamatan . '|' . $r->kode_desa;
            if (!isset($units[$key])) {
                $units[$key] = array(
                    'kode_kecamatan' => $r->kode_kecamatan,
                    'nama_kecamatan' => isset($r->Nama_Kecamatan) ? $r->Nama_Kecamatan : '',
                    'kode_desa'      => $r->kode_desa,
                    'nama_desa'      => isset($r->Nama_Desa) ? $r->Nama_Desa : '',
                    'rows'           => array()
                );
            }
            $units[$key]['rows'][] = $r;
        }

        return array_values($units);
    }

    /**
     * Ringkas baris per dusun menjadi satu baris per desa dalam satu kecamatan.
     * Dipakai untuk cetak rekap tingkat kecamatan (Lampiran 4.17b).
     *
     * @param array  $rows baris hasil get_catatan_*_by_scope()
     * @param string $jenis 'ibu_bayi' | 'warga'
     * @return array
     */
    public function rekap_per_desa($rows, $jenis)
    {
        $kolom = $this->kolom_cetak_satuan($jenis);
        $per_desa = array();

        foreach ($rows as $r) {
            $key = trim((string) $r->kode_desa);
            if ($key === '') $key = 'unknown';

            if (!isset($per_desa[$key])) {
                $k = new stdClass();
                $k->id = 0;
                $k->kode_desa = $r->kode_desa;
                $k->kode_kecamatan = $r->kode_kecamatan;
                $k->Nama_Desa = isset($r->Nama_Desa) ? $r->Nama_Desa : '';
                $k->Nama_Kecamatan = isset($r->Nama_Kecamatan) ? $r->Nama_Kecamatan : '';
                $k->keterangan = '';
                foreach ($kolom as $col) {
                    $k->{$col} = 0;
                }
                $per_desa[$key] = array(
                    'info'  => $k,
                    'dusun' => array(),
                    'ket'   => array(),
                    'baris' => 0
                );
            }

            foreach ($kolom as $col) {
                $per_desa[$key]['info']->{$col} += (int) $r->{$col};
            }
            $per_desa[$key]['baris']++;

            $nama_dusun = trim((string) $r->nama_dusun);
            if ($nama_dusun !== '' && !in_array($nama_dusun, $per_desa[$key]['dusun'], TRUE)) {
                $per_desa[$key]['dusun'][] = $nama_dusun;
            }

            $ket = trim((string) $r->keterangan);
            if ($ket !== '' && !in_array($ket, $per_desa[$key]['ket'], TRUE)) {
                $per_desa[$key]['ket'][] = $ket;
            }
        }

        $hasil = array();
        foreach ($per_desa as $d) {
            $d['info']->jml_dusun = $d['dusun'] ? count($d['dusun']) : $d['baris'];
            $ket = implode('; ', $d['ket']);
            $d['info']->keterangan = strlen($ket) > 120 ? substr($ket, 0, 117) . '...' : $ket;
            $hasil[] = $d['info'];
        }

        usort($hasil, function ($a, $b) {
            return strcasecmp($a->Nama_Desa, $b->Nama_Desa);
        });

        return $hasil;
    }

    /**
     * Ringkas baris per dusun menjadi satu baris per kecamatan se-kabupaten,
     * dipakai tampilan maupun cetak rekap tingkat kabupaten.
     *
     * Baris masukan sudah satu baris per dusun (hasil gabung_periode) sehingga
     * penjumlahan ke tingkat kecamatan aman. Nama dusun sering berulang antar
     * desa, jadi perhitungan dusun memakai kunci desa + nama dusun.
     *
     * @param array  $rows baris hasil get_catatan_*_by_scope()
     * @param string $jenis 'ibu_bayi' | 'warga'
     * @return array
     */
    public function rekap_per_kecamatan($rows, $jenis)
    {
        $kolom = $this->kolom_cetak_satuan($jenis);
        $per_kec = array();

        foreach ($rows as $r) {
            $key = $r->kode_kecamatan;
            if (!isset($per_kec[$key])) {
                $k = new stdClass();
                $k->id = 0;
                $k->Kd_Kec = $r->kode_kecamatan;
                $k->kode_kecamatan = $r->kode_kecamatan;
                $k->Nama_Kecamatan = isset($r->Nama_Kecamatan) ? $r->Nama_Kecamatan : '';
                $k->nama_dusun = '';
                $k->keterangan = '';
                $k->jumlah_periode = 0;
                $k->periode_awal = 0;
                $k->periode_akhir = 0;
                foreach ($kolom as $col) {
                    $k->{$col} = 0;
                }
                $per_kec[$key] = array(
                    'info'  => $k,
                    'desa'  => array(),
                    'dusun' => array(),
                    'ket'   => array(),
                    'baris' => 0
                );
            }

            foreach ($kolom as $col) {
                $per_kec[$key]['info']->{$col} += (int) $r->{$col};
            }
            $per_kec[$key]['baris']++;

            $kode_desa = trim((string) $r->kode_desa);
            if ($kode_desa !== '' && !in_array($kode_desa, $per_kec[$key]['desa'], TRUE)) {
                $per_kec[$key]['desa'][] = $kode_desa;
            }
            $kunci_dusun = $kode_desa . '|' . trim((string) $r->nama_dusun);
            if (!isset($per_kec[$key]['dusun'][$kunci_dusun])) {
                $per_kec[$key]['dusun'][$kunci_dusun] = 1;
            }

            if (isset($r->jumlah_periode)) {
                $per_kec[$key]['info']->jumlah_periode = max(
                    $per_kec[$key]['info']->jumlah_periode,
                    (int) $r->jumlah_periode
                );
            }
            if (!empty($r->periode_awal)) {
                $awal = (int) $r->periode_awal;
                $per_kec[$key]['info']->periode_awal = $per_kec[$key]['info']->periode_awal > 0
                    ? min($per_kec[$key]['info']->periode_awal, $awal)
                    : $awal;
            }
            if (!empty($r->periode_akhir)) {
                $per_kec[$key]['info']->periode_akhir = max($per_kec[$key]['info']->periode_akhir, (int) $r->periode_akhir);
            }

            $ket = trim((string) $r->keterangan);
            if ($ket !== '' && !in_array($ket, $per_kec[$key]['ket'], TRUE)) {
                $per_kec[$key]['ket'][] = $ket;
            }
        }

        $hasil = array();
        foreach ($per_kec as $d) {
            $d['info']->jml_desa = count($d['desa']);
            $d['info']->jml_dusun = $d['dusun'] ? count($d['dusun']) : $d['baris'];
            // Kolom KETERANGAN pada lampiran sempit, jadi catatan dibatasi.
            $ket = implode('; ', $d['ket']);
            $d['info']->keterangan = strlen($ket) > 120 ? substr($ket, 0, 117) . '...' : $ket;
            $hasil[] = $d['info'];
        }

        usort($hasil, function ($a, $b) {
            return strcasecmp($a->Nama_Kecamatan, $b->Nama_Kecamatan);
        });

        return $hasil;
    }
}
