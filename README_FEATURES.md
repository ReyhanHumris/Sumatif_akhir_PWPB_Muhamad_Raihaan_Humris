# 🎯 Fitur Lengkap Explore Sikka

Dokumentasi lengkap untuk semua fitur yang tersedia di sistem Explore Sikka.

## 📱 Halaman User (Setelah Login)

### 1. User Dashboard (`user-dashboard-full.php`)
**Fitur:**
- ✅ Tampilan statistik (Itinerary tersimpan, Destinasi favorit, Trip direncanakan)
- ✅ Tab Itinerary Tersimpan - menampilkan trip guide yang sudah disimpan
- ✅ Tab Destinasi Favorit - menampilkan destinasi yang ditandai favorit
- ✅ Tab Profil Saya - edit nama, email, dan password
- ✅ Navigasi ke Trip Guide dan Maps
- ✅ Logout

**Cara Akses:**
- Login sebagai user → otomatis redirect ke dashboard
- Atau akses langsung: `user-dashboard-full.php`

### 2. Trip Guides (`trip-guides.php`)
**Fitur:**
- ✅ List semua trip guide/itinerary yang tersedia
- ✅ Filter berdasarkan tingkat kesulitan (Easy, Medium, Hard)
- ✅ Informasi lengkap: durasi, kesulitan, harga, highlight
- ✅ Tombol simpan itinerary (hanya untuk user yang login)
- ✅ Link ke detail trip guide

**Cara Akses:**
- Dari dashboard user: klik "Jelajahi Trip Guide"
- Atau akses langsung: `trip-guides.php`

### 3. Trip Guide Detail (`trip-guide-detail.php`)
**Fitur:**
- ✅ Detail lengkap trip guide
- ✅ Rencana perjalanan per hari (itinerary timeline)
- ✅ Informasi highlight, termasuk, tidak termasuk
- ✅ Tombol simpan/unsave itinerary
- ✅ Link ke maps

**Cara Akses:**
- Dari halaman trip guides: klik "Lihat Detail"
- URL: `trip-guide-detail.php?id=[trip_id]`

## 👨‍💼 Halaman Admin

### 1. Admin Dashboard (`admin-dashboard.php`)
**Fitur:**
- ✅ Overview statistik
- ✅ Manajemen destinasi
- ✅ Manajemen itinerary
- ✅ Link ke kelola user
- ✅ Pengaturan

**Cara Akses:**
- Login sebagai admin → otomatis redirect
- Atau akses langsung: `admin-dashboard.php`

### 2. Kelola User (`admin-users.php`)
**Fitur:**
- ✅ List semua user terdaftar
- ✅ Search user berdasarkan nama atau email
- ✅ Pagination untuk banyak data
- ✅ Edit user (nama, email, password)
- ✅ Hapus user dengan konfirmasi
- ✅ Informasi tanggal registrasi

**Cara Akses:**
- Dari admin dashboard: klik "Kelola User"
- Atau akses langsung: `admin-users.php`

**Fitur CRUD:**
- **Read:** List semua user dengan search dan pagination
- **Update:** Edit user via modal popup
- **Delete:** Hapus user dengan konfirmasi

## 🗄️ Database Structure

### Tabel yang Tersedia:

1. **users** - Data user biasa
   - id, name, email, password, created_at, updated_at

2. **admins** - Data admin
   - id, name, email, password, created_at, updated_at

3. **trip_guides** - Data trip guide/itinerary
   - id, title, slug, description, duration, difficulty, price
   - image, itinerary_json, highlights, included, not_included
   - status, created_by, created_at, updated_at

4. **user_itineraries** - Itinerary yang disimpan user
   - id, user_id, trip_guide_id, saved_at

5. **user_favorites** - Destinasi favorit user
   - id, user_id, destination_name, destination_type, notes, created_at

## 🔌 API Endpoints

### User APIs (Require User Login)

1. **POST `/api/save-itinerary.php`**
   - Simpan/hapus itinerary dari tersimpan
   - Body: `{"trip_id": 1}`
   - Response: `{"success": true, "saved": true/false}`

2. **POST `/api/update-profile.php`**
   - Update profil user
   - Form data: `name`, `email`, `password` (optional)
   - Response: `{"success": true, "message": "..."}`

### Admin APIs (Require Admin Login)

1. **POST `/api/update-user.php`**
   - Update data user (admin)
   - Form data: `user_id`, `name`, `email`, `password` (optional)
   - Response: `{"success": true, "message": "..."}`

2. **POST `/api/delete-user.php`**
   - Hapus user (admin)
   - Body: `{"user_id": 1}`
   - Response: `{"success": true, "message": "..."}`

## 🚀 Setup & Installation

### 1. Setup Database
Jalankan `setup.php` di browser:
```
http://localhost/ExploreSikka/setup.php
```

Atau import manual:
- `database.sql` - Struktur utama
- `database_extensions.sql` - Tabel tambahan (trip guides, favorites)

### 2. Konfigurasi
Edit `config/database.php` sesuai setting MySQL Anda.

### 3. Test
- **User:** Login dengan `user@test.com` / `user123`
- **Admin:** Login dengan `admin@exploresikka.id` / `admin123`

## 📋 Flow Penggunaan

### Untuk User:
1. **Registrasi/Login** → `register.html` / `login.html`
2. **Dashboard** → Lihat statistik dan itinerary tersimpan
3. **Jelajahi Trip Guide** → Pilih dan simpan itinerary
4. **Lihat Detail** → Detail lengkap trip guide
5. **Simpan Itinerary** → Klik tombol bookmark
6. **Edit Profil** → Update informasi akun

### Untuk Admin:
1. **Login Admin** → `admin-login.html`
2. **Dashboard** → Overview sistem
3. **Kelola User** → List, edit, hapus user
4. **Manajemen Data** → Destinasi, itinerary (dari dashboard)

## 🎨 Design Features

- ✅ Responsive design (mobile-friendly)
- ✅ Consistent theme dengan halaman utama
- ✅ Smooth animations dan transitions
- ✅ Modern UI dengan Space Grotesk font
- ✅ Color scheme: Brand green (#1b4332), Accent yellow (#ffb703)

## 🔒 Security Features

- ✅ Password hashing dengan bcrypt
- ✅ Session management
- ✅ SQL injection protection (prepared statements)
- ✅ XSS protection (htmlspecialchars)
- ✅ Role-based access control (user vs admin)
- ✅ CSRF protection (dapat ditambahkan)

## 📝 Catatan Penting

1. **File Setup:** Hapus `setup.php` setelah setup selesai
2. **Password Default:** Ganti password default setelah pertama kali login
3. **Database:** Backup database secara berkala
4. **Session:** Pastikan folder session writable

## 🐛 Troubleshooting

**User tidak bisa login?**
- Cek koneksi database di `config/database.php`
- Pastikan tabel `users` sudah ada

**Itinerary tidak tersimpan?**
- Pastikan user sudah login
- Cek tabel `user_itineraries` di database
- Cek error di browser console (F12)

**Admin tidak bisa akses kelola user?**
- Pastikan sudah login sebagai admin
- Cek session di `config/session.php`

---

**Selamat menggunakan sistem Explore Sikka! 🎉**





