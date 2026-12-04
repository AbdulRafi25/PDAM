@extends('layouts.admin')

@section('title', 'Artikel / Berita')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Artikel / Berita</h1>
    <a href="{{ route('admin.artikel.create') }}" class="btn btn-pdam">
        <i class="bi bi-plus-lg"></i> Tambah Artikel
    </a>
</div>

<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Cari judul artikel...">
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
                    <th>Judul</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($artikels as $item)
                    <tr>
                        <td>{{ $artikels->firstItem() + $loop->index }}</td>
                        <td>
                            @if ($item->gambar)
                                <img src="{{ asset($item->gambar) }}" alt="{{ $item->judul }}" width="64" class="rounded">
                            @else
                                <span class="text-secondary small">-</span>
                            @endif
                        </td>
                        <td>{{ $item->judul }}</td>
                        <td>
                            <span class="badge {{ $item->status == 'terbit' ? 'bg-success' : 'bg-secondary' }}">
                                {{ $item->status }}
                            </span>
                        </td>
                        <td>{{ $item->created_at->format('d/m/Y') }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.artikel.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.artikel.destroy', $item->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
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
                        <td colspan="6" class="text-center text-secondary py-4">Belum ada artikel.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $artikels->links() }}
</div>
@endsection
