<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') | Admin PDAM</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark navbar-pdam sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-droplet-fill text-info"></i> Admin PDAM
            </a>
            <div class="d-flex align-items-center gap-3 text-white">
                <a href="{{ route('beranda') }}" class="text-white text-decoration-none small" target="_blank">
                    <i class="bi bi-box-arrow-up-right"></i> Lihat Website
                </a>
                <span class="small">
                    <i class="bi bi-person-circle"></i> {{ session('admin_name') }}
                </span>
                <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-light">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <aside class="col-md-3 col-lg-2 bg-white border-end min-vh-100 py-3">
                <div class="list-group list-group-flush">
                    <a href="{{ route('admin.dashboard') }}" class="list-group-item list-group-item-action {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 me-1"></i> Dashboard
                    </a>
                    <a href="{{ route('admin.profil.edit') }}" class="list-group-item list-group-item-action {{ request()->routeIs('admin.profil.*') ? 'active' : '' }}">
                        <i class="bi bi-building me-1"></i> Profil Perusahaan
                    </a>
                    <a href="{{ route('admin.layanan.index') }}" class="list-group-item list-group-item-action {{ request()->routeIs('admin.layanan.*') ? 'active' : '' }}">
                        <i class="bi bi-droplet me-1"></i> Layanan
                    </a>
                    <a href="{{ route('admin.artikel.index') }}" class="list-group-item list-group-item-action {{ request()->routeIs('admin.artikel.*') ? 'active' : '' }}">
                        <i class="bi bi-newspaper me-1"></i> Artikel / Berita
                    </a>
                    <a href="{{ route('admin.galeri.index') }}" class="list-group-item list-group-item-action {{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}">
                        <i class="bi bi-images me-1"></i> Galeri
                    </a>
                    <a href="{{ route('admin.laporan.layanan') }}" target="_blank" class="list-group-item list-group-item-action">
                        <i class="bi bi-file-earmark-pdf me-1"></i> Laporan PDF
                    </a>
                </div>
            </aside>

            <main class="col-md-9 col-lg-10 p-4">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
