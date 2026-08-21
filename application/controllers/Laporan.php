<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_transaksi');
        $this->load->model('M_kategori');
        $this->load->model('M_pengaturan');
    }

    public function index() {
        $bulan_periode = $this->input->get('bulan_periode', TRUE);
        $keyword = $this->input->get('keyword', TRUE);
        $id_kategori = $this->input->get('id_kategori', TRUE);

        $data['title'] = 'Laporan Celengan Sedekah Shubuh';
        $data['pengaturan'] = $this->M_pengaturan->get_pengaturan();
        $data['kategori_list'] = $this->M_kategori->get_all();
        $data['periodes'] = $this->M_transaksi->get_distinct_periodes();
        
        $data['bulan_periode'] = $bulan_periode;
        $data['keyword'] = $keyword;
        $data['id_kategori'] = $id_kategori;

        $data['laporan'] = $this->M_transaksi->get_laporan_lengkap($bulan_periode, $keyword, $id_kategori);

        $this->load->view('layout/header', $data);
        $this->load->view('laporan/index', $data);
        $this->load->view('layout/footer', $data);
    }

    public function cetak() {
        $bulan_periode = $this->input->get('bulan_periode', TRUE);
        $keyword = $this->input->get('keyword', TRUE);
        $id_kategori = $this->input->get('id_kategori', TRUE);

        $data['title'] = 'Cetak Laporan Celengan Sedekah Shubuh';
        $data['pengaturan'] = $this->M_pengaturan->get_pengaturan();
        $data['bulan_periode'] = $bulan_periode;
        $data['laporan'] = $this->M_transaksi->get_laporan_lengkap($bulan_periode, $keyword, $id_kategori);

        $this->load->view('laporan/cetak', $data);
    }

    public function export_excel() {
        $bulan_periode = $this->input->get('bulan_periode', TRUE);
        $keyword = $this->input->get('keyword', TRUE);
        $id_kategori = $this->input->get('id_kategori', TRUE);

        $pengaturan = $this->M_pengaturan->get_pengaturan();
        $laporan = $this->M_transaksi->get_laporan_lengkap($bulan_periode, $keyword, $id_kategori);

        $filename = 'Laporan_Celengan_Sedekah_Subuh_' . date('Ymd_His') . '.xls';

        header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header("Pragma: no-cache");
        header("Expires: 0");

        echo "\xEF\xBB\xBF"; // UTF-8 BOM

        $this->load->view('laporan/excel', array(
            'pengaturan' => $pengaturan,
            'laporan' => $laporan,
            'bulan_periode' => $bulan_periode
        ));
    }
}
