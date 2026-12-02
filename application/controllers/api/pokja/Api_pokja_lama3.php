<?php

/**
 * Api_pokja_lama3
 *
 * Endpoint daftar (server-side DataTables) untuk menu "Kegiatan Pokja PKK (Lama)"
 * Pokja III. Sumber data: tabel lama tbl_keg_pokja_3_old (data riil hasil import).
 * Murni read-only: hanya method level kecamatan/desa/dusun/rw/rt, tanpa add/edit/delete.
 */
class Api_pokja_lama3 extends Admin_Controller
{
    protected $table = 'tbl_keg_pokja_3_old';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('pokja/pokja_lama_model');
    }

    public function kecamatan()
    {
        echo $this->pokja_lama_model->datatables_lama($this->table, 1);
    }
    public function desa()
    {
        echo $this->pokja_lama_model->datatables_lama($this->table, 2);
    }
    public function dusun()
    {
        echo $this->pokja_lama_model->datatables_lama($this->table, 3);
    }
    public function rw()
    {
        echo $this->pokja_lama_model->datatables_lama($this->table, 4);
    }
    public function rt()
    {
        echo $this->pokja_lama_model->datatables_lama($this->table, 5);
    }
}
