<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Akun - Task Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <style>
        :root { color-scheme: light; }
        body { background-color: #f3f6fb !important; color: #212529 !important; min-height: 100vh; display: flex; align-items: center; }
        .auth-card { background-color: #ffffff !important; color: #212529 !important; border: 1px solid #e5e7eb; border-radius: 12px; box-shadow: 0 4px 15px rgba(0, 0, 0, .05); }
        .form-control { background-color: #ffffff !important; color: #212529 !important; border: 1px solid #ced4da; }
        .brand-label { color: #0d6efd; font-size: .82rem; letter-spacing: .04em; }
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
                    <h1 class="h3 fw-bold mb-1">Buat Akun</h1>
                    <p class="text-secondary mb-4">Daftarkan akun untuk mengakses aplikasi To Do List.</p>

                    @if ($errors->any())
                        <div class="alert theme-danger" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('register.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" name="name" id="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" id="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}" placeholder="contoh@email.com" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">Password</label>
                            <input type="password" name="password" id="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Minimal 6 karakter" required>
                        </div>
                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                   class="form-control" placeholder="Ulangi password" required>
                        </div>
                        <button type="submit" class="btn btn-solid theme-primary w-100">Daftar</button>
                    </form>

                    <p class="text-center text-secondary small mt-4 mb-0">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">Login di sini</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
