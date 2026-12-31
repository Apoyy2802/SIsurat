# 🔧 Troubleshooting - SISURAT

## Masalah: Dashboard Tidak Tampil Setelah Login

### Solusi 1: Clear All Cache

Jalankan command berikut satu per satu:

```bash
php artisan view:clear
php artisan config:clear
php artisan route:clear
php artisan cache:clear
```

### Solusi 2: Hard Refresh Browser

1. **Chrome/Edge**: Tekan `Ctrl + Shift + R` atau `Ctrl + F5`
2. **Firefox**: Tekan `Ctrl + Shift + R`
3. **Safari**: Tekan `Cmd + Option + R`

Atau buka **Incognito/Private Mode**:
- Chrome/Edge: `Ctrl + Shift + N`
- Firefox: `Ctrl + Shift + P`

### Solusi 3: Check Browser Console

1. Tekan `F12` untuk buka Developer Tools
2. Klik tab **Console**
3. Lihat apakah ada error JavaScript (warna merah)
4. Klik tab **Network**
5. Refresh halaman (F5)
6. Lihat apakah ada file yang gagal load (warna merah)

### Solusi 4: Check Laravel Log

Buka file: `storage/logs/laravel.log`

Lihat error paling baru di bagian bawah file.

### Solusi 5: Restart Server

1. Stop server Laravel (Ctrl + C di terminal)
2. Jalankan ulang:
```bash
php artisan serve
```

### Solusi 6: Verify Login Flow

**Test manual login:**

1. Akses: http://localhost:8000/login
2. Masukkan:
   - Email: `admin@test.com`
   - Password: `admin123`
3. Klik "Masuk"

**Yang seharusnya terjadi:**
- Redirect ke: http://localhost:8000/admin-pusat/dashboard
- Dashboard Admin Pusat tampil dengan sidebar kiri

---

## Masalah: Error 404 Not Found

### Kemungkinan Penyebab:

1. **Server belum jalan**
   ```bash
   php artisan serve
   ```

2. **Route cache error**
   ```bash
   php artisan route:clear
   php artisan route:cache
   ```

---

## Masalah: Error 500 Internal Server Error

### Cek Log Error:

```bash
# Windows PowerShell
Get-Content storage/logs/laravel.log -Tail 50

# Atau buka file di editor
notepad storage/logs/laravel.log
```

### Kemungkinan Penyebab:

1. **Database koneksi error**
   - Cek file `.env`
   - Pastikan MySQL running
   - Test koneksi:
   ```bash
   php artisan tinker --execute="DB::connection()->getPdo();"
   ```

2. **Missing dependencies**
   ```bash
   composer install
   ```

---

## Masalah: Tampilan Masih Lama (Tidak Berubah)

### Solusi:

1. **Clear browser cache TOTAL**
   - Chrome: Settings > Privacy > Clear browsing data > Cached images and files
   - Atau gunakan Incognito mode

2. **Clear Laravel view cache**
   ```bash
   php artisan view:clear
   ```

3. **Hard refresh** dengan `Ctrl + Shift + R`

4. **Gunakan browser lain** (Edge, Firefox) untuk test

---

## Masalah: Login Redirect Loop

### Solusi:

1. **Clear session**
   ```bash
   php artisan session:clear
   ```

2. **Check middleware**
   - Pastikan `CheckActiveUser` middleware tidak conflict

3. **Logout paksa via database**
   ```bash
   php artisan tinker --execute="DB::table('sessions')->truncate();"
   ```

---

## Masalah: CSS/Style Tidak Load

### Cek di Browser Console (F12):

Lihat apakah ada error loading file CSS:
- Bootstrap CSS
- Custom styles

### Solusi:

1. **Check koneksi internet** (untuk CDN Bootstrap)

2. **Test CDN link** di browser:
   - https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css

3. **Gunakan offline mode** jika internet error (download Bootstrap local)

---

## Command Berguna

### Cek Status Aplikasi

```bash
# Cek database connection
php artisan tinker --execute="echo 'DB OK: ' . (DB::connection()->getPdo() ? 'Yes' : 'No');"

# Cek jumlah user
php artisan tinker --execute="echo 'Users: ' . App\Models\User::count();"

# Cek routes
php artisan route:list

# Cek config
php artisan config:show database

# Test email (bisa kirim)
php artisan tinker --execute="echo 'Mail driver: ' . config('mail.mailer');"
```

### Clear Everything

```bash
# Clear all cache sekaligus
php artisan optimize:clear
```

### Reset Database (HATI-HATI!)

```bash
# Hanya untuk development
php artisan migrate:fresh --seed
```

---

## Test Akses Manual

### Test dengan CURL

```bash
# Test login page
curl http://localhost:8000/login

# Test dengan credential
curl -X POST http://localhost:8000/login ^
  -d "email=admin@test.com" ^
  -d "password=admin123" ^
  -d "_token=test"
```

---

## Kontak Error

Jika masih ada masalah, screenshot:

1. **Browser URL** yang sedang diakses
2. **Browser Console** (F12 > Console tab)
3. **Error message** yang muncul
4. **Laravel log** (storage/logs/laravel.log - 50 baris terakhir)

---

**Last Updated:** 2026  
**Version:** 1.0
