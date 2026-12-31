# 🔐 Login Credentials - SISURAT

## Akun untuk Testing

Berikut adalah akun yang dapat digunakan untuk login ke sistem SISURAT:

---

## 👨‍💼 Admin Pusat

**Email:** `admin@test.com`  
**Password:** `admin123`  
**Role:** Admin Pusat  
**Divisi:** -  
**Akses:** Full access ke seluruh sistem

**Dashboard:** http://localhost:8000/admin-pusat/dashboard

---

## 📝 Admin Divisi

### 1. Admin LPQ
**Email:** `adminlpq@test.com`  
**Password:** `admin123`  
**Role:** Admin Divisi  
**Divisi:** LPQ (Lembaga Pendidikan Al-Quran)

**Dashboard:** http://localhost:8000/admin-divisi/dashboard

---

### 2. Admin SAQ
**Email:** `adminsaq@test.com`  
**Password:** `admin123`  
**Role:** Admin Divisi  
**Divisi:** SAQ (Sekolah Alam Quran)

**Dashboard:** http://localhost:8000/admin-divisi/dashboard

---

### 3. Admin PTD
**Email:** `adminptd@test.com`  
**Password:** `admin123`  
**Role:** Admin Divisi  
**Divisi:** PTD (PTD Ar Rahman)

**Dashboard:** http://localhost:8000/admin-divisi/dashboard

---

## 👔 Atasan Divisi

### 1. Kepala LPQ
**Email:** `atasanlpq@test.com`  
**Password:** `atasan123`  
**Role:** Atasan Divisi  
**Divisi:** LPQ (Lembaga Pendidikan Al-Quran)

**Dashboard:** http://localhost:8000/atasan-divisi/dashboard

---

### 2. Kepala SAQ
**Email:** `atasansaq@test.com`  
**Password:** `atasan123`  
**Role:** Atasan Divisi  
**Divisi:** SAQ (Sekolah Alam Quran)

**Dashboard:** http://localhost:8000/atasan-divisi/dashboard

---

### 3. Kepala PTD
**Email:** `atasanptd@test.com`  
**Password:** `atasan123`  
**Role:** Atasan Divisi  
**Divisi:** PTD (PTD Ar Rahman)

**Dashboard:** http://localhost:8000/atasan-divisi/dashboard

---

## 📊 Ringkasan Akun

| No | Email | Password | Role | Divisi |
|----|-------|----------|------|---------|
| 1 | admin@test.com | admin123 | Admin Pusat | - |
| 2 | adminlpq@test.com | admin123 | Admin Divisi | LPQ |
| 3 | atasanlpq@test.com | atasan123 | Atasan Divisi | LPQ |
| 4 | adminsaq@test.com | admin123 | Admin Divisi | SAQ |
| 5 | atasansaq@test.com | atasan123 | Atasan Divisi | SAQ |
| 6 | adminptd@test.com | admin123 | Admin Divisi | PTD |
| 7 | atasanptd@test.com | atasan123 | Atasan Divisi | PTD |

---

## 🚀 Cara Login

1. **Buka browser** dan akses: http://localhost:8000/login
2. **Masukkan email** sesuai dengan role yang ingin dicoba
3. **Masukkan password** (admin123 atau atasan123)
4. **Klik tombol "Masuk"**
5. **Sistem akan redirect** ke dashboard sesuai role

---

## 🔄 Cara Menjalankan Server

Jika server belum running, jalankan command berikut:

```bash
# Terminal 1 - Laravel Server
php artisan serve

# Terminal 2 - Vite (jika menggunakan Vite)
npm run dev
```

Kemudian akses: **http://localhost:8000**

---

## ⚠️ Catatan Penting

1. **Password ini hanya untuk development/testing**
2. Untuk production, gunakan password yang lebih kuat
3. Semua akun sudah aktif (is_active = true)
4. Email sudah terverifikasi (email_verified_at)

---

## 🔧 Troubleshooting

### Tidak bisa login?

1. **Cek database sudah terisi:**
   ```bash
   php artisan tinker --execute="echo App\Models\User::count();"
   ```
   Harus muncul angka 7

2. **Jika masih kosong, jalankan seeder:**
   ```bash
   php artisan db:seed
   ```

3. **Clear cache:**
   ```bash
   php artisan cache:clear
   php artisan config:clear
   php artisan route:clear
   ```

4. **Cek koneksi database** di file `.env`:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=siSurat
   DB_USERNAME=root
   DB_PASSWORD=
   ```

---

## 📞 Support

Jika masih ada masalah, cek:
- Console browser (F12) untuk error JavaScript
- `storage/logs/laravel.log` untuk error PHP
- MySQL error log untuk error database

---

**Last Updated:** 2026  
**System:** SISURAT v1.0  
**Environment:** Development
