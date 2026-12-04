<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin | PDAM</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="text-center mb-4">
                    <div class="icon-box mx-auto mb-2">
                        <i class="bi bi-shield-lock-fill"></i>
                    </div>
                    <h1 class="h4 fw-bold mb-1" style="color: var(--pdam-dark);">Admin PDAM</h1>
                    <p class="text-secondary small mb-0">Masuk ke halaman administrator</p>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        <form action="{{ route('admin.login.process') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Admin</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}"
                                    class="form-control @error('email') is-invalid @enderror" placeholder="admin@pdam.test" autofocus>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" id="password" name="password"
                                    class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan password">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-pdam w-100">
                                <i class="bi bi-box-arrow-in-right"></i> Login Admin
                            </button>
                        </form>
                    </div>
                </div>

                <div class="text-center mt-3">
                    <a href="{{ route('beranda') }}" class="text-secondary text-decoration-none small">
                        <i class="bi bi-arrow-left"></i> Kembali ke Website
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
