# Project Tutorial - Sistem Informasi Posyandu

Dokumen ini berisi tutorial singkat untuk menjalankan dan mengembangkan project Posyandu.

## 1. Menjalankan Project Lokal

Pastikan dependency PHP dan Node sudah terpasang.

```bash
composer install
npm install
```

Salin file env jika belum ada.

```bash
cp .env.example .env
php artisan key:generate
```

Jalankan migration.

```bash
php artisan migrate
```

Jalankan server Laravel.

```bash
php artisan serve
```

Jalankan Vite saat development.

```bash
npm run dev
```

Untuk build production asset:

```bash
npm run build
```

## 2. Mengecek Kesehatan Project

Gunakan perintah berikut setelah membuat perubahan:

```bash
php artisan route:list
php artisan test
npm run build
```

Tujuannya:

- `route:list` mengecek route dan nama route.
- `test` memastikan flow auth dan fitur dasar tidak rusak.
- `build` memastikan CSS/JS Vite berhasil dikompilasi.

## 3. Alur Halaman Publik

Landing page berada di:

```text
resources/views/landing/index.blade.php
```

Layout publik berada di:

```text
resources/views/layouts/public.blade.php
```

Navbar dan footer publik berada di:

```text
resources/views/components/navbar.blade.php
resources/views/components/footer.blade.php
```

Route landing:

```php
Route::get('/', [LandingController::class, 'index'])->name('landing');
```

Jika ingin menambah section landing, tambahkan HTML di `landing/index.blade.php`, lalu jika perlu tambahkan style khusus di `resources/css/app.css`.

## 4. Mengubah Navbar Publik

Edit file:

```text
resources/views/components/navbar.blade.php
```

Gunakan route name:

```blade
{{ route('landing') }}
{{ route('jadwal.index') }}
{{ route('login') }}
```

Hindari hardcoded URL seperti `/login` jika route name sudah tersedia.

## 5. Mengubah Style Landing

Style utama ada di:

```text
resources/css/app.css
```

Bootstrap dan Swiper di-load dari:

```text
resources/js/app.js
```

Jika menambah komponen Bootstrap baru, pastikan class Bootstrap cukup. Jika butuh CSS custom, letakkan di `@layer components` agar tetap rapi.

## 6. Alur Login Dan Role

File login:

```text
resources/views/auth/login.blade.php
```

Controller login:

```text
app/Http/Controllers/Auth/AuthenticatedSessionController.php
```

Setelah login:

- Role `admin` diarahkan ke `admin.dashboard`.
- Role `petugas` diarahkan ke route `dashboard`, lalu diteruskan ke `petugas.dashboard`.

Middleware role:

```text
app/Http/Middleware/RoleMiddleware.php
```

Alias middleware terdaftar di:

```text
bootstrap/app.php
```

Contoh route dengan role:

```php
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
});
```

## 7. Membuat User Admin

Cara cepat melalui Tinker:

```bash
php artisan tinker
```

Lalu jalankan:

```php
\App\Models\User::create([
    'name' => 'Admin',
    'email' => 'admin@example.com',
    'password' => bcrypt('password'),
    'role' => 'admin',
]);
```

Untuk user petugas:

```php
\App\Models\User::create([
    'name' => 'Petugas',
    'email' => 'petugas@example.com',
    'password' => bcrypt('password'),
    'role' => 'petugas',
]);
```

## 8. Membuat Halaman CMS Baru

Contoh membuat halaman admin jadwal:

1. Buat view:

```text
resources/views/admin/jadwal/index.blade.php
```

2. Pakai layout admin:

```blade
@extends('admin.layouts.app')

@section('title', 'Jadwal Posyandu')
@section('page-title', 'Jadwal Posyandu')

@section('content')
    <div class="card border-0 shadow-sm p-4">
        Konten jadwal di sini.
    </div>
@endsection
```

3. Tambahkan route:

```php
Route::get('/admin/jadwal', function () {
    return view('admin.jadwal.index');
})->name('admin.jadwal.index');
```

4. Tambahkan link di sidebar admin:

```text
resources/views/admin/layouts/app.blade.php
```

## 9. Membuat Migration CRUD Baru

Contoh membuat tabel jadwal:

```bash
php artisan make:model JadwalPosyandu -mcr
```

Isi migration dengan kolom yang dibutuhkan, misalnya:

```php
$table->string('nama_posyandu');
$table->string('lokasi');
$table->date('tanggal');
$table->time('waktu');
$table->text('keterangan')->nullable();
```

Jalankan:

```bash
php artisan migrate
```

## 10. Aturan Struktur Ke Depan

- Jangan campur layout publik dengan layout auth/dashboard.
- Gunakan `layouts.public` untuk halaman umum.
- Gunakan `x-app-layout` atau `layouts.app` untuk halaman login user yang sudah auth.
- Gunakan `admin.layouts.app` untuk CMS admin.
- Gunakan controller jika logic mulai lebih dari sekadar return view.
- Hindari data statis untuk statistik setelah tabel CRUD sudah tersedia.
- Gunakan route name untuk navigasi internal.
