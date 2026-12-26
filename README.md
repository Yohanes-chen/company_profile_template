# Template Company Profile

Template company profile berbasis Laravel 13 dan MySQL. Halaman publik menampilkan profil perusahaan, layanan, portofolio, dan formulir kontak. Konten dapat dikelola melalui dashboard admin.

> **Sebelum deploy atau diserahkan ke klien:** isi `APPEARANCE_EDITOR=false` di `.env` proyek klien. Lihat [Sebelum diserahkan ke klien](#sebelum-diserahkan-ke-klien).

## Prasyarat

- PHP 8.3 atau lebih baru, dengan ekstensi PDO MySQL
- Composer
- MySQL 8 atau MariaDB
- Git (diperlukan untuk push ke GitHub)

## Instalasi dan setup

1. Salin `.env.example` menjadi `.env`. File `.env` tidak disimpan di GitHub.

   Dari PowerShell di folder proyek:

   ```powershell
   Copy-Item .env.example .env
   ```

2. Buka `.env`, lalu sesuaikan `DB_HOST`, `DB_PORT`, `DB_USERNAME`, dan `DB_PASSWORD` dengan konfigurasi MySQL lokal.

3. Jalankan perintah berikut dari folder proyek. Ganti `nama_database` dengan nama database proyek (maksimal 64 karakter, gunakan huruf, angka, `_`, atau `-`):

   ```bash
   composer install
   php artisan key:generate
   php artisan db:update nama_database
   php artisan storage:link
   php artisan admin:create
   ```

4. Jalankan aplikasi:

   ```bash
   php artisan serve
   ```

   Buka alamat yang ditampilkan di terminal. Dashboard admin tersedia di `/admin/login`.

### Tentang command database

`php artisan db:update nama_database` akan:

1. Mengubah `DB_DATABASE` di `.env`.
2. Membuat database jika belum ada.
3. Menjalankan migrasi dan seeder.

Command ini tidak menyalin data dari database lain. Akun MySQL/MariaDB yang digunakan harus memiliki izin `CREATE DATABASE`. Jika hanya ingin membuat database sesuai nama yang sudah ada di `.env`, gunakan `php artisan db:create`, lalu jalankan `php artisan migrate --seed`.

Tabel baru menggunakan InnoDB agar tidak bergantung pada engine default MySQL/MariaDB. Jika migrasi sebelumnya gagal dan meninggalkan tabel parsial, gunakan nama database baru untuk mencoba kembali; jangan hapus database yang sudah berisi data penting.

`php artisan admin:create` meminta nama, email, dan kata sandi secara interaktif. Akun admin tidak dibuat otomatis dan tidak ada kata sandi bawaan.

## Push proyek ke GitHub

### 1. Pastikan Git terpasang

Jalankan:

```bash
git --version
```

Jika versi Git tampil, lanjut ke langkah berikutnya. Jika Git belum ditemukan, instal [Git for Windows](https://git-scm.com/download/win), lalu buka ulang terminal.

### 2. Buat repository di GitHub

Buat repository baru. Sebaiknya jangan pilih opsi untuk menambahkan README, `.gitignore`, atau lisensi karena semuanya sudah tersedia di proyek ini.

### 3. Buat commit pertama

Dari PowerShell di folder proyek, jalankan:

```powershell
git init
git add .
git commit -m "Initial company profile template"
```

Jika commit gagal karena identitas Git belum diatur, konfigurasi username dan email:

```bash
git config --global user.name "{your-username}"
git config --global user.email your-email@example.com
```

Setelah itu, jalankan kembali `git commit`.

### 4. Hubungkan ke GitHub dan push

Salin tiga command dari halaman repository GitHub. Bentuknya seperti contoh berikut; gunakan URL repository milikmu:

```bash
git remote add origin https://github.com/USERNAME/NAMA-REPOSITORY.git
git branch -M main
git push -u origin main
```

File `.env`, `vendor/`, dan database SQLite lokal tidak ikut di-push.

## Mengelola konten

- **Pengaturan perusahaan**: nama, tagline, deskripsi, kontak, media sosial, serta unggah logo dan gambar hero (JPG, PNG, atau WebP; maksimal 5 MB). Gambar hero harus berukuran minimal 800 × 500 px dan maksimal 6000 × 6000 px.
- **Layanan**: tambah, ubah, hapus, atur urutan, atau sembunyikan layanan.
- **Portofolio**: tambah, ubah, hapus, atur urutan, sembunyikan proyek, dan unggah gambar proyek (JPG, PNG, atau WebP; maksimal 5 MB).
- **Pesan masuk**: formulir kontak publik tersimpan di dashboard admin.
- **Live Edit Website**: setelah login admin, edit teks yang tampil di halaman publik langsung dari `/admin/live-edit`. Ini mencakup teks profil, navigasi, judul bagian, tombol, label formulir, serta judul, kategori, dan deskripsi layanan maupun portofolio. Teks halaman umum disimpan di `company_settings.public_content`; data layanan dan portofolio disimpan pada data masing-masing. Klik teks yang ditandai, ubah nilainya, lalu simpan. Gambar hero juga dapat diganti dari halaman ini. Saat gambar lokal diganti, file lama dihapus jika sudah tidak digunakan; URL eksternal dan gambar yang masih dipakai tetap dipertahankan. Jalankan `php artisan storage:link` agar gambar yang diunggah dapat ditampilkan dari public storage.

Data contoh pengaturan, layanan, dan portofolio dibuat oleh seeder. Ubah atau hapus melalui dashboard. Untuk menyesuaikan tampilan, mulai dari `resources/views/site/home.blade.php` dan `public/css/template.css`.

## Sebelum diserahkan ke klien

Selesaikan warna, font, dan bagian di menu **Tampilan**, lalu ubah `.env` proyek klien di server:

- [ ] `APPEARANCE_EDITOR=false`: menu Tampilan hilang, jadi klien hanya bisa mengubah isi, bukan desainnya.
- [ ] `APP_URL=https://domain-klien.com`: supaya gambar yang diunggah tampil dengan alamat yang benar.
- [ ] `APP_ENV=production` dan `APP_DEBUG=false`: supaya detail error tidak terlihat pengunjung.

Setelah mengubah `.env`, jalankan:

```bash
php artisan optimize:clear
```

Kalau tampilannya perlu diubah lagi, isi `APPEARANCE_EDITOR=true` untuk sementara.

## Pengujian

```bash
php artisan test
```
