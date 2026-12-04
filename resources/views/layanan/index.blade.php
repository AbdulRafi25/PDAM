@extends('layouts.app')

@section('title', 'Layanan')

@section('content')
<section class="hero py-5">
    <div class="container">
        <h1 class="section-title">Layanan PDAM</h1>
        <p class="text-secondary mb-0">Daftar layanan yang tersedia untuk pelanggan beserta tarif dan estimasi waktu pengerjaan.</p>
    </div>
</section>

<section class="container py-5">
    <form action="{{ route('layanan.index') }}" method="GET" class="mb-4">
        @if ($kategori)
            <input type="hidden" name="kategori" value="{{ $kategori }}">
        @endif
        <div class="input-group">
            <input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Cari layanan...">
            <button class="btn btn-pdam" type="submit"><i class="bi bi-search"></i> Cari</button>
            @if ($search)
                <a href="{{ route('layanan.index', ['kategori' => $kategori]) }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>

    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('layanan.index', ['search' => $search]) }}" class="btn btn-sm {{ !$kategori ? 'btn-pdam' : 'btn-outline-primary' }}">Semua</a>
        @foreach ($daftarKategori as $kat)
            <a href="{{ route('layanan.index', ['kategori' => $kat, 'search' => $search]) }}"
                class="btn btn-sm {{ $kategori == $kat ? 'btn-pdam' : 'btn-outline-primary' }}">{{ $kat }}</a>
        @endforeach
    </div>

    <div class="row g-4">
        @forelse ($layanans as $item)
            <div class="col-md-6 col-lg-4">
                <div class="card card-layanan h-100">
                    <img src="{{ asset($item->gambar) }}" alt="{{ $item->nama_layanan }}">
                    <div class="card-body d-flex flex-column">
                        <span class="badge badge-kategori align-self-start mb-2">{{ $item->kategori }}</span>
                        <h5 class="card-title">{{ $item->nama_layanan }}</h5>
                        <p class="card-text text-secondary">{{ $item->deskripsi }}</p>
                        <ul class="list-unstyled mt-auto mb-0 small">
                            <li class="tarif"><i class="bi bi-cash-coin"></i> {{ $item->tarif_rupiah }}</li>
                            <li><i class="bi bi-clock"></i> {{ $item->estimasi_waktu }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">
                    @if ($search)
                        Tidak ada layanan yang cocok dengan "<strong>{{ $search }}</strong>".
                    @else
                        Belum ada data layanan.
                    @endif
                </div>
            </div>
        @endforelse
    </div>
</section>
@endsection
