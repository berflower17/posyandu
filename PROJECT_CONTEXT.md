# Project Context - Sistem Informasi Posyandu

Dokumen ini berisi ringkasan kondisi project, keputusan struktur, dan progress terakhir. Update terakhir: 23 Juni 2026.

## 1. Tujuan Project

Sistem Informasi Posyandu dibuat untuk membantu pengelolaan data layanan posyandu, mulai dari landing page publik, login petugas/admin, dashboard CMS, sampai rencana pengembangan CRUD data dan TV display.

## 2. Teknologi

- Laravel Framework 13.x
- Laravel Breeze untuk autentikasi
- PHP 8.3
- Composer
- Vite
- Tailwind CSS untuk layout auth/dashboard Breeze
- Bootstrap 5 untuk halaman publik dan CMS sederhana
- Swiper.js untuk slider jadwal di landing page
- SQLite saat development lokal, dengan rencana bisa dipindahkan ke MySQL

## 3. Role User

- Admin: akses CMS admin dan pengelolaan data.
- Petugas: akses dashboard petugas untuk input dan update data operasional.

Kolom `role` berada di tabel `users` dengan default `petugas`.

## 4. Struktur Halaman Saat Ini

### Landing Page Publik

- Route: `/`
- Controller: `App\Http\Controllers\LandingController@index`
- View: `resources/views/landing/index.blade.php`
- Layout: `resources/views/layouts/public.blade.php`
- Komponen navbar: `resources/views/components/navbar.blade.php`
- Komponen footer: `resources/views/components/footer.blade.php`

Isi landing saat ini:

- Hero carousel
- Statistik posyandu
- Preview jadwal posyandu dengan Swiper
- Layanan
- CTA login
- Berita kesehatan

### Halaman Jadwal Publik

- Route: `/jadwal-posyandu`
- Name: `jadwal.index`
- View: `resources/views/jadwal/index.blade.php`
- Layout: `resources/views/layouts/public.blade.php`

### Login

- Route: `/login`
- Controller: `AuthenticatedSessionController`
- View: `resources/views/auth/login.blade.php`
- Layout: `resources/views/layouts/guest.blade.php`

Setelah login:

- Admin diarahkan ke route `admin.dashboard`.
- Petugas diarahkan lewat route `dashboard`, lalu diteruskan ke `petugas.dashboard`.

### Dashboard Auth

- Route pintu umum: `/dashboard`
- Name: `dashboard`
- Fungsi: redirect berdasarkan role user.
- Layout Breeze: `resources/views/layouts/app.blade.php`

### Dashboard Admin CMS

- Route: `/admin/dashboard`
- Name: `admin.dashboard`
- Middleware: `auth`, `role:admin`
- View: `resources/views/admin/dashboard.blade.php`
- Layout: `resources/views/admin/layouts/app.blade.php`

### Dashboard Petugas

- Route: `/petugas/dashboard`
- Name: `petugas.dashboard`
- Middleware: `auth`, `role:petugas`
- View: `resources/views/petugas/dashboard.blade.php`

## 5. Struktur Data Saat Ini

Tabel bawaan yang sudah ada:

- `users`
- `password_reset_tokens`
- `sessions`
- `cache`
- `jobs`

Tambahan project:

- `users.role`

Rencana tabel berikutnya:

- `balitas`
- `ibu_hamils`
- `lansias`
- `jadwal_posyandus`
- `sliders`
- `beritas`

Catatan: data angka pada landing dan dashboard saat ini masih statis. Nanti perlu dihubungkan ke database setelah CRUD dibuat.

## 6. Perbaikan Yang Sudah Dilakukan

- Menghapus redundansi route `/` yang sebelumnya didefinisikan dua kali.
- Memisahkan layout publik dari layout dashboard Breeze.
- Mengembalikan `layouts.app` menjadi layout component untuk dashboard auth.
- Membuat `layouts.public` untuk landing dan halaman publik.
- Mengaktifkan Bootstrap dan Swiper di bundle Vite.
- Menulis ulang landing page agar tidak bergantung pada layout auth.
- Memperbaiki halaman jadwal publik agar memakai layout publik.
- Memperbaiki karakter encoding rusak pada footer dan beberapa teks jadwal.
- Membuat route dashboard berbasis role.
- Membuat dashboard petugas yang sebelumnya belum tersedia.
- Memperbaiki logout CMS admin agar memakai POST route `logout`.
- Memperbaiki migration `role` agar rollback menghapus kolom role.
- Menambahkan `role` ke fillable model `User`.

## 7. Validasi Terakhir

Perintah yang sudah berjalan sukses:

```bash
php artisan route:list
npm run build
php artisan test
```

Hasil terakhir:

- Route list berhasil.
- Build Vite berhasil.
- Test Laravel/Pest berhasil: 25 test passed.
- Halaman `/`, `/login`, dan `/jadwal-posyandu` merespons status 200 di server lokal.

## 8. Next Step

Prioritas berikutnya:

- Buat CRUD Jadwal Posyandu.
- Buat CRUD Balita.
- Buat CRUD Ibu Hamil.
- Buat CRUD Lansia.
- Hubungkan statistik landing dan dashboard ke database.
- Tambahkan dashboard grafik.
- Buat manajemen slider landing.
- Buat TV display mode.

## 9. Catatan Teknis

- Project folder saat dicek tidak terdeteksi sebagai git repository.
- Karena belum ada git status, perubahan harus dijaga manual agar tidak menimpa file yang tidak terkait.
- Gunakan route name, bukan hardcoded URL, untuk link internal Laravel.
- Halaman publik menggunakan Bootstrap; halaman Breeze auth/dashboard tetap menggunakan Tailwind.
