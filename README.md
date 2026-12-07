<p align="center">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset="public/assets/logos/logo-perpustakan.svg">
    <img src="public/assets/logos/logo-perpustakaan-brand.svg" alt="Logo UPA Perpustakaan Universitas Siliwangi" width="140">
  </picture>
</p>

<h1 align="center">Website UPA Perpustakaan Universitas Siliwangi</h1>

<p align="center">
  Website informasi dan layanan UPA Perpustakaan Universitas Siliwangi.
</p>

## Tentang Proyek

Aplikasi ini dibangun untuk menyediakan informasi layanan, berita, agenda kegiatan, fasilitas, pedoman, serta katalog koleksi buku UPA Perpustakaan Universitas Siliwangi. Data katalog dan detail buku diambil dari REST API SLiMS (`digilib.unsil.ac.id`), sedangkan pengelolaan konten halaman dilakukan lewat panel admin berbasis Filament.

## Fitur Utama

- Halaman informasi perpustakaan: beranda, profil, layanan, keanggotaan, pedoman, fasilitas, PPID, SIGITA, repositori, jurnal internasional, dan kebijakan privasi.
- Katalog dan pencarian buku yang terhubung ke REST API SLiMS, termasuk halaman detail buku, koleksi Unsil Library Publisher, dan proxy cover gambar.
- Pengelolaan berita, agenda kegiatan, pengumuman, galeri fasilitas, dan artikel Teras Unsil.
- Daftar putar podcast YouTube pada halaman beranda.
- Panel admin (`/admin`) untuk mengelola konten, pengaturan website, statistik kunjungan, dan akun pengguna.

## Teknologi

- PHP 8.2+ dan Laravel 12
- Filament 5 (panel admin)
- Tailwind CSS 4, Vite 6, dan Hotwired Turbo
- SQLite / MySQL

## Menjalankan Secara Lokal

Pastikan PHP 8.2+, Composer, dan Node.js sudah terpasang.

```bash
git clone https://github.com/Guritchism/perpustakaan-unsil.git
cd perpustakaan-unsil
composer install
npm install
```

Salin file konfigurasi environment lalu buat application key:

```bash
cp .env.example .env
php artisan key:generate
```

Sesuaikan koneksi database dan variabel API di `.env` bila perlu:

| Variabel | Keterangan |
| --- | --- |
| `DB_CONNECTION` | Default `sqlite`, dapat diganti ke `mysql` |
| `SLIMS_API_BASE_URL` | Endpoint REST API SLiMS (default `https://digilib.unsil.ac.id/api/v1/index.php`) |
| `SLIMS_API_TIMEOUT` | Batas waktu request API dalam detik (default `5`) |
| `YOUTUBE_API_KEY` | Opsional, untuk memuat daftar putar podcast YouTube |

Jalankan migrasi, seeder, dan buat symlink storage:

```bash
php artisan migrate --seed
php artisan storage:link
```

Jalankan server pengembangan:

```bash
composer run dev
```

Atau jalankan secara terpisah di dua terminal:

```bash
php artisan serve
npm run dev
```

Website dapat diakses di `http://localhost:8000` dan panel admin di `http://localhost:8000/admin`.

## Pembuat

- Nama: Adidan Adiriyana
- NPM: 237006044
