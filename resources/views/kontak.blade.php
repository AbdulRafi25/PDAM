@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
<section class="container py-5">
    <h1 class="section-title mb-4">Kontak Kami</h1>
    @if ($profil)
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card card-layanan h-100 p-4 text-center">
                    <div class="icon-box mx-auto mb-3"><i class="bi bi-geo-alt-fill"></i></div>
                    <h5>Alamat</h5>
                    <p class="text-secondary mb-0">{{ $profil->alamat }}</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-layanan h-100 p-4 text-center">
                    <div class="icon-box mx-auto mb-3"><i class="bi bi-telephone-fill"></i></div>
                    <h5>Telepon</h5>
                    <p class="text-secondary mb-0">{{ $profil->telepon }}</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-layanan h-100 p-4 text-center">
                    <div class="icon-box mx-auto mb-3"><i class="bi bi-envelope-fill"></i></div>
                    <h5>Email</h5>
                    <p class="text-secondary mb-0">{{ $profil->email }}</p>
                </div>
            </div>
        </div>
        <div class="alert alert-light border mt-4 mb-0">
            <i class="bi bi-clock"></i> Jam layanan: {{ $profil->jam_layanan }}
        </div>
    @else
        <div class="alert alert-info">Informasi kontak belum diatur.</div>
    @endif
</section>
@endsection
