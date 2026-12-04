@extends('layouts.admin')

@section('title', 'Edit Layanan')

@section('content')
<h1 class="h3 mb-3">Edit Layanan</h1>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('admin.layanan.update', $layanan->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nama_layanan" class="form-label">Nama Layanan</label>
                    <input type="text" id="nama_layanan" name="nama_layanan"
                        value="{{ old('nama_layanan', $layanan->nama_layanan) }}"
                        class="form-control @error('nama_layanan') is-invalid @enderror">
                    @error('nama_layanan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="kategori" class="form-label">Kategori</label>
                    <input type="text" id="kategori" name="kategori"
                        value="{{ old('kategori', $layanan->kategori) }}"
                        class="form-control @error('kategori') is-invalid @enderror">
                    @error('kategori')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="4"
                        class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $layanan->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="tarif" class="form-label">Tarif (Rp)</label>
                    <input type="number" min="0" id="tarif" name="tarif"
                        value="{{ old('tarif', $layanan->tarif) }}"
                        class="form-control @error('tarif') is-invalid @enderror">
                    @error('tarif')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="estimasi_waktu" class="form-label">Estimasi Waktu</label>
                    <input type="text" id="estimasi_waktu" name="estimasi_waktu"
                        value="{{ old('estimasi_waktu', $layanan->estimasi_waktu) }}"
                        class="form-control @error('estimasi_waktu') is-invalid @enderror">
                    @error('estimasi_waktu')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                        <option value="aktif" {{ old('status', $layanan->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status', $layanan->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="gambar" class="form-label">Gambar Layanan <small class="text-secondary">(kosongkan jika tidak diganti)</small></label>
                    <input type="file" id="gambar" name="gambar" accept="image/*"
                        class="form-control @error('gambar') is-invalid @enderror">
                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    @if ($layanan->gambar)
                        <img src="{{ asset($layanan->gambar) }}" alt="{{ $layanan->nama_layanan }}" height="90" class="mt-2 rounded">
                    @endif
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-pdam"><i class="bi bi-save"></i> Update</button>
                <a href="{{ route('admin.layanan.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
