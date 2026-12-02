<?php

/**
 * Pokja_lama_model
 *
 * Model pendukung menu "Kegiatan Pokja PKK (Lama)".
 *
 * Murni VIEW: mengambil daftar data dari tabel versi LAMA (tbl_keg_pokja_X_old)
 * hasil import, supaya yang tampil adalah data riil sebelum perubahan format baru.
 *
 * Daftar dibangun dengan select "tabel.*" sehingga hanya menyentuh kolom yang benar-
 * benar ada pada skema lama (menhindari "Unknown column" bila tabel aktif punya
 * kolom program tambahan yang tidak dimiliki tabel _old). Pembatasan wilayah
 * (region-scoping) dan filter level/visible disamakan dengan model Pokja aktif.
 */
class Pokja_lama_model extends MY_Model
{
    protected $kecamatan = 'master_kecamatan';
    protected $desa = 'master_desa';
    protected $dusun = 'master_dusun';

    /**
     * Build server-side DataTables JSON dari sebuah tabel Pokja versi lama.
     *
     * @param string $table nama tabel _old (mis. tbl_keg_pokja_1_old)
     * @param int    $level 1=kecamatan,2=desa,3=dusun,4=rw,5=rt
     * @return string JSON hasil Datatables
     */
    public function datatables_lama($table, $level)
    {
        $select = $table . ".*,"
            . $this->kecamatan . ".Nama_Kecamatan,"
            . $this->desa . ".Nama_Desa,"
            . $this->dusun . ".dusun as nama_dusun";

        $this->datatables->select($select);
        $this->datatables->from($table);
        $this->datatables->join($this->kecamatan, $this->kecamatan . '.Kd_Kec = ' . $table . '.kode_kecamatan', 'left');
        $this->datatables->join($this->desa, $this->desa . '.Kd_Desa = ' . $table . '.kode_desa', 'left');
        $this->datatables->join($this->dusun, $this->dusun . '.id = ' . $table . '.dusun', 'left');

        $levelNames = array(1 => 'kecamatan', 2 => 'desa', 3 => 'dusun', 4 => 'rw', 5 => 'rt');
        if (isset($levelNames[$level])) {
            $this->datatables->where($table . '.level', $levelNames[$level]);
        }

        // Region-scoping: sama persis dengan model Pokja aktif (hanya role_id == 3).
        $level_id = $this->session->userdata('level_id');
        $role_id = $this->session->userdata('role_id');
        if ($role_id == 3) {
            if ($level_id == 3) {
                $this->datatables->where($table . '.kode_kecamatan', $this->session->userdata('kec_id'));
            } elseif ($level_id == 4) {
                $this->datatables->where($table . '.kode_kecamatan', $this->session->userdata('kec_id'));
                $this->datatables->where($table . '.kode_desa', $this->session->userdata('desa_id'));
            } elseif ($level_id == 5) {
                $this->datatables->where($table . '.kode_kecamatan', $this->session->userdata('kec_id'));
                $this->datatables->where($table . '.kode_desa', $this->session->userdata('desa_id'));
                $this->datatables->where($table . '.dusun', $this->session->userdata('dusun_id'));
            } elseif ($level_id == 6) {
                $this->datatables->where($table . '.kode_kecamatan', $this->session->userdata('kec_id'));
                $this->datatables->where($table . '.kode_desa', $this->session->userdata('desa_id'));
                $this->datatables->where($table . '.dusun', $this->session->userdata('dusun_id'));
                $this->datatables->where($table . '.rw', $this->session->userdata('rw'));
            } elseif ($level_id == 7) {
                $this->datatables->where($table . '.kode_kecamatan', $this->session->userdata('kec_id'));
                $this->datatables->where($table . '.kode_desa', $this->session->userdata('desa_id'));
                $this->datatables->where($table . '.dusun', $this->session->userdata('dusun_id'));
                $this->datatables->where($table . '.rw', $this->session->userdata('rw'));
                $this->datatables->where($table . '.rt', $this->session->userdata('rt'));
            }
        }

        $this->datatables->where($table . '.visible', 1);
        return $this->datatables->generate();
    }
}
