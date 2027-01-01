# Panduan Deploy SISURAT di Vercel (Production)

Repository ini sudah dikonfigurasi agar berjalan mulus di Vercel Serverless (`vercel-php@0.7.4` / PHP 8.3) tanpa error read-only filesystem, mixed-content HTTPS, atau kehilangan file upload / QR Code.

---

## 1. Rekomendasi Database Production: PostgreSQL Serverless (Neon / Supabase)

Vercel bersifat **serverless** dan **ephemeral** (filesystem read-only selain `/tmp` yang terhapus saat cold start), sehingga SQLite lokal **tidak bisa** dipakai di production Vercel.

Pilihan terbaik yang kompatibel penuh dengan konfigurasi repo ini:

1. **Neon PostgreSQL (Rekomendasi utama — integrasi native Vercel Marketplace)**
   - Bisa dibuat langsung dari tab **Storage -> Create Database -> Neon** di Vercel Dashboard.
   - Vercel otomatis menyuntikkan `DATABASE_URL` / `POSTGRES_URL` ke Environment Variables.
   - Gratis (free tier 0.5 GB), serverless connection pooling, cepat untuk cold start PHP.
2. **Supabase PostgreSQL (Alternatif dengan Table Editor UI)**
   - Gratis (free tier 500 MB) + memiliki **Table Editor** visual untuk melihat langsung baris data yang masuk ke tabel `letters`, `users`, `meeting_notes`, `stored_files`, dll.
   - **PENTING untuk Vercel (IPv4):** Jangan pakai *Direct connection* (`db.<ref>.supabase.co:5432`) karena free tier Direct connection memakai IPv6 saja. Gunakan **Session Pooler (`:5432`)** atau **Transaction Pooler (`:6543`)** dari menu **Connect -> Connection String -> URI** (`aws-0-<region>.pooler.supabase.com`). `config/database.php` sudah otomatis menangani prepared statements jika memakai port `6543`.

> **Catatan:** `config/database.php` sudah dikonfigurasi untuk otomatis memakai driver `pgsql` saat `DATABASE_URL`, `POSTGRES_URL`, atau environment `VERCEL` aktif, serta mendukung `DB_URL` / `DATABASE_URL` / `POSTGRES_URL`. Lampiran file & QR Code juga otomatis disimpan ke tabel `stored_files` di database sehingga **tidak hilang** di lingkungan serverless Vercel.

---

## 2. Environment Variables Wajib di Vercel Dashboard

Di Vercel Project -> **Settings -> Environment Variables**, tambahkan:

| Variable | Contoh / Cara Generate | Keterangan |
|---|---|---|
| `APP_KEY` | `base64:...` | Generate dengan `php artisan key:generate --show` (atau `node -e "console.log('base64:'+require('crypto').randomBytes(32).toString('base64'))"`) |
| `APP_URL` | `https://nama-project.vercel.app` | URL production Vercel Anda (tanpa trailing slash) |
| `APP_NAME` | `SISURAT` | Nama aplikasi |
| `DB_CONNECTION` | `pgsql` | Driver database PostgreSQL |
| `DATABASE_URL` | `postgresql://user:pass@host/db?sslmode=require` | Otomatis terisi jika memakai integrasi Neon di Vercel |
| `SETUP_TOKEN` | string acak rahasia, mis. `rahasia-setup-2027` | Untuk menjalankan migrate & seed sekali lewat `/system/setup` (hapus env var ini setelah selesai!) |

---

## 3. Inisialisasi Tabel & Data Awal (Migrate + Seed)

Setelah deploy pertama selesai di Vercel:

### Opsi A — Langsung lewat Endpoint Setup (tanpa perlu PHP lokal)
Buka di browser atau jalankan `curl`:
```bash
curl "https://NAMA-PROJECT.vercel.app/system/setup?token=TOKEN_SETUP_ANDA"
```
Endpoint ini akan:
1. Menjalankan `php artisan migrate --force` (membuat seluruh tabel termasuk `users`, `divisions`, `letter_codes`, `letters`, `meeting_notes`, `stored_files`, dll).
2. Jika tabel `users` masih kosong, otomatis menjalankan `php artisan db:seed --force` (membuat 3 role, 3 divisi, 7 akun default, kode surat, dan sample surat).
3. Setelah sukses, **hapus `SETUP_TOKEN`** dari Vercel Environment Variables (endpoint `/system/setup` otomatis nonaktif / 404 saat `SETUP_TOKEN` kosong).

### Opsi B — Dari Terminal Lokal
```bash
DATABASE_URL="postgresql://..." DB_CONNECTION=pgsql php artisan migrate --force --seed
```

---

## 4. Cara Membuktikan Data Production Masuk ke Database

1. **Cek Endpoint Verifikasi DB (`/health`) sebelum membuat data:**
   Buka `https://NAMA-PROJECT.vercel.app/health`.
   Respons JSON akan menampilkan status koneksi PostgreSQL langsung dan jumlah baris di setiap tabel:
   ```json
   {
     "ok": true,
     "database": { "connected": true, "driver": "pgsql", "tables_ready": true },
     "counts": {
       "users": 7,
       "divisions": 3,
       "letters": 17,
       "meeting_notes": 0,
       "stored_files": 0
     },
     "latest_letter": { "id": 17, "letter_number": "LPQ/PEM/017/07/2026", ... }
   }
   ```
2. **Lakukan transaksi nyata di aplikasi production:**
   - Login sebagai Admin Divisi (`adminlpq@test.com` / `admin123`), buat surat baru (plus lampiran opsional) dan kirim pengajuan.
   - Login sebagai Atasan Divisi (`atasanlpq@test.com` / `atasan123`) atau Admin Pusat (`admin@test.com` / `admin123`), lalu **Setujui** surat tersebut (QR Code otomatis dibuat dan disimpan ke `stored_files`).
3. **Bukti data benar-benar tersimpan di DB:**
   - Refresh `https://NAMA-PROJECT.vercel.app/health`: angka `letters`, `letter_approvals`, dan `stored_files` akan bertambah, dan `latest_letter` menampilkan nomor surat terbaru yang baru Anda buat.
   - Buka **Neon SQL Editor / Tables** atau **Supabase Table Editor** -> tabel `letters`, `letter_approvals`, `stored_files` akan menampilkan baris baru secara permanen (tetap ada meskipun di-refresh atau serverless cold-start).
   - Scan / buka URL QR Code (`/letter/verify/{id}`) dan Cetak PDF surat untuk memastikan QR & lampiran terbaca normal.
