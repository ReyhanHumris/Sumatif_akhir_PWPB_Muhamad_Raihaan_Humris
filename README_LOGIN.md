# 🚀 Quick Start - Sistem Login Explore Sikka

## Setup Cepat (5 Menit)

### 1. Jalankan Setup Otomatis
Buka browser dan akses:
```
http://localhost/ExploreSikka/setup.php
```
Klik tombol "🚀 Jalankan Setup"

### 2. Akun Default

**Admin:**
- Email: `admin@exploresikka.id`
- Password: `admin123`

**User (Testing):**
- Email: `user@test.com`
- Password: `user123`

### 3. Test Login

1. **User Login:** Buka `login.html` → Login → Akan muncul nama user di dashboard
2. **Admin Login:** Buka `admin-login.html` → Login → Dashboard admin
3. **Registrasi:** Buka `register.html` → Daftar → Otomatis login

### 4. Hapus Setup File
Setelah setup selesai, **hapus file `setup.php`** untuk keamanan!

---

## 📁 File Penting

- `setup.php` - Setup database otomatis (hapus setelah digunakan)
- `config/database.php` - Konfigurasi database
- `auth/` - Handler login, register, logout
- `user-dashboard-full.php` - Dashboard user (menampilkan nama)
- `admin-dashboard.php` - Dashboard admin

## ⚠️ Troubleshooting

**Error koneksi database?**
- Edit `config/database.php` sesuai setting MySQL Anda
- Pastikan MySQL service berjalan

**Form tidak submit?**
- Buka Developer Tools (F12) → Console
- Cek apakah ada error JavaScript

**Session tidak bekerja?**
- Pastikan `session_start()` dipanggil
- Cek folder session writable

---

Lihat `SETUP_GUIDE.md` untuk panduan lengkap!

