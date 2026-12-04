@extends('layouts.admin')

@section('title', 'Tambah Layanan')

@section('content')
<h1 class="h3 mb-3">Tambah Layanan</h1>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('admin.layanan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nama_layanan" class="form-label">Nama Layanan</label>
                    <input type="text" id="nama_layanan" name="nama_layanan" value="{{ old('nama_layanan') }}"
                        class="form-control @error('nama_layanan') is-invalid @enderror">
                    @error('nama_layanan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="kategori" class="form-label">Kategori</label>
                    <input type="text" id="kategori" name="kategori" value="{{ old('kategori') }}"
                        placeholder="Contoh: Pelanggan, Teknis, Pengaduan"
                        class="form-control @error('kategori') is-invalid @enderror">
                    @error('kategori')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="4"
                        class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="tarif" class="form-label">Tarif (Rp)</label>
                    <input type="number" min="0" id="tarif" name="tarif" value="{{ old('tarif', 0) }}"
                        class="form-control @error('tarif') is-invalid @enderror">
                    @error('tarif')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="estimasi_waktu" class="form-label">Estimasi Waktu</label>
                    <input type="text" id="estimasi_waktu" name="estimasi_waktu" value="{{ old('estimasi_waktu') }}"
                        placeholder="Contoh: 3 - 5 hari kerja"
                        class="form-control @error('estimasi_waktu') is-invalid @enderror">
                    @error('estimasi_waktu')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                        <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="gambar" class="form-label">Gambar Layanan</label>
                    <input type="file" id="gambar" name="gambar" accept="image/*"
                        class="form-control @error('gambar') is-invalid @enderror">
                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-pdam"><i class="bi bi-save"></i> Simpan</button>
                <a href="{{ route('admin.layanan.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
