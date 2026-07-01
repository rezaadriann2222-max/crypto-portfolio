# CryptoWatch - Crypto Market & Portfolio
**Reza Adrian N. | NIM 2407016**

## Teknologi
- Frontend: HTML + CSS + JavaScript (Vanilla)
- Backend: PHP 8+
- Database: MySQL (via XAMPP)
- PWA: manifest.json + service-worker.js
- API: CoinGecko (free tier)

---

## Cara Setup di XAMPP

### 1. Letakkan Folder Proyek
Salin seluruh folder `crypto-portfolio` ke:
```
C:\xampp\htdocs\crypto-portfolio\
```

### 2. Buat Database
- Buka **phpMyAdmin** → `http://localhost/phpmyadmin`
- Klik tab **SQL**
- Copy-paste isi file `setup.sql` dan klik **Go**

Atau via MySQL CLI:
```bash
mysql -u root -p < setup.sql
```

### 3. Konfigurasi Database
Edit file `config/database.php` jika perlu:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');         // kosong untuk XAMPP default
define('DB_NAME', 'crypto_portfolio');
```

### 4. Jalankan
- Pastikan Apache & MySQL XAMPP aktif
- Buka browser: `http://localhost/crypto-portfolio/`

---

## Fitur

| Fitur | Status |
|-------|--------|
| Homepage - Top 10 Crypto (CoinGecko API) | ✅ |
| Auto refresh setiap 60 detik | ✅ |
| Halaman Admin - Kelola Portfolio | ✅ |
| CRUD Lengkap (Create, Read, Update, Delete) | ✅ |
| Database MySQL dengan Prepared Statement | ✅ |
| Validasi Frontend & Backend | ✅ |
| Proteksi SQL Injection & XSS | ✅ |
| PWA - manifest.json + Service Worker | ✅ |
| Tombol Install App | ✅ |
| Offline Mode dengan Cache | ✅ |

---

## Struktur Folder
```
crypto-portfolio/
├── index.php              # Homepage - Market Data
├── manifest.json          # PWA Manifest
├── service-worker.js      # Offline caching
├── setup.sql              # Script buat database
├── .htaccess              # Security headers
├── config/
│   └── database.php       # Konfigurasi DB
├── models/
│   └── Portfolio.php      # Model CRUD
├── api/
│   └── portfolio.php      # REST API endpoint
├── admin/
│   └── index.php          # Halaman Admin
├── css/
│   └── style.css          # Stylesheet utama
├── js/
│   ├── app.js             # Logika homepage
│   ├── admin.js           # Logika admin CRUD
│   └── pwa.js             # PWA install prompt
└── icons/
    ├── icon-192.png        # PWA Icon
    └── icon-512.png        # PWA Icon besar
```

---

## Catatan Keamanan
- Semua query database menggunakan **Prepared Statement** (anti SQL Injection)
- Input disanitasi dengan `htmlspecialchars()` + `strip_tags()` (anti XSS)
- `.htaccess` menyembunyikan folder sensitif (`config/`, `models/`)
- Header keamanan HTTP ditambahkan via `.htaccess`
