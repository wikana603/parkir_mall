
# 🚀 Panduan Hosting & Upload ke GitHub

Karena aplikasi ini menggunakan **PHP & MySQL**, Anda **tidak bisa** menjalankannya secara langsung di **GitHub Pages** (GitHub Pages hanya untuk web statis seperti HTML, CSS, & JS).

Namun, Anda sangat disarankan untuk meng-upload kode ke GitHub sebagai backup dan portofolio. Untuk membuat web ini online, Anda perlu layanan hosting yang mendukung PHP & MySQL.

---

## 1️⃣ Upload Kode ke GitHub (Backup/Portofolio)

Ikuti langkah-langkah ini untuk menyimpan kode Anda di GitHub:

1.  **Buat Repository Baru di GitHub**
    *   Login ke [github.com](https://github.com)
    *   Klik tombol **+** di pojok kanan atas -> **New repository**
    *   Nama repository: `parkir-mall` (contoh)
    *   Jangan centang "Add a README file" (karena sudah ada di lokal)
    *   Klik **Create repository**

2.  **Upload Codingan dari Laptop**
    Buka terminal (Command Prompt atau Git Bash) di folder project `c:\xampp\htdocs\parkir_mall`, lalu ketik perintah berikut satu per satu:

    ```bash
    git init
    git add .
    git commit -m "Upload pertama aplikasi parkir mall"
    git branch -M main
    git remote add origin https://github.com/USERNAME_ANDA/parkir-mall.git
    git push -u origin main
    ```
    *(Ganti `USERNAME_ANDA` dengan username GitHub Anda sesuai link yang muncul di browser)*

---

## 2️⃣ Cara Membuat Web Online (Hosting Gratis)

Agar aplikasi bisa diakses orang lain, Anda perlu hosting PHP & MySQL. Berikut rekomendasi gratis untuk belajar:

### Opsi A: 000webhost / InfinityFree (Paling Mudah)
Layanan ini gratis dan mendukung PHP + MySQL.
1.  Daftar di [000webhost.com](https://id.000webhost.com/) atau [infinityfree.net](https://infinityfree.net/)
2.  Buat database MySQL baru di panel hosting mereka.
3.  **Import Database**: Buka phpMyAdmin di hosting, lalu import file `database/parkir_mall.sql`.
4.  **Upload File**: Gunakan File Manager di hosting untuk upload semua file dalam folder `parkir_mall`.
5.  **Konfigurasi**: Edit file `config/database.php` di hosting, sesuaikan dengan detail database baru (bukan `root` dan kosong lagi).

### Opsi B: Railway / Render (Lebih Modern tapi Rumit)
Cocok jika Anda familiar dengan Docker atau deploy dari GitHub, tapi setup database MySQL-nya kadang berbayar atau trial.

---

## 💡 Kesimpulan
- **GitHub**: Hanya untuk simpan kode (seperti Google Drive khusus programmer).
- **Hosting (000webhost/dll)**: Tempat agar web bisa jalan dan dibuka orang lain.

Semoga berhasil! 🚀
