# PERBAIKAN FORGOT PASSWORD - DOKUMENTASI LENGKAP

## Yang Sudah Diperbaiki ✅

### 1. **Masalah Utama Ditemukan:**
   - `.env` menggunakan `MAIL_MAILER=log` (email cuma di-log, tidak dikirim)
   - `AuthController.php` di method `sendResetLink()` hanya return message, **tidak send email sama sekali**
   - Tidak ada database table untuk menyimpan reset token
   - Tidak ada Mailable class untuk email template
   - Tidak ada view untuk form reset password

### 2. **File yang Sudah Dibuat/Diubah:**

#### A. Database Migration
- **File**: `database/migrations/2026_09_23_053010_create_password_resets_table.php`
- **Fungsi**: Membuat table `password_resets` dengan kolom:
  - `email` (primary key) - email user
  - `token` (string) - token reset yang unik
  - `created_at` - timestamp kapan token dibuat

#### B. Mail Class
- **File**: `app/Mail/ResetPasswordMail.php`
- **Fungsi**: Mailable class yang menghandle pembuatan email dengan:
  - Subject: "Reset Password - SISURAT"
  - View: `emails/reset-password`
  - Data yang dikirim: email, token, dan reset URL yang bisa diklik

#### C. Email Template
- **File**: `resources/views/emails/reset-password.blade.php`
- **Fungsi**: Template HTML profesional untuk email dengan:
  - Tombol "Reset Password" yang dapat diklik
  - Link alternatif jika tombol tidak bekerja
  - Warning tentang validity (1 jam)
  - Styling yang responsive

#### D. Reset Password Form View
- **File**: `resources/views/auth/reset-password.blade.php`
- **Fungsi**: Form untuk user mengisi password baru dengan:
  - Field email (readonly)
  - Field password baru
  - Field konfirmasi password
  - Validasi client-side dan server-side

#### E. AuthController - Controller Diperbaiki
- **File**: `app/Http/Controllers/AuthController.php`
- **Method yang ditambahkan:**
  - `sendResetLink()` - Sekarang BENAR-BENAR send email menggunakan Mail::send()
  - `showResetForm($token)` - Menampilkan form reset password
  - `resetPassword()` - Memproses form reset password dan update database

#### F. Routes
- **File**: `routes/web.php`
- **Routes yang ditambahkan:**
  ```
  GET  /reset-password/{token}   → password.reset
  POST /reset-password            → password.update
  ```

#### G. Environment Config
- **File**: `.env`
- **Diubah dari:**
  ```
  MAIL_MAILER=log
  MAIL_HOST=127.0.0.1
  ```
- **Menjadi:**
  ```
  MAIL_MAILER=smtp
  MAIL_HOST=smtp.gmail.com
  MAIL_PORT=587
  MAIL_USERNAME=your-gmail@gmail.com
  MAIL_PASSWORD=your-app-password
  ```

---

## SETUP GMAIL SMTP ⚙️

### Step 1: Enable 2-Factor Authentication (Jika belum)
1. Buka https://myaccount.google.com/
2. Klik "Security" di kiri
3. Scroll ke "2-Step Verification"
4. Ikuti proses setup

### Step 2: Generate App Password
1. Buka https://myaccount.google.com/apppasswords
2. Pilih:
   - **Select app**: Mail
   - **Select device**: Windows Computer (atau device yang sesuai)
3. Google akan generate password 16 karakter
4. **COPY password tersebut**

### Step 3: Update .env
```env
MAIL_MAILER=smtp
MAIL_SCHEME=tls
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=xxxx xxxx xxxx xxxx
MAIL_FROM_ADDRESS="sisurat@example.com"
MAIL_FROM_NAME="SISURAT"
```

**PENTING**: Password adalah 16 karakter dengan spasi ditengah, PASTE EXACTLY seperti yang diberikan Google.

---

## TESTING & DEPLOYMENT 🧪

### Step 1: Clear Config Cache
```bash
php artisan config:clear
```

### Step 2: Run Migration (Ketika DB ready)
```bash
php artisan migrate
```

Ini akan membuat table `password_resets`.

### Step 3: Test Email Sending
Buat file test file `test-email.php` di root atau jalankan:
```bash
php artisan tinker
```
Kemudian jalankan:
```php
Mail::send(new App\Mail\ResetPasswordMail('test@gmail.com', 'test-token-123'));
```

### Step 4: Test Full Flow
1. Klik "Lupa Password" di login page
2. Masukkan email terdaftar
3. **CEK EMAIL INBOX** (atau SPAM folder)
4. Klik link reset password
5. Isi password baru
6. Login dengan password baru

---

## SECURITY NOTES 🔒

### Token Validity
- Token hanya berlaku **1 jam** setelah dibuat
- Setiap request password reset baru akan **menghapus token lama**
- Token hanya bisa dipakai **1 kali saja**

### Password Hashing
- Password di-hash menggunakan **bcrypt** (default Laravel)
- Tidak pernah disimpan plaintext

### Email Security
- Gunakan **TLS** untuk koneksi (sudah dikonfigurasi)
- Gmail App Password lebih aman daripada regular password
- Jangan commit password ke git (gunakan .env.example)

---

## TROUBLESHOOTING 🔧

### Email Tidak Masuk?
1. **Cek .env configuration** - Pastikan MAIL_HOST, PORT, USERNAME, PASSWORD benar
2. **Cek Gmail App Password** - Gunakan app password, bukan regular password
3. **Cek .env tidak ter-commit** - Jangan push .env ke git
4. **Run `php artisan config:clear`** - Clear config cache

### Token Sudah Expired?
- User harus klik "Lupa Password" lagi untuk generate token baru
- Token berlaku 1 jam saja

### Database Error saat Migrate?
- Pastikan MySQL server running
- Pastikan DB credentials benar di .env
- Cek apakah database `siSurat` sudah dibuat

---

## FILE CHECKLIST ✓

Pastikan semua file ini exist:

- ✅ `database/migrations/2026_09_23_053010_create_password_resets_table.php`
- ✅ `app/Mail/ResetPasswordMail.php`
- ✅ `resources/views/emails/reset-password.blade.php`
- ✅ `resources/views/auth/reset-password.blade.php`
- ✅ `app/Http/Controllers/AuthController.php` (updated)
- ✅ `routes/web.php` (updated)
- ✅ `.env` (updated)

---

## NEXT STEPS 📋

1. **Update .env** dengan Gmail credentials Anda
2. **Jalankan migration** saat database ready: `php artisan migrate`
3. **Test forgot password flow** dari login page
4. **Monitor email delivery** di Gmail App Passwords section

---

## NOTES

- Email template sudah responsive dan terlihat bagus di mobile
- Error handling sudah proper dengan try-catch
- Validasi input sudah strict
- User experience sudah user-friendly dengan message yang jelas

Kalau ada yang kurang jelas atau ada error, bilang aja bro! 🚀
