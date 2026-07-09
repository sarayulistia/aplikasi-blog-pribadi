# Aplikasi Blog Pribadi (Personal Blog)

Aplikasi Blog Pribadi ini dibuat untuk memenuhi tugas individu mata kuliah **Pemrograman Web Lanjut (IF-3204)** di Universitas Malikussaleh, Fakultas Teknik, Program Studi Teknik Informatika.

Aplikasi ini menggunakan framework **Laravel**, **Tailwind CSS**, dan **Laravel Breeze** sebagai starter kit autentikasi. Blog ini dilengkapi dengan fitur manajemen artikel, manajemen kategori, halaman pencarian & filter, serta fitur tambahan berupa rich text editor dan kolom komentar pengunjung.

---

## Fitur Utama

1. **Autentikasi Pengguna (Modul 1)**:
   - Registrasi akun penulis baru (validasi nama, email unik, password min 8 karakter).
   - Login & Logout dengan validasi kredensial dan pesan error informatif.
   - Halaman Dashboard yang terproteksi oleh middleware `auth`.

2. **Manajemen Artikel (Modul 2 - CRUD)**:
   - Menampilkan artikel milik user yang sedang login di dashboard.
   - Membuat artikel baru (judul, konten editor, kategori, thumbnail gambar opsional).
   - Auto-generate slug unik dari judul artikel.
   - Mengedit & menghapus artikel (hanya artikel milik sendiri).
   - Status artikel (`draft` atau `published`).

3. **Manajemen Kategori (Modul 3 - CRUD)**:
   - Menampilkan kategori yang dibuat oleh user di dashboard.
   - Membuat kategori baru (nama kategori, deskripsi singkat).
   - Mengedit & menghapus kategori (dilengkapi proteksi user-scoped).
   - Relasi database: Satu kategori memiliki banyak artikel (`hasMany`), satu artikel dimiliki oleh satu kategori (`belongsTo`).

4. **Halaman Publik (Modul 4)**:
   - Halaman beranda yang menampilkan daftar artikel berstatus `published` beserta detail thumbnail, judul, penulis, kategori, dan tanggal.
   - Halaman detail artikel untuk membaca isi artikel secara lengkap.
   - Pencarian artikel berdasarkan kata kunci pada judul.
   - Filter artikel berdasarkan kategori melalui sidebar kategori.

5. **Fitur Bonus (+10 Poin)**:
   - **Komentar Anonim**: Pengunjung umum dapat mengirimkan komentar pada halaman detail artikel tanpa harus login terlebih dahulu.
   - **Rich Text Editor (Quill.js)**: Integrasi Quill.js editor pada form tulis & edit artikel untuk formatting tulisan yang lebih kaya (Header, Bold, Italic, List, Blockquote, Code block).

---

## Teknologi yang Digunakan

- **Backend**: Laravel 11.x (atau versi terbaru)
- **Database**: MySQL / MariaDB (XAMPP)
- **Template Engine**: Blade Templating (bawaan Laravel)
- **CSS Framework**: Tailwind CSS
- **Auth Package**: Laravel Breeze (Blade Stack)
- **Library Tambahan**: Quill.js (via CDN), FontAwesome (via CDN), Alpine.js (bawaan Laravel Breeze)

---

## Cara Instalasi & Menjalankan Proyek

Ikuti langkah-langkah berikut untuk menjalankan proyek ini di komputer lokal Anda:

### Prasyarat
- PHP >= 8.2
- Composer
- Node.js & NPM
- XAMPP (atau server MySQL sejenis)

### Langkah-langkah
1. **Clone Repositori**:
   ```bash
   git clone <link-repositori-github-anda>
   cd personal-blog
   ```

2. **Install Dependensi Composer**:
   ```bash
   composer install
   ```

3. **Install Dependensi NPM**:
   ```bash
   npm install
   ```

4. **Salin File Environment**:
   ```bash
   cp .env.example .env
   ```

5. **Generate Application Key**:
   ```bash
   php artisan key:generate
   ```

6. **Konfigurasi Database di `.env`**:
   Buka file `.env` dan sesuaikan pengaturan database Anda (menggunakan XAMPP MySQL):
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=personal_blog
   DB_USERNAME=root
   DB_PASSWORD=
   ```

7. **Buat Database Baru**:
   Buat database kosong bernama `personal_blog` di phpMyAdmin Anda (`http://localhost/phpmyadmin`).

8. **Jalankan Migrasi & Seeder**:
   Gunakan perintah ini untuk membuat tabel-tabel database dan mengisi data contoh untuk demonstrasi:
   ```bash
   php artisan migrate --seed
   ```

9. **Hubungkan Storage Link**:
   Hubungkan folder storage ke folder public agar gambar thumbnail yang diunggah dapat diakses oleh web:
   ```bash
   php artisan storage:link
   ```

10. **Build Asset CSS/JS**:
    Jalankan server pembangunan aset:
    ```bash
    npm run dev
    ```
    atau buat build produksi:
    ```bash
    npm run build
    ```

11. **Jalankan Server Lokal**:
    Jalankan local development server Laravel:
    ```bash
    php artisan serve
    ```
    Buka tautan yang muncul (biasanya `http://127.0.0.1:8000`) di browser Anda.

---

## Akun Demo untuk Pengujian

Gunakan akun berikut untuk login dan menguji fitur dashboard penulis:

- **Email**: `budi@example.com`
- **Password**: `password`

*(Catatan: Akun ini dibuat otomatis saat Anda menjalankan seeder).*
