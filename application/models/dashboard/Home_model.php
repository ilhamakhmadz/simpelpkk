<?php

class Home_model extends MY_Model
{
    protected $table = 'pkk';
    protected $anggota = 'pkk_anggota';
    protected $aparatur = 'pkk_aparatur';
    private $ci;

    public function __construct()
    {
        parent::__construct();
    }

    private function _is_year($year)
    {
        return !($year === 'all' || $year === null || $year === '');
    }

    /** Terapkan batasan wilayah (scope) pada query builder. */
    private function _apply_scope($scope, $cols = null)
    {
        if (empty($scope) || !is_array($scope)) {
            return;
        }
        $cols = $cols ?: array('kode_kecamatan', 'kode_desa', 'dusun', 'rw', 'rt');
        foreach ($cols as $c) {
            if (isset($scope[$c]) && $scope[$c] !== '' && $scope[$c] !== null) {
                $this->db->where($this->table . '.' . $c, $scope[$c]);
            }
        }
    }

    private function _region_key($scope)
    {
        foreach (array('rt', 'rw', 'dusun', 'kode_desa', 'kode_kecamatan') as $c) {
            if (isset($scope[$c]) && $scope[$c] !== '' && $scope[$c] !== null) {
                return $c;
            }
        }
        return 'kode_kecamatan';
    }

    /**
     * Filter tahun untuk agregat SUM.
     * Tahun numerik -> date_year = tsb.
     * 'all'         -> baris tahun terbaru per wilayah (hindari dobel tahun).
     */
    private function _apply_year($year, $region_col = 'kode_kecamatan', $level = 'kecamatan')
    {
        if ($this->_is_year($year)) {
            $this->db->where($this->table . '.date_year', (int) $year);
        } else {
            $lvl = ($level === null) ? '' : (' AND p2.level=' . $this->db->escape($level));
            $sub = "SELECT MAX(p2.date_year) FROM " . $this->table . " p2 WHERE p2.visible=1"
                 . $lvl . " AND p2." . $region_col . " = " . $this->table . "." . $region_col;
            $this->db->where($this->table . ".date_year = ($sub)", null, false);
        }
    }

    // Jumlah kecamatan (admin: semua; kecamatan user: 1; desa user: kecamatan induk = 1).
    public function get_jml_kec($year = 'all', $scope = array())
    {
        $this->db->select('COUNT(DISTINCT ' . $this->table . '.kode_kecamatan) as jml_kec');
        $this->db->from($this->table);
        $this->db->where($this->table . '.visible', 1);
        $this->db->where($this->table . '.level', 'kecamatan');
        $this->_apply_scope($scope, array('kode_kecamatan'));
        if ($this->_is_year($year)) {
            $this->db->where($this->table . '.date_year', (int) $year);
        }
        return $this->db->get()->row();
    }

    // Jumlah desa dalam wilayah user.
    public function get_jml_desa($year = 'all', $scope = array())
    {
        $this->db->select('COUNT(DISTINCT ' . $this->table . '.kode_desa) as jml_desa');
        $this->db->from($this->table);
        $this->db->where($this->table . '.visible', 1);
        $this->db->where($this->table . '.level', 'desa');
        $this->_apply_scope($scope, array('kode_kecamatan', 'kode_desa'));
        if ($this->_is_year($year)) {
            $this->db->where($this->table . '.date_year', (int) $year);
        }
        return $this->db->get()->row();
    }

    /** Helper kartu berbasis SUM pada baris level user (admin: kecamatan). */
    private function _sum($expr, $alias, $year, $scope = array())
    {
        $agg = !empty($scope['level']) ? $scope['level'] : 'kecamatan';
        $this->db->select($expr . ' as ' . $alias);
        $this->db->from($this->table);
        $this->db->where($this->table . '.visible', 1);
        $this->db->where($this->table . '.level', $agg);
        $this->_apply_scope($scope);
        $this->_apply_year($year, $this->_region_key($scope), $agg);
        return $this->db->get()->row();
    }

    public function get_jml_rw($year = 'all', $scope = array())
    {
        return $this->_sum('SUM(jml_kelompok_pkk_rw)', 'jml_rw', $year, $scope);
    }

    public function get_jml_rt($year = 'all', $scope = array())
    {
        return $this->_sum('SUM(jml_kelompok_pkk_rt)', 'jml_rt', $year, $scope);
    }

    public function get_jml_dasawisma($year = 'all', $scope = array())
    {
        return $this->_sum('SUM(jml_kelompok_dasawisma)', 'jml_dasawisma', $year, $scope);
    }

    public function get_jml_krt($year = 'all', $scope = array())
    {
        return $this->_sum('SUM(jml_krt)', 'jml_krt', $year, $scope);
    }

    public function get_jml_kk($year = 'all', $scope = array())
    {
        return $this->_sum('SUM(jml_kk)', 'jml_kk', $year, $scope);
    }

    public function get_jml_penduduk($year = 'all', $scope = array())
    {
        return $this->_sum('SUM(jml_penduduk)', 'jml_penduduk', $year, $scope);
    }

    public function get_jml_kader($year = 'all', $scope = array())
    {
        $expr = 'SUM(jml_anggota_tp_pkk_laki) + SUM(jml_anggota_tp_pkk_perempuan) + '
              . 'SUM(jml_kader_umum_laki) + SUM(jml_kader_umum_perempuan) + '
              . 'SUM(jml_kader_khusus_laki) + SUM(jml_kader_khusus_perempuan)';
        return $this->_sum($expr, 'jml_kader', $year, $scope);
    }

    public function get_all_dokumen()
    {
        $this->db->select('*');
        $this->db->from("master_dokumen");
        $this->db->where("master_dokumen" . '.visible', 1);
        return $this->db->get()->result();
    }

    public function get_all_galeri()
    {
        $this->db->select('*');
        $this->db->from("master_galeri");
        $this->db->where("master_galeri" . '.visible', 1);
        return $this->db->get()->result();
    }
}
