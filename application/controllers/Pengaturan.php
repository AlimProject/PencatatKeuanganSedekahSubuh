<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengaturan extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_pengaturan');
    }

    public function index() {
        $data['title'] = 'Pengaturan Saldo Awal & Lembaga';
        $data['pengaturan'] = $this->M_pengaturan->get_pengaturan();

        $this->load->view('layout/header', $data);
        $this->load->view('pengaturan/index', $data);
        $this->load->view('layout/footer', $data);
    }

    public function update() {
        $nama_aplikasi = $this->input->post('nama_aplikasi', TRUE);
        $nama_masjid = $this->input->post('nama_masjid', TRUE);
        $alamat = $this->input->post('alamat', TRUE);
        $saldo_awal_raw = $this->input->post('saldo_awal', TRUE);
        $keterangan_saldo_awal = $this->input->post('keterangan_saldo_awal', TRUE);

        $saldo_awal = parse_rupiah($saldo_awal_raw);

        $data = array(
            'nama_aplikasi' => $nama_aplikasi,
            'nama_masjid' => $nama_masjid,
            'alamat' => $alamat,
            'saldo_awal' => $saldo_awal,
            'keterangan_saldo_awal' => $keterangan_saldo_awal
        );

        $this->M_pengaturan->update_pengaturan($data);
        $this->session->set_flashdata('success', 'Pengaturan & Saldo Awal berhasil disimpan.');
        redirect('pengaturan');
    }
}
