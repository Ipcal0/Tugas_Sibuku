# SiBuku

Project praktikum Laravel 12 untuk Modul 7.2–7.6. Aplikasi menggunakan MySQL, Blade, Eloquent, migration, seeder, Form Request, dan resource route untuk CRUD data buku.

## Menjalankan aplikasi

Siapkan PHP 8.2+, Composer 2, dan MySQL. Salin `.env.example` menjadi `.env`, lalu jalankan perintah berikut dari folder project:

```bash
composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`.

## Perintah database

Buat database MySQL bernama `db_sibuku` melalui phpMyAdmin atau jalankan SQL ini:

```sql
CREATE DATABASE db_sibuku CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Lalu jalankan:

```bash
php artisan migrate
php artisan db:seed
php artisan route:list --path=buku
```

Konfigurasi MySQL berada di `.env`. Database default project ini bernama `db_sibuku`.
