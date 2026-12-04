<?php

namespace Database\Seeders;

use App\Models\Artikel;
use App\Models\Galeri;
use App\Models\ProfilPerusahaan;
use Illuminate\Database\Seeder;

class KontenSeeder extends Seeder
{
    public function run(): void
    {
        if (ProfilPerusahaan::count() == 0) {
            ProfilPerusahaan::create([
                'nama_perusahaan' => 'PDAM Sinarmas',
                'tentang' => 'PDAM Sinarmas adalah perusahaan penyedia dan pendistribusian air bersih kepada masyarakat. Kami berkomitmen menjaga kualitas, kontinuitas, dan kemudahan layanan bagi seluruh pelanggan.',
                'visi' => 'Menjadi penyedia air bersih terpercaya yang melayani seluruh lapisan masyarakat dengan prima.',
                'misi' => "Menyediakan air bersih yang memenuhi standar kualitas.\nMemperluas jangkauan dan menjaga kontinuitas pasokan air.\nMemberikan pelayanan pelanggan yang cepat dan transparan.",
                'alamat' => 'Jl. Boulevard Barat, West BSD, Sampora, Kec. Cisauk, Tangerang, Banten 15345',
                'telepon' => '1500765',
                'email' => 'customer.care@sinarmasland.com',
                'jam_layanan' => 'Senin - Jumat 08.00 - 16.00. Pengaduan gangguan air diterima 24 jam.',
            ]);
        }

        $artikels = [
            [
                'slug' => 'jadwal-pemeliharaan-jaringan-pipa-distribusi',
                'judul' => 'Jadwal Pemeliharaan Rutin Jaringan Pipa Distribusi',
                'isi' => "Dalam rangka menjaga kelancaran distribusi air bersih, tim teknis PDAM akan melakukan pemeliharaan rutin pada pipa distribusi utama.\n\nPelanggan diimbau menampung air secukupnya sebelum pekerjaan berlangsung. Mohon maaf atas ketidaknyamanan yang ditimbulkan.",
                'gambar' => 'images/layanan/perbaikan-pipa.svg',
                'status' => 'terbit',
            ],
            [
                'slug' => 'tips-menghemat-air-bersih-di-rumah',
                'judul' => 'Tips Sederhana Menghemat Air Bersih di Rumah Tangga',
                'isi' => "Menghemat air tidak hanya membantu menjaga lingkungan, tetapi juga menekan biaya tagihan bulanan.\n\nPastikan keran selalu tertutup rapat setelah digunakan, periksa secara berkala apakah ada pipa bocor, dan gunakan air secukupnya saat mencuci kendaraan atau menyiram tanaman.",
                'gambar' => 'images/layanan/edukasi-air.svg',
                'status' => 'terbit',
            ],
            [
                'slug' => 'kemudahan-pembayaran-rekening-air-bulanan',
                'judul' => 'Kemudahan Pembayaran Rekening Air Tepat Waktu',
                'isi' => "Kini pelanggan dapat membayar rekening air bulanan melalui loket kantor pelayanan, transfer bank mitra, maupun kanal pembayaran digital.\n\nPembayaran sebelum tanggal jatuh tempo membantu menghindari denda keterlambatan dan menjaga kelancaran sambungan air Anda.",
                'gambar' => 'images/layanan/pembayaran-rekening.svg',
                'status' => 'terbit',
            ],
        ];

        foreach ($artikels as $item) {
            Artikel::updateOrCreate(['slug' => $item['slug']], $item);
        }

        $galeris = [
            [
                'judul' => 'Pemeriksaan Kualitas Air Laboratorium',
                'deskripsi' => 'Uji sampel air secara berkala untuk memastikan standar kualitas air bersih tetap terjaga.',
                'gambar' => 'images/layanan/uji-kualitas.svg',
            ],
            [
                'judul' => 'Pemeliharaan Pipa Distribusi',
                'deskripsi' => 'Petugas lapangan melakukan pengecekan dan perbaikan pipa di wilayah layanan.',
                'gambar' => 'images/layanan/perbaikan-pipa.svg',
            ],
            [
                'judul' => 'Layanan Mobil Tangki Air Bersih',
                'deskripsi' => 'Distribusi air bersih cepat tanggap untuk kebutuhan darurat pelanggan.',
                'gambar' => 'images/layanan/tangki-air.svg',
            ],
        ];

        foreach ($galeris as $foto) {
            Galeri::firstOrCreate(['judul' => $foto['judul']], $foto);
        }
    }
}
