<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_kategori');
        $this->load->model('M_pengaturan');
    }

    public function index() {
        $data['title'] = 'Master Kategori Transaksi';
        $data['kategori'] = $this->M_kategori->get_all();
        $data['pengaturan'] = $this->M_pengaturan->get_pengaturan();

        $this->load->view('layout/header', $data);
        $this->load->view('kategori/index', $data);
        $this->load->view('layout/footer', $data);
    }

    public function tambah() {
        $nama_kategori = $this->input->post('nama_kategori', TRUE);
        $jenis = $this->input->post('jenis', TRUE);
        $warna_badge = $this->input->post('warna_badge', TRUE);

        if (empty($nama_kategori) || empty($jenis)) {
            $this->session->set_flashdata('error', 'Nama kategori dan jenis wajib diisi.');
            redirect('kategori');
            return;
        }

        $data = array(
            'nama_kategori' => $nama_kategori,
            'jenis' => $jenis,
            'warna_badge' => !empty($warna_badge) ? $warna_badge : 'success'
        );

        $this->M_kategori->insert($data);
        $this->session->set_flashdata('success', 'Kategori baru berhasil ditambahkan.');
        redirect('kategori');
    }

    public function get_json($id) {
        $data = $this->M_kategori->get_by_id($id);
        echo json_encode($data);
    }

    public function update($id) {
        $nama_kategori = $this->input->post('nama_kategori', TRUE);
        $jenis = $this->input->post('jenis', TRUE);
        $warna_badge = $this->input->post('warna_badge', TRUE);

        if (empty($nama_kategori) || empty($jenis)) {
            $this->session->set_flashdata('error', 'Nama kategori dan jenis wajib diisi.');
            redirect('kategori');
            return;
        }

        $data = array(
            'nama_kategori' => $nama_kategori,
            'jenis' => $jenis,
            'warna_badge' => !empty($warna_badge) ? $warna_badge : 'success'
        );

        $this->M_kategori->update($id, $data);
        $this->session->set_flashdata('success', 'Kategori berhasil diperbarui.');
        redirect('kategori');
    }

    public function hapus($id) {
        $this->M_kategori->delete($id);
        $this->session->set_flashdata('success', 'Kategori berhasil dihapus.');
        redirect('kategori');
    }
}
