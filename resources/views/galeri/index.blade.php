@extends('layouts.app')

@section('title', 'Galeri')

@section('content')
<section class="hero py-5">
    <div class="container">
        <h1 class="section-title">Galeri</h1>
        <p class="text-secondary mb-0">Dokumentasi kegiatan dan fasilitas PDAM.</p>
    </div>
</section>

<section class="container py-5">
    <div class="row g-4">
        @forelse ($galeris as $item)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card card-layanan h-100">
                    <img src="{{ asset($item->gambar) }}" alt="{{ $item->judul }}">
                    <div class="card-body">
                        <h6 class="card-title mb-1">{{ $item->judul }}</h6>
                        @if ($item->deskripsi)
                            <p class="card-text small text-secondary mb-0">{{ $item->deskripsi }}</p>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><div class="alert alert-info">Belum ada foto galeri.</div></div>
        @endforelse
    </div>
    <div class="mt-4">{{ $galeris->links() }}</div>
</section>
@endsection
