@extends('layouts.admin')

@section('title', 'Edit Artikel')

@section('content')
<h1 class="h3 mb-3">Edit Artikel</h1>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('admin.artikel.update', $artikel->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-8">
                    <label for="judul" class="form-label">Judul Artikel</label>
                    <input type="text" id="judul" name="judul" value="{{ old('judul', $artikel->judul) }}"
                        class="form-control @error('judul') is-invalid @enderror">
                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                        <option value="terbit" {{ old('status', $artikel->status) == 'terbit' ? 'selected' : '' }}>Terbit</option>
                        <option value="draft" {{ old('status', $artikel->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="isi" class="form-label">Isi Artikel</label>
                    <textarea id="isi" name="isi" rows="8"
                        class="form-control @error('isi') is-invalid @enderror">{{ old('isi', $artikel->isi) }}</textarea>
                    @error('isi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="gambar" class="form-label">Gambar <small class="text-secondary">(kosongkan jika tidak diganti)</small></label>
                    <input type="file" id="gambar" name="gambar" accept="image/*"
                        class="form-control @error('gambar') is-invalid @enderror">
                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    @if ($artikel->gambar)
                        <img src="{{ asset($artikel->gambar) }}" alt="{{ $artikel->judul }}" height="90" class="mt-2 rounded">
                    @endif
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-pdam"><i class="bi bi-save"></i> Update</button>
                <a href="{{ route('admin.artikel.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
