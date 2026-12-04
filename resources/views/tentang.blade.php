@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<section class="container py-5">
    <h1 class="section-title mb-4">Tentang Kami</h1>
    @if ($profil)
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <p>{!! nl2br(e($profil->tentang)) !!}</p>
            </div>
            <div class="col-lg-6">
                <img src="{{ asset($profil->logo ?: 'images/hero.svg') }}" alt="Tentang {{ $profil->nama_perusahaan }}" class="img-fluid rounded-4 shadow">
            </div>
        </div>

        <div class="row g-4 mt-4">
            <div class="col-md-6">
                <div class="card card-layanan h-100 p-4">
                    <div class="icon-box mb-3"><i class="bi bi-eye-fill"></i></div>
                    <h4>Visi</h4>
                    <p class="mb-0 text-secondary">{{ $profil->visi }}</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card card-layanan h-100 p-4">
                    <div class="icon-box mb-3"><i class="bi bi-bullseye"></i></div>
                    <h4>Misi</h4>
                    <ul class="mb-0 text-secondary">
                        @foreach (explode("\n", $profil->misi) as $misi)
                            @if (trim($misi))
                                <li>{{ trim($misi) }}</li>
                            @endif
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-info">Profil perusahaan belum diatur.</div>
    @endif
</section>
@endsection
