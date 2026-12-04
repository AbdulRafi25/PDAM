@extends('layouts.app')

@section('title', 'Berita')

@section('content')
<section class="hero py-5">
    <div class="container">
        <h1 class="section-title">Berita &amp; Artikel</h1>
        <p class="text-secondary mb-0">Informasi dan kabar terbaru dari PDAM.</p>
    </div>
</section>

<section class="container py-5">
    <div class="row g-4">
        @forelse ($artikels as $item)
            <div class="col-md-6 col-lg-4">
                <div class="card card-layanan h-100">
                    <img src="{{ asset($item->gambar ?: 'images/hero.svg') }}" alt="{{ $item->judul }}">
                    <div class="card-body d-flex flex-column">
                        <small class="text-secondary mb-1">{{ $item->created_at->translatedFormat('d F Y') }}</small>
                        <h5 class="card-title">{{ $item->judul }}</h5>
                        <p class="card-text text-secondary">{{ \Illuminate\Support\Str::limit(strip_tags($item->isi), 110) }}</p>
                        <a href="{{ route('berita.show', $item->slug) }}" class="btn btn-sm btn-pdam align-self-start mt-auto">Baca selengkapnya</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><div class="alert alert-info">Belum ada berita.</div></div>
        @endforelse
    </div>
    <div class="mt-4">{{ $artikels->links() }}</div>
</section>
@endsection
