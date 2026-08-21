<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_kategori extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function get_all() {
        $this->db->order_by('jenis', 'ASC');
        $this->db->order_by('nama_kategori', 'ASC');
        return $this->db->get('tb_kategori')->result();
    }

    public function get_by_jenis($jenis) {
        $this->db->where('jenis', $jenis);
        $this->db->order_by('nama_kategori', 'ASC');
        return $this->db->get('tb_kategori')->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where('tb_kategori', array('id_kategori' => $id))->row();
    }

    public function insert($data) {
        return $this->db->insert('tb_kategori', $data);
    }

    public function update($id, $data) {
        $this->db->where('id_kategori', $id);
        return $this->db->update('tb_kategori', $data);
    }

    public function delete($id) {
        $this->db->where('id_kategori', $id);
        return $this->db->delete('tb_kategori');
    }
}
