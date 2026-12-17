# Menu Makanan

Aplikasi web sederhana untuk mengelola menu warung: menampilkan, menambah, mengedit, dan menghapus data (CRUD).

## Teknologi
Laravel 13, PHP 8.3+, MySQL, HTML/CSS/JavaScript, Docker Compose (opsional).

## Persyaratan
Pilih salah satu:
- **Manual:** PHP 8.3+ (ekstensi pdo_mysql, mbstring, xml, curl, zip), Composer 2, MySQL 8.
- **Docker:** Docker Desktop.

Internet diperlukan saat instalasi pertama.

## Konfigurasi database
Salin `.env.example` menjadi `.env` (Windows: `copy .env.example .env`), lalu isi `DB_PASSWORD`.
Jangan bagikan atau commit file `.env`.

## Cara menjalankan (manual)
1. Buat database dan user di MySQL (ganti kata sandinya, samakan dengan `.env`):

       CREATE DATABASE menu_makanan;
       CREATE USER 'menu'@'localhost' IDENTIFIED BY 'isi_kata_sandi';
       GRANT ALL PRIVILEGES ON menu_makanan.* TO 'menu'@'localhost';

2. Jalankan di folder proyek:

       composer install
       cp .env.example .env      # isi DB_PASSWORD setelah ini
       php artisan key:generate
       php artisan migrate
       php artisan serve

## Cara menjalankan (Docker)
1. Salin `.env.example` ke `.env`, isi `DB_PASSWORD`.
2. `docker compose up --build`

Migration berjalan otomatis. Untuk menjalankannya manual: `docker compose exec app php artisan migrate`.

## Akses aplikasi
Buka http://localhost:8000

## Masalah umum
- `Access denied`: DB_USERNAME/DB_PASSWORD di `.env` tidak sama dengan MySQL.
- `Connection refused`: MySQL belum berjalan.
- Port 8000 terpakai: `php artisan serve --port=8001`.

## Struktur folder

```
app/  bootstrap/  config/  database/  public/  resources/  routes/  storage/  tests/
```
Penjelasan tiap file ada di PANDUAN.md.
