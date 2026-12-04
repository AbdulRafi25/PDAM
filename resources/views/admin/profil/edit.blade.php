@extends('layouts.admin')

@section('title', 'Profil Perusahaan')

@section('content')
<h1 class="h3 mb-3">Profil Perusahaan</h1>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('admin.profil.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nama_perusahaan" class="form-label">Nama Perusahaan</label>
                    <input type="text" id="nama_perusahaan" name="nama_perusahaan"
                        value="{{ old('nama_perusahaan', $profil->nama_perusahaan) }}"
                        class="form-control @error('nama_perusahaan') is-invalid @enderror">
                    @error('nama_perusahaan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email"
                        value="{{ old('email', $profil->email) }}"
                        class="form-control @error('email') is-invalid @enderror">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="telepon" class="form-label">Telepon</label>
                    <input type="text" id="telepon" name="telepon"
                        value="{{ old('telepon', $profil->telepon) }}"
                        class="form-control @error('telepon') is-invalid @enderror">
                    @error('telepon')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="jam_layanan" class="form-label">Jam Layanan</label>
                    <input type="text" id="jam_layanan" name="jam_layanan"
                        value="{{ old('jam_layanan', $profil->jam_layanan) }}"
                        class="form-control @error('jam_layanan') is-invalid @enderror">
                    @error('jam_layanan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="alamat" class="form-label">Alamat</label>
                    <input type="text" id="alamat" name="alamat"
                        value="{{ old('alamat', $profil->alamat) }}"
                        class="form-control @error('alamat') is-invalid @enderror">
                    @error('alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="tentang" class="form-label">Tentang Perusahaan</label>
                    <textarea id="tentang" name="tentang" rows="4"
                        class="form-control @error('tentang') is-invalid @enderror">{{ old('tentang', $profil->tentang) }}</textarea>
                    @error('tentang')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="visi" class="form-label">Visi</label>
                    <textarea id="visi" name="visi" rows="2"
                        class="form-control @error('visi') is-invalid @enderror">{{ old('visi', $profil->visi) }}</textarea>
                    @error('visi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="misi" class="form-label">Misi <small class="text-secondary">(tulis satu poin per baris)</small></label>
                    <textarea id="misi" name="misi" rows="4"
                        class="form-control @error('misi') is-invalid @enderror">{{ old('misi', $profil->misi) }}</textarea>
                    @error('misi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="logo" class="form-label">Logo / Gambar Profil <small class="text-secondary">(opsional)</small></label>
                    <input type="file" id="logo" name="logo" accept="image/*"
                        class="form-control @error('logo') is-invalid @enderror">
                    @error('logo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    @if ($profil->logo)
                        <img src="{{ asset($profil->logo) }}" alt="Logo" height="90" class="mt-2 rounded">
                    @endif
                </div>
            </div>

            <button type="submit" class="btn btn-pdam mt-4">
                <i class="bi bi-save"></i> Simpan Perubahan
            </button>
        </form>
    </div>
</div>
@endsection
