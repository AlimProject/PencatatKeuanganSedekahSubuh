<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_transaksi');
        $this->load->model('M_pengaturan');
        $this->load->model('M_kategori');
    }

    public function index() {
        $data['title'] = 'Dashboard Ringkasan Keuangan';
        $data['pengaturan'] = $this->M_pengaturan->get_pengaturan();
        $data['ringkasan'] = $this->M_transaksi->get_ringkasan_dashboard();
        $data['chart'] = $this->M_transaksi->get_data_chart();
        
        // Transaksi terbaru (10 transaksi terakhir)
        $data['recent_transaksi'] = $this->M_transaksi->get_all();
        $data['recent_transaksi'] = array_slice($data['recent_transaksi'], 0, 10);
        $data['kategori_list'] = $this->M_kategori->get_all();

        $this->load->view('layout/header', $data);
        $this->load->view('dashboard/index', $data);
        $this->load->view('layout/footer', $data);
    }
}
