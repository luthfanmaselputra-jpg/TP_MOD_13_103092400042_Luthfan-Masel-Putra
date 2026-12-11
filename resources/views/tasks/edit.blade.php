<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Tugas - Task Management</title>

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

        .edit-card {
            background-color: #ffffff !important;
            color: #212529 !important;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
        }

        .edit-card .card-body {
            color: #212529 !important;
        }

        .form-control,
        .form-select {
            background-color: #ffffff !important;
            color: #212529 !important;
            border: 1px solid #ced4da;
        }

        .form-label {
            font-size: 14px;
            margin-bottom: 5px;
        }

        .page-title {
            font-weight: 700;
        }
    </style>
</head>

<body>

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-12 md:col-6 lg:col-5">

            <div class="card edit-card">
                <div class="card-body p-4">

                    <h1 class="h4 page-title mb-3">Edit Tugas</h1>

                    {{-- Pesan kesalahan --}}
                    @if ($errors->any())
                        <div class="alert theme-danger" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('tasks.update', $task->id) }}"
                          method="POST">

                        @csrf
                        @method('PUT')

                        {{-- Nama Tugas --}}
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">
                                Nama Tugas
                            </label>

                            <input type="text"
                                   name="name"
                                   id="name"
                                   class="form-control"
                                   value="{{ old('name', $task->name) }}"
                                   required
                                   maxlength="255">
                        </div>

                        {{-- Deskripsi --}}
                        <div class="mb-3">
                            <label for="description" class="form-label fw-semibold">
                                Deskripsi
                            </label>

                            <textarea name="description"
                                      id="description"
                                      rows="3"
                                      class="form-control"
                                      required>{{ old('description', $task->description) }}</textarea>
                        </div>

                        {{-- Status --}}
                        <div class="mb-3">
                            <label for="status" class="form-label fw-semibold">
                                Status
                            </label>

                            <select name="status"
                                    id="status"
                                    class="form-select"
                                    required>

                                <option value="pending"
                                    {{ old('status', $task->status) === 'pending' ? 'selected' : '' }}>
                                    pending
                                </option>

                                <option value="completed"
                                    {{ old('status', $task->status) === 'completed' ? 'selected' : '' }}>
                                    completed
                                </option>

                            </select>
                        </div>

                        {{-- Tombol --}}
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-solid theme-primary btn-sm">
                                Simpan
                            </button>

                            <a href="{{ route('tasks.index') }}"
                               class="btn btn-outline theme-secondary btn-sm">
                                Batal
                            </a>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

<script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
