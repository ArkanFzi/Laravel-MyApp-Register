# Laravel-MyApp-Register

Proyek Laravel 12 sederhana yang mengimplementasikan fitur **form registrasi pengguna**. Proyek ini berfokus pada penanganan form input, validasi, dan penyimpanan data ke database.

## 📖 Tentang

Aplikasi Laravel dengan fitur registrasi user — menampilkan form register dan memproses data yang dikirimkan. Cocok sebagai latihan form handling dan controller di Laravel.

## 🛠️ Tech Stack

- **Framework**: Laravel 12
- **Language**: PHP 8.2+
- **Frontend**: Blade Templating
- **Build Tool**: Vite

## 📁 Struktur Utama

```
myapp/
├── app/Http/Controllers/
│   └── RegisterController.php   # Form register handler
├── routes/
│   └── web.php                  # GET & POST /
└── resources/views/             # Blade form
```

## 🌐 Routes

| Method | URL | Keterangan |
|--------|-----|------------|
| GET | `/` | Tampilkan form register |
| POST | `/` | Proses & simpan data register |

## 🚀 Cara Menjalankan

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

## 📚 Konsep yang Dipelajari

- Form handling (GET & POST)
- RegisterController
- Validasi input
- Redirect setelah submit
- Named routes (`register.index`, `register.store`)
