# To Do List / Task Management (Laravel 12 + Bootstrap 6 + MySQL + Sanctum)

**Tugas Pendahuluan Modul 13 — Pemrograman Web (Ganjil 2026/2027)**  
**Nama:** Luthfan Masel Putra  
**NIM:** 103092400042  

Aplikasi **To Do List / Task Management** berbasis arsitektur **MVC** menggunakan **Laravel 12**, **Bootstrap 6 (`v6.0.0-alpha.2`)**, **MySQL**, serta **Laravel Sanctum** untuk proteksi autentikasi pada fitur CRUD.

---

## Fitur Aplikasi

### Bagian B — CRUD Task Management
- **Create (`POST /tasks`):** Menambahkan tugas baru (`name`, `description`) dengan status default `pending`.
- **Read (`GET /`):** Menampilkan seluruh daftar tugas beserta badge status (`pending` / `completed`), atau pesan *"Belum ada tugas"* jika data masih kosong.
- **Update (`GET /tasks/{id}/edit` & `PUT /tasks/{id}`):** Mengubah nama tugas, deskripsi, dan status (`pending` / `completed`).
- **Delete (`DELETE /tasks/{id}`):** Menghapus tugas dari database.
- **Validasi & Notifikasi:** Validasi input wajib diisi dan flash message sukses (*"Tugas berhasil ditambahkan."*, *"Tugas berhasil diperbarui."*, *"Tugas berhasil dihapus."*).

### Bagian C (Soal Bonus) — Middleware Sanctum
- **Autentikasi Web (`/login`, `/register`, `/logout`):** Menggunakan middleware `auth:sanctum` pada seluruh route CRUD di `routes/web.php` sehingga hanya pengguna yang terautentikasi yang dapat mengakses dan mengelola data tugas.
- **API Endpoint Sanctum (`routes/api.php`):** Mendukung token Bearer Sanctum melalui `POST /api/register`, `POST /api/login`, `POST /api/logout`, dan CRUD `/api/tasks` yang dilindungi `auth:sanctum`.

---

## Struktur Utama (MVC)

- **Model:**
  - `app/Models/Task.php` (`$fillable`: `['name', 'description', 'status']`)
  - `app/Models/User.php` (menggunakan trait `Laravel\Sanctum\HasApiTokens`)
- **Controller:**
  - `app/Http/Controllers/TaskController.php` (`index`, `store`, `edit`, `update`, `delete`)
  - `app/Http/Controllers/AuthController.php` (`showLogin`, `login`, `showRegister`, `register`, `logout`)
  - `app/Http/Controllers/Api/AuthApiController.php` & `app/Http/Controllers/Api/TaskApiController.php`
- **Migration:**
  - `database/migrations/2026_12_11_000000_create_tasks_table.php`
  - `database/migrations/2026_12_11_061339_create_personal_access_tokens_table.php`
- **Routing:**
  - `routes/web.php` & `routes/api.php`
- **View (Bootstrap 6):**
  - `resources/views/tasks/index.blade.php`
  - `resources/views/tasks/edit.blade.php`
  - `resources/views/auth/login.blade.php`
  - `resources/views/auth/register.blade.php`

---

## Cara Menjalankan

1. Clone repository dan masuk ke folder proyek:
   ```bash
   git clone https://github.com/luthfanmaselputra-jpg/TP_MOD_13_103092400042_Luthfan-Masel-Putra.git
   cd TP_MOD_13_103092400042_Luthfan-Masel-Putra
   ```
2. Install dependency PHP:
   ```bash
   composer install
   ```
3. Salin `.env.example` menjadi `.env`, generate key, lalu sesuaikan konfigurasi database MySQL (`DB_DATABASE=task_management`):
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Buat database `task_management` di MySQL/phpMyAdmin, lalu jalankan migrasi (dan seeder opsional):
   ```bash
   php artisan migrate --seed
   ```
   > Akun demo dari seeder: `luthfan@example.com` / `password` (atau daftar akun baru di `/register`).
5. Jalankan server Laravel:
   ```bash
   php artisan serve
   ```
6. Buka `http://127.0.0.1:8000` di browser.

---

## Screenshot Pengujian

### 1. Halaman Login (Middleware `auth:sanctum`)
Pengguna yang belum terautentikasi otomatis diarahkan ke halaman login.
![Halaman Login Sanctum](screenshots/01-login-sanctum.png)

### 2. Tampilan Awal Ketika Belum Ada Tugas
![Halaman Awal Kosong](screenshots/02-halaman-kosong.png)

### 3. Menambahkan Tugas Baru & Pesan Sukses
![Tambah Tugas Berhasil](screenshots/03-tambah-tugas.png)

### 4. Halaman Edit Tugas (Ubah Status `pending` / `completed`)
![Halaman Edit Tugas](screenshots/04-edit-tugas.png)

### 5. Daftar Tugas Setelah Diperbarui
![Daftar Setelah Update](screenshots/05-setelah-update.png)

### 6. Menghapus Tugas & Pesan Sukses
![Setelah Hapus Tugas](screenshots/06-setelah-hapus.png)
