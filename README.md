<p align="center">
  <img src="public/images/logo/Teman Baik Logo OK Horizontal Original-01-01.png" alt="Teman Baik Logo" width="300">
</p>

# Donasi Teman Baik (DonasiTB)

[![Laravel Version](https://img.shields.io/badge/Laravel-12.x-red.svg)](https://laravel.com)
[![TailwindCSS Version](https://img.shields.io/badge/TailwindCSS-4.x-38B2AC.svg)](https://tailwindcss.com)

DonasiTB adalah platform penggalangan dana digital yang dirancang untuk memfasilitasi kebaikan dengan cara yang transparan, profesional, dan berdampak bagi umat.

## Teknologi yang Digunakan

Proyek ini dibangun dengan stack teknologi modern untuk performa dan skalabilitas terbaik:

- **Framework**: [Laravel 12.x](https://laravel.com)
- **Frontend Styling**: [Tailwind CSS 4.x](https://tailwindcss.com)
- **Build Tool**: [Vite](https://vitejs.dev/)
- **Templating**: Blade
- **Database**: SQLite / MySQL (Configurable via .env)

## Cara Menjalankan Proyek

Ikuti langkah-langkah di bawah ini untuk menjalankan proyek di lingkungan lokal Anda:

### Prasyarat
- PHP >= 8.2
- Composer
- Node.js & NPM

### Instalasi Backend
1. **Clone repositori**:
   ```bash
   git clone https://github.com/Zeakeers/donasiTB-DEMO.git
   cd donasiTB
   ```

2. **Instal dependensi Composer**:
   ```bash
   composer install
   ```

3. **Konfigurasi Environment**:
   Salin file `.env.example` menjadi `.env` dan sesuaikan konfigurasinya.
   ```bash
   cp .env.example .env
   ```

4. **Generate App Key**:
   ```bash
   php artisan key:generate
   ```

5. **Migrasi Database**:
   ```bash
   php artisan migrate --seed
   ```

### Instalasi Frontend
1. **Instal dependensi NPM**:
   ```bash
   npm install
   ```

2. **Jalankan Development Server**:
   Anda bisa menjalankan server Laravel dan Vite secara bersamaan menggunakan script custom:
   ```bash
   npm run dev
   ```
   Atau secara terpisah:
   ```bash
   php artisan serve
   # dan di terminal lain
   npm run dev
   ```

## Design System

Proyek ini menggunakan sistem warna brand yang terstandardisasi melalui Tailwind CSS v4 di `resources/css/app.css`:

- **Primary**: `#213F9A` (Biru Tua) - Digunakan untuk elemen utama, header, dan teks penting.
- **Secondary**: `#02A6E0` (Biru Muda) - Digunakan untuk tombol aksi, aksen, dan elemen dekoratif.

Gunakan utility class seperti `bg-primary`, `text-secondary`, `border-primary`, dll., untuk menjaga konsistensi desain.

---

Dikelola oleh **Yayasan TEMAN BAIK**.
"Menjadi Lembaga Kebaikan Berbasis Digital yang Terdepan Dalam Memberdayakan Umat."
