<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>To Do List - Task Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        :root {
            color-scheme: light;
        }

        body {
            background-color: #f3f6fb !important;
            color: #212529 !important;
        }

        .app-card {
            background-color: #ffffff !important;
            color: #212529 !important;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .app-card .card-body {
            color: #212529 !important;
        }

        .form-control {
            background-color: #ffffff !important;
            color: #212529 !important;
            border: 1px solid #ced4da;
        }

        .form-control::placeholder {
            color: #8a929a;
        }

        .form-control:focus {
            background-color: #ffffff !important;
            color: #212529 !important;
        }

        .brand-label {
            color: #0d6efd;
            font-size: .85rem;
            letter-spacing: .04em;
        }

        .page-title {
            font-weight: 700;
        }

        .table {
            color: #212529 !important;
        }

        .table th {
            color: #64748b;
            font-size: 14px;
        }

        .description-cell {
            min-width: 180px;
            max-width: 350px;
            white-space: pre-wrap;
        }
    </style>
</head>

<body>

<div class="container py-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <p class="brand-label fw-semibold mb-1">TASK MANAGEMENT</p>
            <h1 class="page-title mb-1">To Do List</h1>
            <p class="text-secondary mb-0">
                Atur dan pantau semua tugasmu.
            </p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge badge-subtle theme-secondary px-3 py-2">
                {{ auth()->user()->name }}
            </span>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline theme-danger">Logout</button>
            </form>
        </div>
    </div>

    {{-- Pesan sukses --}}
    @if (session('success'))
        <div class="alert theme-success d-flex justify-content-between align-items-center fade show" role="alert">
            <span>{{ session('success') }}</span>
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    {{-- Pesan validasi --}}
    @if ($errors->any())
        <div class="alert theme-danger" role="alert">
            <strong>Periksa kembali input:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">

        {{-- Form Tambah Tugas --}}
        <div class="col-12 lg:col-4">
            <div class="card app-card">
                <div class="card-body p-4">

                    <h5 class="fw-bold mb-3">Tambah Tugas</h5>

                    <form action="{{ route('tasks.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">
                                Nama Tugas
                            </label>

                            <input type="text"
                                   name="name"
                                   id="name"
                                   class="form-control"
                                   value="{{ old('name') }}"
                                   placeholder="Contoh: Mengerjakan tugas Laravel"
                                   required
                                   maxlength="255">
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-semibold">
                                Deskripsi
                            </label>

                            <textarea name="description"
                                      id="description"
                                      rows="4"
                                      class="form-control"
                                      placeholder="Tulis detail tugas..."
                                      required>{{ old('description') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-solid theme-primary w-100">
                            + Tambah Tugas
                        </button>

                    </form>

                </div>
            </div>
        </div>

        {{-- Daftar Tugas --}}
        <div class="col-12 lg:col-8">
            <div class="card app-card">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Daftar Tugas</h5>

                        <span class="badge theme-primary">
                            {{ $tasks->count() }} tugas
                        </span>
                    </div>

                    @if ($tasks->isEmpty())

                        <div class="text-center py-5">
                            <div class="fs-1 mb-2">📝</div>
                            <h6 class="fw-semibold">Belum ada tugas</h6>
                            <p class="text-secondary mb-0">
                                Tambahkan tugas pertamamu melalui formulir.
                            </p>
                        </div>

                    @else

                        <div class="table-responsive">
                            <table class="table table-hover align-middle">

                                <thead>
                                    <tr>
                                        <th>Nama Tugas</th>
                                        <th>Deskripsi</th>
                                        <th>Status</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($tasks as $task)
                                        <tr>
                                            <td class="fw-semibold">
                                                {{ $task->name }}
                                            </td>

                                            <td class="description-cell">{{ $task->description }}</td>

                                            <td>
                                                @if ($task->status === 'completed')
                                                    <span class="badge theme-success">
                                                        completed
                                                    </span>
                                                @else
                                                    <span class="badge theme-warning">
                                                        pending
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="text-end text-nowrap">

                                                <a href="{{ route('tasks.edit', $task->id) }}"
                                                   class="btn btn-sm btn-outline theme-primary">
                                                    Edit
                                                </a>

                                                <form action="{{ route('tasks.delete', $task->id) }}"
                                                      method="POST"
                                                      class="d-inline"
                                                      onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="btn btn-sm btn-outline theme-danger">
                                                        Hapus
                                                    </button>
                                                </form>

                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>
                        </div>

                    @endif

                </div>
            </div>
        </div>

    </div>

    <p class="text-center text-secondary small mt-4">
        Task Management · Praktikum Pemrograman Web Modul 13
    </p>

</div>

<script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
