<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_transaksi');
        $this->load->model('M_kategori');
        $this->load->model('M_pengaturan');
    }

    public function index() {
        $filters = array(
            'jenis' => $this->input->get('jenis'),
            'bulan_periode' => $this->input->get('bulan_periode'),
            'id_kategori' => $this->input->get('id_kategori'),
            'keyword' => $this->input->get('keyword')
        );

        $data['title'] = 'Data Transaksi Keuangan';
        $data['filters'] = $filters;
        $data['transaksi'] = $this->M_transaksi->get_all($filters);
        $data['kategori_list'] = $this->M_kategori->get_all();
        $data['periodes'] = $this->M_transaksi->get_distinct_periodes();
        $data['pengaturan'] = $this->M_pengaturan->get_pengaturan();

        $this->load->view('layout/header', $data);
        $this->load->view('transaksi/index', $data);
        $this->load->view('layout/footer', $data);
    }

    public function tambah() {
        $tanggal = $this->input->post('tanggal', TRUE);
        $jenis = $this->input->post('jenis', TRUE);
        $id_kategori = $this->input->post('id_kategori', TRUE);
        $keterangan = $this->input->post('keterangan', TRUE);
        $nominal_raw = $this->input->post('nominal', TRUE);
        $bulan_periode = $this->input->post('bulan_periode', TRUE);
        $catatan = $this->input->post('catatan', TRUE);

        $nominal = parse_rupiah($nominal_raw);

        if (empty($tanggal) || empty($jenis) || empty($keterangan) || $nominal <= 0) {
            $this->session->set_flashdata('error', 'Mohon lengkapi semua bidang yang wajib diisi dan nominal harus lebih dari 0.');
            redirect('transaksi');
            return;
        }

        if (empty($bulan_periode)) {
            $bulan_periode = format_periode_bulan($tanggal);
        }

        $data = array(
            'tanggal' => $tanggal,
            'bulan_periode' => strtoupper($bulan_periode),
            'jenis' => $jenis,
            'id_kategori' => !empty($id_kategori) ? $id_kategori : null,
            'keterangan' => strtoupper($keterangan),
            'nominal' => $nominal,
            'catatan' => $catatan
        );

        $insert = $this->M_transaksi->insert($data);
        if ($insert) {
            $this->session->set_flashdata('success', 'Transaksi berhasil dicatat!');
        } else {
            $this->session->set_flashdata('error', 'Gagal mencatat transaksi.');
        }

        redirect('transaksi');
    }

    public function get_json($id) {
        $data = $this->M_transaksi->get_by_id($id);
        echo json_encode($data);
    }

    public function update($id) {
        $tanggal = $this->input->post('tanggal', TRUE);
        $jenis = $this->input->post('jenis', TRUE);
        $id_kategori = $this->input->post('id_kategori', TRUE);
        $keterangan = $this->input->post('keterangan', TRUE);
        $nominal_raw = $this->input->post('nominal', TRUE);
        $bulan_periode = $this->input->post('bulan_periode', TRUE);
        $catatan = $this->input->post('catatan', TRUE);

        $nominal = parse_rupiah($nominal_raw);

        if (empty($tanggal) || empty($jenis) || empty($keterangan) || $nominal <= 0) {
            $this->session->set_flashdata('error', 'Mohon lengkapi data dengan benar.');
            redirect('transaksi');
            return;
        }

        if (empty($bulan_periode)) {
            $bulan_periode = format_periode_bulan($tanggal);
        }

        $data = array(
            'tanggal' => $tanggal,
            'bulan_periode' => strtoupper($bulan_periode),
            'jenis' => $jenis,
            'id_kategori' => !empty($id_kategori) ? $id_kategori : null,
            'keterangan' => strtoupper($keterangan),
            'nominal' => $nominal,
            'catatan' => $catatan
        );

        $update = $this->M_transaksi->update($id, $data);
        if ($update) {
            $this->session->set_flashdata('success', 'Transaksi berhasil diperbarui!');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui transaksi.');
        }

        redirect('transaksi');
    }

    public function hapus($id) {
        $delete = $this->M_transaksi->delete($id);
        if ($delete) {
            $this->session->set_flashdata('success', 'Transaksi berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus transaksi.');
        }
        redirect('transaksi');
    }
}
