<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') | PDAM</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark navbar-pdam sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('beranda') }}">
                <i class="bi bi-droplet-fill text-info"></i> PDAM 
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama"
                    aria-controls="menuUtama" aria-expanded="false" aria-label="Buka menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menuUtama">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}" href="{{ route('beranda') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}" href="{{ route('tentang') }}">Tentang Kami</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('layanan.*') ? 'active' : '' }}" href="{{ route('layanan.index') }}">Layanan</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('berita.*') ? 'active' : '' }}" href="{{ route('berita.index') }}">Berita</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('galeri.*') ? 'active' : '' }}" href="{{ route('galeri.index') }}">Galeri</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}" href="{{ route('kontak') }}">Kontak</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1 pb-5">
        @yield('content')
    </main>

    <footer class="footer-pdam py-4 mt-auto">
        <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
            <div>&copy; {{ date('Y') }} PDAM . Air bersih untuk kehidupan yang lebih baik.</div>
            <div>
                <a href="{{ route('beranda') }}">Beranda</a> &middot;
                <a href="{{ route('tentang') }}">Tentang</a> &middot;
                <a href="{{ route('layanan.index') }}">Layanan</a> &middot;
                <a href="{{ route('berita.index') }}">Berita</a> &middot;
                <a href="{{ route('galeri.index') }}">Galeri</a> &middot;
                <a href="{{ route('kontak') }}">Kontak</a>
            </div>
        </div>
    </footer>

</body>
</html>
