<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_transaksi extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_pengaturan');
    }

    public function get_all($filters = array()) {
        $this->db->select('t.*, k.nama_kategori, k.warna_badge');
        $this->db->from('tb_transaksi t');
        $this->db->join('tb_kategori k', 't.id_kategori = k.id_kategori', 'left');

        if (!empty($filters['jenis'])) {
            $this->db->where('t.jenis', $filters['jenis']);
        }
        if (!empty($filters['bulan_periode'])) {
            $this->db->where('t.bulan_periode', $filters['bulan_periode']);
        }
        if (!empty($filters['id_kategori'])) {
            $this->db->where('t.id_kategori', $filters['id_kategori']);
        }
        if (!empty($filters['keyword'])) {
            $this->db->group_start();
            $this->db->like('t.keterangan', $filters['keyword']);
            $this->db->or_like('k.nama_kategori', $filters['keyword']);
            $this->db->group_end();
        }
        if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
            $this->db->where('t.tanggal >=', $filters['start_date']);
            $this->db->where('t.tanggal <=', $filters['end_date']);
        }

        $this->db->order_by('t.tanggal', 'DESC');
        $this->db->order_by('t.id_transaksi', 'DESC');
        return $this->db->get()->result();
    }

    public function get_by_id($id) {
        $this->db->select('t.*, k.nama_kategori, k.warna_badge');
        $this->db->from('tb_transaksi t');
        $this->db->join('tb_kategori k', 't.id_kategori = k.id_kategori', 'left');
        $this->db->where('t.id_transaksi', $id);
        return $this->db->get()->row();
    }

    public function insert($data) {
        // Auto assign bulan_periode if not set
        if (empty($data['bulan_periode']) && !empty($data['tanggal'])) {
            $data['bulan_periode'] = format_periode_bulan($data['tanggal']);
        }
        return $this->db->insert('tb_transaksi', $data);
    }

    public function update($id, $data) {
        if (empty($data['bulan_periode']) && !empty($data['tanggal'])) {
            $data['bulan_periode'] = format_periode_bulan($data['tanggal']);
        }
        $this->db->where('id_transaksi', $id);
        return $this->db->update('tb_transaksi', $data);
    }

    public function delete($id) {
        $this->db->where('id_transaksi', $id);
        return $this->db->delete('tb_transaksi');
    }

    public function get_distinct_periodes() {
        $this->db->select('bulan_periode, MIN(tanggal) as min_tanggal');
        $this->db->group_by('bulan_periode');
        $this->db->order_by('min_tanggal', 'ASC');
        $result = $this->db->get('tb_transaksi')->result();
        return $result;
    }

    /**
     * Menghasilkan Data Laporan Kas Celengan dengan Running Balance & Grouping Bulanan persis seperti di Excel
     */
    public function get_laporan_lengkap($bulan_periode = null, $keyword = null, $id_kategori = null) {
        $saldo_awal_global = $this->M_pengaturan->get_saldo_awal();
        
        // Ambil semua transaksi urut berdasarkan tanggal ASC dan id ASC untuk menghitung saldo berjalan yang akurat
        $this->db->select('t.*, k.nama_kategori, k.warna_badge');
        $this->db->from('tb_transaksi t');
        $this->db->join('tb_kategori k', 't.id_kategori = k.id_kategori', 'left');
        $this->db->order_by('t.tanggal', 'ASC');
        $this->db->order_by('t.id_transaksi', 'ASC');
        $all_transactions = $this->db->get()->result();

        $running_saldo = $saldo_awal_global;
        $processed_all = array();

        // Hitung running balance untuk setiap baris
        foreach ($all_transactions as $tx) {
            $pemasukan = ($tx->jenis == 'pemasukan') ? (float) $tx->nominal : 0;
            $pengeluaran = ($tx->jenis == 'pengeluaran') ? (float) $tx->nominal : 0;
            
            $running_saldo = $running_saldo + $pemasukan - $pengeluaran;

            $tx->pemasukan = $pemasukan;
            $tx->pengeluaran = $pengeluaran;
            $tx->saldo_berjalan = $running_saldo;

            $processed_all[] = $tx;
        }

        // Kelompokkan per bulan_periode
        $groups = array();
        $grand_pemasukan = 0;
        $grand_pengeluaran = 0;

        foreach ($processed_all as $tx) {
            // Apply filter jika dipilih
            if (!empty($bulan_periode) && $tx->bulan_periode != $bulan_periode) {
                continue;
            }
            if (!empty($id_kategori) && $tx->id_kategori != $id_kategori) {
                continue;
            }
            if (!empty($keyword)) {
                $kw = strtolower($keyword);
                if (strpos(strtolower($tx->keterangan), $kw) === false && strpos(strtolower($tx->nama_kategori ?? ''), $kw) === false) {
                    continue;
                }
            }

            $periode = !empty($tx->bulan_periode) ? $tx->bulan_periode : format_periode_bulan($tx->tanggal);
            if (!isset($groups[$periode])) {
                $groups[$periode] = array(
                    'periode' => $periode,
                    'items' => array(),
                    'total_pemasukan' => 0,
                    'total_pengeluaran' => 0,
                    'saldo_akhir' => 0
                );
            }

            $groups[$periode]['items'][] = $tx;
            $groups[$periode]['total_pemasukan'] += $tx->pemasukan;
            $groups[$periode]['total_pengeluaran'] += $tx->pengeluaran;
            $groups[$periode]['saldo_akhir'] = $tx->saldo_berjalan;

            $grand_pemasukan += $tx->pemasukan;
            $grand_pengeluaran += $tx->pengeluaran;
        }

        // Tentukan saldo akhir yang akurat (jika ada filter, ambil saldo berjalan transaksi terakhir yang difilter)
        $grand_saldo_akhir = $saldo_awal_global;
        if (!empty($groups)) {
            $last_group = end($groups);
            $grand_saldo_akhir = $last_group['saldo_akhir'];
        } elseif (empty($bulan_periode) && empty($keyword) && empty($id_kategori)) {
            $grand_saldo_akhir = $running_saldo;
        }

        return array(
            'saldo_awal' => $saldo_awal_global,
            'groups' => $groups,
            'grand_pemasukan' => $grand_pemasukan,
            'grand_pengeluaran' => $grand_pengeluaran,
            'grand_saldo_akhir' => $grand_saldo_akhir,
            'total_items' => count($processed_all)
        );
    }

    public function get_ringkasan_dashboard() {
        $saldo_awal = $this->M_pengaturan->get_saldo_awal();

        // Total Pemasukan
        $this->db->select_sum('nominal', 'total_pemasukan');
        $this->db->where('jenis', 'pemasukan');
        $row_in = $this->db->get('tb_transaksi')->row();
        $total_pemasukan = (float) ($row_in->total_pemasukan ?? 0);

        // Total Pengeluaran
        $this->db->select_sum('nominal', 'total_pengeluaran');
        $this->db->where('jenis', 'pengeluaran');
        $row_out = $this->db->get('tb_transaksi')->row();
        $total_pengeluaran = (float) ($row_out->total_pengeluaran ?? 0);

        $saldo_sekarang = $saldo_awal + $total_pemasukan - $total_pengeluaran;

        // Bulan Ini
        $current_month = date('m');
        $current_year = date('Y');

        $this->db->select_sum('nominal', 'pemasukan_bulan_ini');
        $this->db->where('jenis', 'pemasukan');
        $this->db->where('MONTH(tanggal)', $current_month);
        $this->db->where('YEAR(tanggal)', $current_year);
        $row_in_cur = $this->db->get('tb_transaksi')->row();
        $pemasukan_bulan_ini = (float) ($row_in_cur->pemasukan_bulan_ini ?? 0);

        $this->db->select_sum('nominal', 'pengeluaran_bulan_ini');
        $this->db->where('jenis', 'pengeluaran');
        $this->db->where('MONTH(tanggal)', $current_month);
        $this->db->where('YEAR(tanggal)', $current_year);
        $row_out_cur = $this->db->get('tb_transaksi')->row();
        $pengeluaran_bulan_ini = (float) ($row_out_cur->pengeluaran_bulan_ini ?? 0);

        // Total Transaksi
        $total_transaksi = $this->db->count_all('tb_transaksi');

        // Pengeluaran per Kategori
        $this->db->select('k.nama_kategori, k.warna_badge, SUM(t.nominal) as total_nominal');
        $this->db->from('tb_transaksi t');
        $this->db->join('tb_kategori k', 't.id_kategori = k.id_kategori', 'left');
        $this->db->where('t.jenis', 'pengeluaran');
        $this->db->group_by('t.id_kategori');
        $this->db->order_by('total_nominal', 'DESC');
        $kategori_pengeluaran = $this->db->get()->result();

        return array(
            'saldo_awal' => $saldo_awal,
            'total_pemasukan' => $total_pemasukan,
            'total_pengeluaran' => $total_pengeluaran,
            'saldo_sekarang' => $saldo_sekarang,
            'pemasukan_bulan_ini' => $pemasukan_bulan_ini,
            'pengeluaran_bulan_ini' => $pengeluaran_bulan_ini,
            'total_transaksi' => $total_transaksi,
            'kategori_pengeluaran' => $kategori_pengeluaran
        );
    }

    public function get_data_chart() {
        // Ambil data per bulan_periode urut berdasarkan tanggal
        $this->db->select("bulan_periode, 
            SUM(CASE WHEN jenis = 'pemasukan' THEN nominal ELSE 0 END) as pemasukan,
            SUM(CASE WHEN jenis = 'pengeluaran' THEN nominal ELSE 0 END) as pengeluaran,
            MIN(tanggal) as min_tgl");
        $this->db->group_by('bulan_periode');
        $this->db->order_by('min_tgl', 'ASC');
        $records = $this->db->get('tb_transaksi')->result();

        $labels = array();
        $pemasukan_data = array();
        $pengeluaran_data = array();

        foreach ($records as $r) {
            $labels[] = $r->bulan_periode;
            $pemasukan_data[] = (float) $r->pemasukan;
            $pengeluaran_data[] = (float) $r->pengeluaran;
        }

        return array(
            'labels' => $labels,
            'pemasukan' => $pemasukan_data,
            'pengeluaran' => $pengeluaran_data
        );
    }
}
