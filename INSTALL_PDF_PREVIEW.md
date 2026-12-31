# Instalasi Fitur Preview PDF Surat

## Langkah-langkah Instalasi:

### 1. Install DomPDF Library
Jalankan command berikut di terminal/PowerShell di folder project:

```bash
composer require barryvdh/laravel-dompdf
```

### 2. Publish Config (Optional)
Jika ingin customize konfigurasi PDF:

```bash
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"
```

### 3. Clear Cache
Jalankan command berikut untuk clear cache:

```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
```

## Cara Menggunakan Fitur Preview PDF:

1. Buka halaman **Buat Surat** (Admin Divisi)
2. Isi form surat:
   - Pilih Jenis Surat
   - Masukkan Perihal
   - Masukkan Tujuan (optional)
   - Pilih Tanggal Surat
   - Tulis Isi Surat
3. Klik tombol **Preview PDF** (tombol biru dengan icon mata)
4. PDF akan terbuka di tab baru browser
5. Jika sudah sesuai, klik **Simpan Draft** atau **Kirim Pengajuan**

## Fitur yang Sudah Ditambahkan:

✅ Tombol Preview PDF di form Buat Surat
✅ Generate PDF preview dari data form sebelum disimpan
✅ Validasi form sebelum preview
✅ Template PDF profesional dengan kop surat
✅ Watermark "PREVIEW" pada PDF preview
✅ PDF dibuka di tab baru (tidak download)

## Catatan:

- Preview PDF tidak menyimpan data ke database
- Nomor surat pada preview adalah nomor temporary (nomor yang akan digunakan)
- File attachment (lampiran) tidak ditampilkan di preview PDF
- Setelah preview, data form tetap ada (tidak hilang)

## Troubleshooting:

**Error: Class 'PDF' not found**
- Pastikan sudah menjalankan `composer require barryvdh/laravel-dompdf`
- Jalankan `composer dump-autoload`
- Clear cache dengan `php artisan config:clear`

**PDF tidak muncul / blank**
- Check error log di `storage/logs/laravel.log`
- Pastikan folder `storage` dan `bootstrap/cache` writable
- Coba jalankan: `php artisan storage:link`

**Preview PDF terlalu lama loading**
- DomPDF membutuhkan waktu untuk generate PDF pertama kali
- Setelah itu akan lebih cepat
- Jika masih lambat, bisa optimize template PDF

## Support:

Jika ada masalah, silakan check:
- Laravel Log: `storage/logs/laravel.log`
- Browser Console (F12) untuk error JavaScript
- Network Tab (F12) untuk check request preview PDF
