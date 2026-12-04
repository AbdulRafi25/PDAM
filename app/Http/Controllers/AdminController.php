<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Artikel;
use App\Models\Galeri;
use App\Models\Layanan;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalLayanan = Layanan::count();
        $layananAktif = Layanan::where('status', 'aktif')->count();
        $totalArtikel = Artikel::count();
        $artikelTerbit = Artikel::where('status', 'terbit')->count();
        $totalGaleri = Galeri::count();
        $totalAdmin = Admin::count();
        $artikelTerbaru = Artikel::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalLayanan',
            'layananAktif',
            'totalArtikel',
            'artikelTerbit',
            'totalGaleri',
            'totalAdmin',
            'artikelTerbaru'
        ));
    }
}
