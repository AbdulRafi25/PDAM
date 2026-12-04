@extends('layouts.app')

@section('title', $artikel->judul)

@section('content')
<section class="container py-5" style="max-width: 820px;">
    <a href="{{ route('berita.index') }}" class="text-decoration-none"><i class="bi bi-arrow-left"></i> Kembali ke berita</a>
    <h1 class="section-title mt-3 mb-2">{{ $artikel->judul }}</h1>
    <small class="text-secondary d-block mb-4">{{ $artikel->created_at->translatedFormat('d F Y') }}</small>
    @if ($artikel->gambar)
        <img src="{{ asset($artikel->gambar) }}" alt="{{ $artikel->judul }}" class="img-fluid rounded-4 shadow mb-4">
    @endif
    <div>{!! nl2br(e($artikel->isi)) !!}</div>
</section>
@endsection
