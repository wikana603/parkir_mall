# Panduan Import Database

## Cara Import Database ke XAMPP

1. **Buka XAMPP Control Panel**
   - Pastikan Apache dan MySQL sudah running (klik Start)

2. **Buka phpMyAdmin**
   - Buka browser dan akses: `http://localhost/phpmyadmin`

3. **Import Database**
   - Klik tab "Import" di menu atas
   - Klik "Choose File" dan pilih file `parkir_mall.sql` yang ada di folder `database/`
   - Klik tombol "Go" atau "Import" di bagian bawah

4. **Verifikasi**
   - Setelah import selesai, cek di sidebar kiri apakah database `parkir_mall` sudah muncul
   - Klik database tersebut untuk melihat 6 tabel yang sudah dibuat

5. **Akses Aplikasi**
   - Buka browser dan akses: `http://localhost/parkir_mall/public`
   - Login menggunakan:
     - **Admin**: username `admin` / password `admin123`
     - **Petugas**: username `petugas` / password `admin123`
     - **Owner**: username `owner` / password `admin123`

## File Database
- Lokasi: `c:\xampp\htdocs\parkir_mall\database\parkir_mall.sql`

## Struktur Database
Database `parkir_mall` terdiri dari 6 tabel:
1. `tb_user` - Data user (admin, petugas, owner)
2. `tb_kendaraan` - Data kendaraan
3. `tb_tarif` - Tarif parkir
4. `tb_area_parkir` - Area parkir
5. `tb_transaksi` - Transaksi parkir
6. `tb_log_aktivitas` - Log aktivitas user

## Troubleshooting

### Jika Error "Database already exists"
```sql
-- Jalankan di phpMyAdmin SQL tab sebelum import:
DROP DATABASE IF EXISTS parkir_mall;
```

### Jika Error "Access Denied"
- Pastikan MySQL running di XAMPP
- Cek username/password MySQL di `config/database.php`
- Default XAMPP: user = `root`, password = `` (kosong)
