# Panduan Setup Sistem Login Explore Sikka

Panduan lengkap untuk mengatur sistem login PHP dengan database terpisah untuk admin dan user.

## 📋 Persyaratan

- PHP 7.4 atau lebih tinggi
- MySQL/MariaDB
- Web server (Apache/Nginx) atau Laragon/XAMPP/WAMP
- Extension PHP: `mysqli`, `session`

## 🗄️ Langkah 1: Setup Database

### 1.1 Setup Otomatis (RECOMMENDED)

**Cara Termudah:**
1. Pastikan web server (Laragon/XAMPP) sudah berjalan
2. Buka browser dan akses: `http://localhost/ExploreSikka/setup.php`
3. Klik tombol "🚀 Jalankan Setup"
4. Tunggu hingga muncul pesan sukses
5. **PENTING:** Hapus file `setup.php` setelah setup selesai!

### 1.2 Setup Manual (Alternatif)

**Via phpMyAdmin:**
1. Buka phpMyAdmin
2. Pilih database `exploresikka_db` (atau buat baru)
3. Klik tab "Import"
4. Pilih file `database.sql`
5. Klik "Go"

**Via Command Line:**
```bash
mysql -u root -p exploresikka_db < database.sql
```

### 1.3 Verifikasi Database

Setelah setup, pastikan ada 2 tabel:
- `users` - untuk user biasa
- `admins` - untuk admin

## ⚙️ Langkah 2: Konfigurasi Database

Edit file `config/database.php` dan sesuaikan dengan setting database Anda:

```php
define('DB_HOST', 'localhost');  // Host database
define('DB_USER', 'root');        // Username database
define('DB_PASS', '');            // Password database (kosongkan jika tidak ada)
define('DB_NAME', 'exploresikka_db'); // Nama database
```

**Untuk Laragon:**
- DB_HOST: `localhost`
- DB_USER: `root`
- DB_PASS: (kosong)
- DB_NAME: `exploresikka_db`

**Untuk XAMPP:**
- DB_HOST: `localhost`
- DB_USER: `root`
- DB_PASS: (kosong)
- DB_NAME: `exploresikka_db`

## 🔐 Langkah 3: Akun Default

Setelah import database, akun default sudah tersedia:

### Akun Admin:
- **Email:** `admin@exploresikka.id`
- **Password:** `admin123`

### Akun User (untuk testing):
- **Email:** `user@test.com`
- **Password:** `user123`

⚠️ **PENTING:** Ganti password default setelah setup pertama kali!

## 📁 Struktur File

```
ExploreSikka/
├── config/
│   ├── database.php      # Koneksi database
│   └── session.php      # Session management
├── auth/
│   ├── register.php     # Handler registrasi user
│   ├── login.php        # Handler login user
│   ├── admin-login.php  # Handler login admin
│   └── logout.php       # Handler logout
├── register.html        # Halaman registrasi
├── login.html           # Halaman login user
├── admin-login.html     # Halaman login admin
├── user-dashboard-full.php   # Dashboard user (setelah login)
├── admin-dashboard.html # Dashboard admin
├── database.sql         # Struktur database
└── SETUP_GUIDE.md       # File ini
```

## 🚀 Langkah 4: Testing

### 4.1 Test Registrasi User

1. Buka `register.html` di browser
2. Isi form:
   - Nama: Nama Anda
   - Email: email@baru.com
   - Password: minimal 6 karakter
   - Konfirmasi Password: sama dengan password
3. Klik "Daftar sekarang"
4. Jika berhasil, akan redirect ke `user-dashboard-full.php`

### 4.2 Test Login User

1. Buka `login.html`
2. Masukkan email dan password yang sudah didaftarkan
3. Klik "Masuk sekarang"
4. Jika berhasil, akan redirect ke `user-dashboard-full.php` dan menampilkan nama user

### 4.3 Test Login Admin

1. Buka `admin-login.html`
2. Masukkan:
   - Email: `admin@exploresikka.id`
   - Password: `admin123`
3. Klik "Masuk Dashboard"
4. Jika berhasil, akan redirect ke `admin-dashboard.html`

## 🔒 Keamanan

### Mengganti Password Default

Untuk mengganti password admin, jalankan query ini di phpMyAdmin:

```sql
-- Ganti 'password_baru' dengan password yang diinginkan
UPDATE admins 
SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' 
WHERE email = 'admin@exploresikka.id';
```

Atau gunakan script PHP untuk generate hash:

```php
<?php
echo password_hash('password_baru', PASSWORD_DEFAULT);
?>
```

## 🐛 Troubleshooting

### Error: "Connection failed"

**Solusi:**
1. Pastikan MySQL service berjalan
2. Cek konfigurasi di `config/database.php`
3. Pastikan database `exploresikka_db` sudah dibuat

### Error: "Table doesn't exist"

**Solusi:**
1. Pastikan sudah import `database.sql`
2. Cek apakah tabel `users` dan `admins` ada di database

### Error: "Access denied for user"

**Solusi:**
1. Cek username dan password database di `config/database.php`
2. Pastikan user MySQL punya akses ke database

### Form tidak submit / tidak ada response

**Solusi:**
1. Buka Developer Tools (F12) di browser
2. Cek tab Console untuk error JavaScript
3. Cek tab Network untuk melihat request ke PHP
4. Pastikan path ke `auth/` folder benar

### Session tidak bekerja

**Solusi:**
1. Pastikan `session_start()` dipanggil di awal
2. Cek apakah folder session writable
3. Pastikan tidak ada output sebelum `session_start()`

## 📝 Catatan Penting

1. **Password Hashing:** Sistem menggunakan `password_hash()` dengan algoritma bcrypt
2. **Session:** Session disimpan di server, aman dari XSS
3. **Separasi Admin/User:** Admin dan user menggunakan tabel terpisah
4. **Validasi:** Email dan password divalidasi di server dan client

## 🎯 Fitur yang Tersedia

✅ Registrasi user baru
✅ Login user dengan validasi
✅ Login admin terpisah
✅ Session management
✅ Logout
✅ Dashboard user dengan nama user
✅ Dashboard admin
✅ Password hashing (bcrypt)
✅ Validasi form
✅ Pesan error/success

## 📞 Bantuan

Jika ada masalah, cek:
1. Error log PHP
2. Error log MySQL
3. Browser console (F12)
4. Network tab di browser developer tools

---

**Selamat! Sistem login Anda sudah siap digunakan! 🎉**

