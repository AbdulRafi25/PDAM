<?php

namespace Database\Seeders;

use App\Models\Layanan;
use Illuminate\Database\Seeder;

class LayananSeeder extends Seeder
{
    
    public function run(): void
    {
        $data = [
            ['Pemasangan Sambungan Baru', 'Pelanggan', 'Pemasangan sambungan air bersih baru untuk rumah tangga, lengkap dengan survei lokasi, pemasangan pipa, dan meter air.', 1500000, '7 - 14 hari kerja', 'images/layanan/sambungan-baru.svg'],
            ['Pembayaran Rekening Air', 'Pelanggan', 'Pembayaran tagihan bulanan melalui loket, bank mitra, dan kanal pembayaran digital agar lebih praktis.', 0, 'Langsung', 'images/layanan/pembayaran-rekening.svg'],
            ['Pengaduan Gangguan Air', 'Pengaduan', 'Laporan air mati, air keruh, atau tekanan kecil. Tim teknis menindaklanjuti sesuai prioritas wilayah.', 0, '1 x 24 jam', 'images/layanan/pengaduan-gangguan.svg'],
            ['Perbaikan Pipa Bocor', 'Teknis', 'Penanganan kebocoran pipa distribusi maupun sambungan rumah oleh petugas lapangan berpengalaman.', 0, '1 - 2 hari kerja', 'images/layanan/perbaikan-pipa.svg'],
            ['Penggantian Meter Air', 'Teknis', 'Penggantian meter air yang rusak atau buram agar pencatatan pemakaian tetap akurat.', 0, '3 - 5 hari kerja', 'images/layanan/ganti-meter.svg'],
            ['Layanan Tangki Air Bersih', 'Darurat', 'Pengiriman air bersih menggunakan mobil tangki untuk wilayah terdampak gangguan atau kebutuhan acara.', 350000, 'Hari yang sama', 'images/layanan/tangki-air.svg'],
            ['Uji Kualitas Air', 'Laboratorium', 'Pemeriksaan parameter fisik, kimia, dan bakteriologis air untuk memastikan memenuhi standar air minum.', 400000, '3 - 7 hari kerja', 'images/layanan/uji-kualitas.svg'],
            ['Penyambungan Kembali', 'Pelanggan', 'Pengaktifan kembali sambungan yang sempat ditutup sementara setelah tagihan dan biaya administrasi dilunasi.', 100000, '1 hari kerja', 'images/layanan/sambung-kembali.svg'],
            ['Balik Nama Pelanggan', 'Administrasi', 'Perubahan nama pelanggan pada rekening air karena pindah kepemilikan atau pewarisan bangunan.', 50000, '2 - 3 hari kerja', 'images/layanan/balik-nama.svg'],
           
        ];

        foreach ($data as [$nama, $kategori, $deskripsi, $tarif, $estimasi, $gambar]) {
            Layanan::updateOrCreate(
                ['nama_layanan' => $nama],
                [
                    'kategori' => $kategori,
                    'deskripsi' => $deskripsi,
                    'tarif' => $tarif,
                    'estimasi_waktu' => $estimasi,
                    'gambar' => $gambar,
                    'status' => 'aktif',
                ]
            );
        }
    }
}
