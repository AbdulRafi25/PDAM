@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="badge badge-kategori mb-3 px-3 py-2">Perusahaan Daerah Air Minum</span>
                <h1 class="display-5">Air Bersih, Layanan Prima untuk Masyarakat</h1>
                <p class="lead text-secondary my-4">
                     berkomitmen menyediakan air bersih yang aman, lancar, dan terjangkau
                    bagi pelanggan setiap hari.
                </p>
                <a href="{{ route('layanan.index') }}" class="btn btn-pdam btn-lg me-2">Lihat Layanan</a>
                <a href="{{ route('kontak') }}" class="btn btn-outline-primary btn-lg">Hubungi Kami</a>
            </div>
            <div class="col-lg-6 text-center">
                <img src="{{ asset('images/hero.svg') }}" alt="Ilustrasi air bersih" class="img-fluid rounded-4 shadow">
            </div>
        </div>
    </div>
</section>

<section class="container py-5">
    <div class="row g-4 text-center">
        <div class="col-md-4"><div class="stat"><div class="fs-1 fw-bold">24 Jam</div>Layanan pengaduan</div></div>
        <div class="col-md-4"><div class="stat"><div class="fs-1 fw-bold">{{ \App\Models\Layanan::where('status','aktif')->count() }}</div>Jenis layanan aktif</div></div>
        <div class="col-md-4"><div class="stat"><div class="fs-1 fw-bold">100%</div>Komitmen kualitas air</div></div>
    </div>
</section>

<section class="container py-4">
    <h2 class="section-title mb-4">Layanan Unggulan</h2>
    <div class="row g-4">
        @foreach ($unggulan as $item)
            <div class="col-md-6 col-lg-4">
                <div class="card card-layanan h-100">
                    <img src="{{ asset($item->gambar) }}" alt="{{ $item->nama_layanan }}">
                    <div class="card-body">
                        <span class="badge badge-kategori mb-2">{{ $item->kategori }}</span>
                        <h5 class="card-title">{{ $item->nama_layanan }}</h5>
                        <p class="card-text text-secondary">{{ \Illuminate\Support\Str::limit($item->deskripsi, 90) }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="text-center mt-4">
        <a href="{{ route('layanan.index') }}" class="btn btn-pdam">Semua Layanan <i class="bi bi-arrow-right"></i></a>
    </div>
</section>
@endsection
