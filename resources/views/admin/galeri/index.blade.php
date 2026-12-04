@extends('layouts.admin')

@section('title', 'Galeri')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Galeri</h1>
    <a href="{{ route('admin.galeri.create') }}" class="btn btn-pdam">
        <i class="bi bi-plus-lg"></i> Tambah Foto
    </a>
</div>

<div class="row g-3">
    @forelse ($galeris as $item)
        <div class="col-sm-6 col-lg-4 col-xl-3">
            <div class="card h-100 border-0 shadow-sm">
                <img src="{{ asset($item->gambar) }}" alt="{{ $item->judul }}" class="card-img-top" style="aspect-ratio: 3/2; object-fit: cover;">
                <div class="card-body">
                    <h6 class="mb-1">{{ $item->judul }}</h6>
                    @if ($item->deskripsi)
                        <small class="text-secondary">{{ $item->deskripsi }}</small>
                    @endif
                </div>
                <div class="card-footer bg-white border-0 d-flex gap-2">
                    <a href="{{ route('admin.galeri.edit', $item->id) }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <form action="{{ route('admin.galeri.destroy', $item->id) }}" method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info">Belum ada foto di galeri.</div>
        </div>
    @endforelse
</div>

<div class="mt-3">
    {{ $galeris->links() }}
</div>
@endsection
