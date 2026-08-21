<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_pengaturan extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function get_pengaturan() {
        $query = $this->db->get_where('tb_pengaturan', array('id' => 1));
        if ($query->num_rows() > 0) {
            return $query->row();
        } else {
            // Default object
            return (object) array(
                'id' => 1,
                'nama_aplikasi' => 'LAPORAN CELENGAN SEDEKAH SHUBUH',
                'nama_masjid' => 'Celengan Sedekah Subuh Jamaah',
                'alamat' => 'DKM / Majelis Ta\'lim',
                'saldo_awal' => 4695000.00,
                'keterangan_saldo_awal' => 'Saldo Awal Sebelum Januari 2026'
            );
        }
    }

    public function get_saldo_awal() {
        $p = $this->get_pengaturan();
        return (float) ($p->saldo_awal ?? 0);
    }

    public function update_pengaturan($data) {
        $this->db->where('id', 1);
        return $this->db->update('tb_pengaturan', $data);
    }
}
