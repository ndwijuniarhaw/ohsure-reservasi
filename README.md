# Oh Sure! Coffee & Eatery — Sistem Reservasi Tempat Duduk

Aplikasi web berbasis **Laravel 12** untuk manajemen dan reservasi tempat duduk kafe (Indoor, Outdoor / Smoking Area, dan Meeting Room) dengan pembagian dua hak akses (**Admin** dan **Pengunjung / User**).

## Akun Latihan (Hasil Seeder)

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@ohsure.test` | `password` |
| **User (Pengunjung)** | `user@ohsure.test` | `password` |

## Cara Menjalankan Proyek

1. Salin file konfigurasi dan buat *application key*:
   ```bash
   copy .env.example .env
   php artisan key:generate