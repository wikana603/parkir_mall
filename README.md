# Aplikasi Parkir Mall - Native PHP MVC

Sistem manajemen parkir mall dengan native PHP menggunakan arsitektur MVC dan OOP.

## 🚀 Fitur

### 🔐 Multi-Role Authentication
- **Admin**: Kelola user, kendaraan, tarif, area parkir, dan log aktivitas
- **Petugas**: Check-in/out kendaraan dan cetak struk
- **Owner**: Lihat laporan dan statistik revenue

### ⚡ Fitur Utama
- ✅ Login dengan 3 role berbeda
- ✅ Dashboard interaktif untuk setiap role
- ✅ CRUD User, Kendaraan, Tarif, Area Parkir
- ✅ Transaksi parkir (check-in & check-out)
- ✅ Perhitungan biaya parkir otomatis
- ✅ Cetak struk parkir
- ✅ Laporan revenue dengan filter tanggal
- ✅ Log aktivitas user
- ✅ UI Modern dengan gradient dan animasi

## 📋 Prerequisites

- **XAMPP** (Apache + MySQL + PHP 7.4+)
- Web Browser (Chrome, Firefox, Edge)

## 🛠️ Cara Install

### 1. Clone/Download Project
Pastikan folder project ada di:
```
c:\xampp\htdocs\parkir_mall\
```

### 2. Import Database
1. Buka XAMPP Control Panel → Start Apache & MySQL
2. Buka browser → `http://localhost/phpmyadmin`
3. Klik tab **Import**
4. Pilih file `database/parkir_mall.sql`
5. Klik **Go**

### 3. Konfigurasi (Optional)
Edit file `config/database.php` jika perlu:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'parkir_mall');
define('DB_USER', 'root');
define('DB_PASS', '');
```

### 4. Akses Aplikasi
Buka browser dan akses:
```
http://localhost/parkir_mall/public
```

## 🔑 Login Credentials

| Role | Username | Password |
|------|----------|----------|
| Admin | `admin` | `admin123` |
| Petugas | `petugas` | `admin123` |
| Owner | `owner` | `admin123` |

## 📁 Struktur Folder

```
parkir_mall/
├── app/
│   ├── controllers/     # Controller files
│   ├── models/          # Model files
│   ├── views/           # View files
│   ├── core/            # Core classes (Database, Model, Controller, Router)
│   └── helpers/         # Helper functions
├── config/              # Configuration files
├── database/            # SQL file
├── public/              # Public accessible files
│   ├── css/             # Stylesheets
│   ├── js/              # JavaScript files
│   └── index.php        # Entry point
└── .htaccess            # URL rewriting
```

## 🎨 Teknologi

- **Backend**: Native PHP (OOP)
- **Architecture**: MVC Pattern
- **Database**: MySQL dengan PDO
- **Frontend**: HTML, CSS, JavaScript
- **Charts**: Chart.js
- **Icons**: Font Awesome 6

## 📊 Database Schema

- **tb_user**: Data user dengan role-based access
- **tb_kendaraan**: Master data kendaraan
- **tb_tarif**: Tarif parkir per jenis kendaraan
- **tb_area_parkir**: Area parkir dengan kapasitas
- **tb_transaksi**: Transaksi check-in/out
- **tb_log_aktivitas**: Audit trail aktivitas user

## 🔧 Troubleshooting

### Error "Database connection failed"
- Pastikan MySQL running di XAMPP
- Cek credentials di `config/database.php`

### Error 404 Not Found
- Pastikan mod_rewrite Apache enabled
- Cek file `.htaccess` ada di root dan `/public`

### Blank page / White screen
- Enable error reporting di `php.ini`
- Cek PHP error logs

## 📝 License

Free to use untuk pembelajaran dan development.

## 👨‍💻 Developer

Dibuat dengan ❤️ menggunakan Native PHP MVC
