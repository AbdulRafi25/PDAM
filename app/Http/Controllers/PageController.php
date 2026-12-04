<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\Galeri;
use App\Models\Layanan;
use App\Models\ProfilPerusahaan;

class PageController extends Controller
{
    public function beranda()
    {
        $unggulan = Layanan::where('status', 'aktif')->orderBy('id')->take(3)->get();

        return view('beranda', compact('unggulan'));
    }

    public function tentang()
    {
        $profil = ProfilPerusahaan::first();

        return view('tentang', compact('profil'));
    }

    public function berita()
    {
        $artikels = Artikel::where('status', 'terbit')->latest()->paginate(6);

        return view('berita.index', compact('artikels'));
    }

    public function beritaShow($slug)
    {
        $artikel = Artikel::where('slug', $slug)
            ->where('status', 'terbit')
            ->firstOrFail();

        return view('berita.show', compact('artikel'));
    }

    public function galeri()
    {
        $galeris = Galeri::latest()->paginate(12);

        return view('galeri.index', compact('galeris'));
    }

    public function kontak()
    {
        $profil = ProfilPerusahaan::first();

        return view('kontak', compact('profil'));
    }
}
