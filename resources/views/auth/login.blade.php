<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Task Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <style>
        :root { color-scheme: light; }
        body { background-color: #f3f6fb !important; color: #212529 !important; min-height: 100vh; display: flex; align-items: center; }
        .auth-card { background-color: #ffffff !important; color: #212529 !important; border: 1px solid #e5e7eb; border-radius: 12px; box-shadow: 0 4px 15px rgba(0, 0, 0, .05); }
        .form-control { background-color: #ffffff !important; color: #212529 !important; border: 1px solid #ced4da; }
        .brand-label { color: #0d6efd; font-size: .82rem; letter-spacing: .04em; }
        .demo-box { background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 md:col-7 lg:col-5">
            <div class="card auth-card">
                <div class="card-body p-4 md:p-5">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="brand-label fw-semibold">TASK MANAGEMENT</span>
                        <span class="badge theme-primary rounded-pill">Sanctum Auth</span>
                    </div>
                    <h1 class="h3 fw-bold mb-1">Masuk</h1>
                    <p class="text-secondary mb-4">Login untuk mengelola daftar tugas (CRUD).</p>

                    @if (session('success'))
                        <div class="alert theme-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert theme-danger" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('login.attempt') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" id="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}" placeholder="contoh@email.com" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">Password</label>
                            <input type="password" name="password" id="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Masukkan password" required>
                        </div>
                        <div class="form-check mb-4">
                            <input type="checkbox" name="remember" id="remember" class="form-check-input">
                            <label for="remember" class="form-check-label text-secondary">Ingat saya</label>
                        </div>
                        <button type="submit" class="btn btn-solid theme-primary w-100">Login</button>
                    </form>

                    <div class="demo-box p-3 mt-4 mb-3 small">
                        <div class="fw-semibold mb-1">Akun Demo</div>
                        <div>Email: <code>luthfan@example.com</code> | Password: <code>password</code></div>
                    </div>

                    <p class="text-center text-secondary small mb-0">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="text-decoration-none fw-semibold">Daftar sekarang</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
