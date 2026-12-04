@extends('layouts.admin')

@section('title', 'Data Layanan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Data Layanan</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.laporan.layanan') }}" target="_blank" class="btn btn-outline-danger">
            <i class="bi bi-file-earmark-pdf"></i> Cetak PDF
        </a>
        <a href="{{ route('admin.layanan.create') }}" class="btn btn-pdam">
            <i class="bi bi-plus-lg"></i> Tambah Layanan
        </a>
    </div>
</div>

<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Cari nama atau kategori layanan...">
        <button class="btn btn-pdam" type="submit"><i class="bi bi-search"></i></button>
    </div>
</form>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Nama Layanan</th>
                    <th>Kategori</th>
                    <th>Tarif</th>
                    <th>Estimasi</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($layanans as $item)
                    <tr>
                        <td>{{ $layanans->firstItem() + $loop->index }}</td>
                        <td>
                            <img src="{{ asset($item->gambar) }}" alt="{{ $item->nama_layanan }}" width="64" class="rounded">
                        </td>
                        <td>{{ $item->nama_layanan }}</td>
                        <td>{{ $item->kategori }}</td>
                        <td>{{ $item->tarif_rupiah }}</td>
                        <td>{{ $item->estimasi_waktu }}</td>
                        <td>
                            <span class="badge {{ $item->status == 'aktif' ? 'bg-success' : 'bg-secondary' }}">
                                {{ $item->status }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.layanan.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.layanan.destroy', $item->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-secondary py-4">Belum ada data layanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $layanans->links() }}
</div>
@endsection
