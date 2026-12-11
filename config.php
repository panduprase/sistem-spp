<?php
// Konfigurasi koneksi database - sesuaikan dengan MySQL/XAMPP Anda
const DB_HOST = 'localhost';
const DB_NAME = 'db_spp';
const DB_USER = 'root';
const DB_PASS = '';
const APP_NAME = 'SIM Pembayaran SPP';
const NAMA_SEKOLAH = 'SMK Teratai Putih Global 4 Bekasi';   // tampil di kwitansi
const BULAN_AJARAN = [7, 8, 9, 10, 11, 12, 1, 2, 3, 4, 5, 6];  // Juli - Juni
const NAMA_BULAN = [1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'];
function tahun_ajaran_sekarang() { $y = (int)date('Y'); return ((int)date('n') >= 7) ? $y . '/' . ($y + 1) : ($y - 1) . '/' . $y; }
date_default_timezone_set('Asia/Jakarta');
$MENU = ['Utama' => ['index.php' => 'Dashboard'], 'Transaksi' => ['bayar.php' => 'Pembayaran SPP', 'riwayat.php' => 'Riwayat Pembayaran', 'tunggakan.php' => 'Tunggakan', 'laporan.php' => 'Laporan'], 'Master Data' => ['siswa.php' => 'Siswa', 'kelas.php' => 'Kelas & Tarif SPP']];
