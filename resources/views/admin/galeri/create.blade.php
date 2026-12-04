@extends('layouts.admin')

@section('title', 'Tambah Foto Galeri')

@section('content')
<h1 class="h3 mb-3">Tambah Foto Galeri</h1>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="judul" class="form-label">Judul Foto</label>
                <input type="text" id="judul" name="judul" value="{{ old('judul') }}"
                    class="form-control @error('judul') is-invalid @enderror">
                @error('judul')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi <small class="text-secondary">(opsional)</small></label>
                <textarea id="deskripsi" name="deskripsi" rows="3"
                    class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="gambar" class="form-label">File Gambar</label>
                <input type="file" id="gambar" name="gambar" accept="image/*"
                    class="form-control @error('gambar') is-invalid @enderror">
                @error('gambar')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-pdam"><i class="bi bi-save"></i> Simpan</button>
                <a href="{{ route('admin.galeri.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
