@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<h1 class="h3 mb-1">Dashboard</h1>
<p class="text-secondary mb-4">Selamat datang, <strong>{{ session('admin_name') }}</strong>.</p>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat h-100">
            <div class="fs-2 fw-bold">{{ $totalLayanan }}</div>
            <div>Layanan <small>({{ $layananAktif }} aktif)</small></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat h-100">
            <div class="fs-2 fw-bold">{{ $totalArtikel }}</div>
            <div>Artikel <small>({{ $artikelTerbit }} terbit)</small></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat h-100">
            <div class="fs-2 fw-bold">{{ $totalGaleri }}</div>
            <div>Foto Galeri</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat h-100">
            <div class="fs-2 fw-bold">{{ $totalAdmin }}</div>
            <div>Admin</div>
        </div>
    </div>
</div>

<h2 class="h5 mb-3">Menu Pengelolaan</h2>
<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3">
        <a href="{{ route('admin.profil.edit') }}" class="text-decoration-none">
            <div class="card card-layanan h-100 p-3">
                <div class="icon-box mb-2"><i class="bi bi-building"></i></div>
                <h6 class="mb-1 text-dark">Profil Perusahaan</h6>
                <small class="text-secondary">Edit profil, visi, misi, dan kontak</small>
            </div>
        </a>
    </div>
    <div class="col-md-6 col-xl-3">
        <a href="{{ route('admin.layanan.index') }}" class="text-decoration-none">
            <div class="card card-layanan h-100 p-3">
                <div class="icon-box mb-2"><i class="bi bi-droplet"></i></div>
                <h6 class="mb-1 text-dark">Layanan</h6>
                <small class="text-secondary">Kelola daftar layanan PDAM</small>
            </div>
        </a>
    </div>
    <div class="col-md-6 col-xl-3">
        <a href="{{ route('admin.artikel.index') }}" class="text-decoration-none">
            <div class="card card-layanan h-100 p-3">
                <div class="icon-box mb-2"><i class="bi bi-newspaper"></i></div>
                <h6 class="mb-1 text-dark">Artikel / Berita</h6>
                <small class="text-secondary">Tambah dan ubah berita terbaru</small>
            </div>
        </a>
    </div>
    <div class="col-md-6 col-xl-3">
        <a href="{{ route('admin.galeri.index') }}" class="text-decoration-none">
            <div class="card card-layanan h-100 p-3">
                <div class="icon-box mb-2"><i class="bi bi-images"></i></div>
                <h6 class="mb-1 text-dark">Galeri</h6>
                <small class="text-secondary">Upload foto dokumentasi kegiatan</small>
            </div>
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <strong>Artikel Terbaru</strong>
        <a href="{{ route('admin.laporan.layanan') }}" target="_blank" class="btn btn-sm btn-pdam">
            <i class="bi bi-file-earmark-pdf"></i> Cetak Laporan Layanan
        </a>
    </div>
    <ul class="list-group list-group-flush">
        @forelse ($artikelTerbaru as $artikel)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <span>{{ $artikel->judul }}</span>
                <span class="badge {{ $artikel->status == 'terbit' ? 'bg-success' : 'bg-secondary' }}">
                    {{ $artikel->status }}
                </span>
            </li>
        @empty
            <li class="list-group-item text-secondary">Belum ada artikel.</li>
        @endforelse
    </ul>
</div>
@endsection
