<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('format_rupiah')) {
    function format_rupiah($nominal, $prefix = 'Rp ') {
        if ($nominal === null || $nominal === '') {
            return $prefix . '0';
        }
        $val = (float) $nominal;
        // Check if there are decimals
        if (floor($val) == $val) {
            return $prefix . number_format($val, 0, ',', '.');
        } else {
            return $prefix . number_format($val, 2, ',', '.');
        }
    }
}

if (!function_exists('parse_rupiah')) {
    function parse_rupiah($str) {
        if (empty($str)) return 0;
        // Remove 'Rp', dots, spaces
        $cleaned = str_replace(array('Rp', 'rp', 'RP', '.', ' '), '', $str);
        // Replace comma with dot if user typed decimal with comma
        $cleaned = str_replace(',', '.', $cleaned);
        return (float) $cleaned;
    }
}

if (!function_exists('tanggal_indonesia')) {
    function tanggal_indonesia($tanggal, $tampilkan_hari = false) {
        if (empty($tanggal) || $tanggal == '0000-00-00') return '-';
        
        $hari_arr = array(
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu'
        );

        $bulan_arr = array(
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        );

        $timestamp = strtotime($tanggal);
        $tgl = date('d', $timestamp);
        $bln = $bulan_arr[(int) date('m', $timestamp)];
        $thn = date('Y', $timestamp);

        $result = "$tgl $bln $thn";

        if ($tampilkan_hari) {
            $hari = $hari_arr[date('l', $timestamp)];
            $result = "$hari, $result";
        }

        return $result;
    }
}

if (!function_exists('format_periode_bulan')) {
    function format_periode_bulan($tanggal) {
        if (empty($tanggal)) return '';
        $bulan_arr = array(
            1 => 'JANUARI',
            2 => 'FEBRUARI',
            3 => 'MARET',
            4 => 'APRIL',
            5 => 'MEI',
            6 => 'JUNI',
            7 => 'JULI',
            8 => 'AGUSTUS',
            9 => 'SEPTEMBER',
            10 => 'OKTOBER',
            11 => 'NOVEMBER',
            12 => 'DESEMBER'
        );
        $timestamp = strtotime($tanggal);
        $bln = $bulan_arr[(int) date('m', $timestamp)];
        $thn_short = date('y', $timestamp);
        return "$bln '$thn_short";
    }
}
