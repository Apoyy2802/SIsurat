# Product Requirements Document (PRD)
# Sistem Informasi Surat & Notulensi Rapat Ar Rahman Islamic Center

## 1. Informasi Proyek

**Nama Proyek:** SISURAT - Sistem Informasi Surat & Notulensi Rapat  
**Organisasi:** Ar Rahman Islamic Center  
**Platform:** Web Application  
**Framework:** Laravel 12  
**Tanggal Dibuat:** 2026  

---

## 2. Executive Summary

SISURAT adalah sistem informasi berbasis web yang dirancang untuk mengelola surat menyurat dan notulensi rapat di lingkungan Ar Rahman Islamic Center. Sistem ini memfasilitasi proses pembuatan, pengajuan, persetujuan, dan pengarsipan surat, serta dokumentasi dan tindak lanjut rapat.

---

## 3. Tujuan Proyek

### 3.1 Tujuan Bisnis
- Digitalisasi proses surat menyurat dan notulensi rapat
- Meningkatkan efisiensi alur persetujuan surat
- Mempermudah tracking status surat dan tindak lanjut rapat
- Menyediakan sistem arsip digital yang terstruktur
- Meningkatkan transparansi dan akuntabilitas administrasi

### 3.2 Tujuan Teknis
- Implementasi sistem role-based access control
- Generate nomor surat otomatis sesuai kode divisi
- Generate QR Code untuk validasi surat
- Menyediakan audit trail untuk setiap transaksi
- Responsive design untuk akses multi-device

---

## 4. User Roles & Responsibilities

### 4.1 Admin Pusat
**Kewenangan:**
- Mengelola seluruh user (CRUD)
- Mengelola role dan divisi
- Mengelola kode surat
- Melihat semua surat dari semua divisi
- Generate QR Code surat
- Administrasi sistem
- Akses ke semua fitur arsip

**Akses:**
- Dashboard Admin Pusat
- Manajemen User, Role, Divisi
- Manajemen Kode Surat
- Semua Surat (incoming/outgoing)
- Semua Notulensi Rapat
- Generate QR Code
- Arsip Global

### 4.2 Atasan Divisi
**Kewenangan:**
- Melihat surat divisinya
- Approve/Reject surat dari admin divisinya
- Melihat notulen rapat divisinya
- Memberikan tindak lanjut rapat
- Melihat status tindak lanjut

**Akses:**
- Dashboard Atasan Divisi
- Surat Divisi (sesuai divisinya)
- Persetujuan Surat
- Notulen Rapat Divisi
- Tindak Lanjut Rapat
- Arsip Divisi

### 4.3 Admin Divisi
**Kewenangan:**
- Membuat surat keluar
- Mencatat surat masuk
- Mengajukan surat untuk persetujuan
- Membuat notulen rapat
- Melihat status surat
- Menerima tindak lanjut rapat

**Akses:**
- Dashboard Admin Divisi
- Buat Surat Keluar
- Catat Surat Masuk
- Pengajuan Surat
- Buat Notulen Rapat
- Status Surat
- Tindak Lanjut yang Diterima
- Arsip Divisi

---

## 5. Divisi yang Dikelola

1. **LPQ** - Lembaga Pendidikan Al-Quran
2. **SAQ** - Sekolah Alam Quran
3. **PTD Ar Rahman** - PTD Ar Rahman
4. **Divisi Lainnya** - Dapat ditambahkan oleh Admin Pusat

---

## 6. Fitur Utama

### 6.1 Authentication & Authorization
- ✅ Login dengan email & password
- ✅ Remember me functionality
- ✅ Logout
- ✅ Role-based access control
- 🔄 Lupa password
- 🔄 Reset password

### 6.2 Dashboard
- Dashboard berdasarkan role
- Statistik surat (draft, submitted, approved, rejected)
- Notifikasi surat pending approval
- Daftar tindak lanjut rapat yang aktif
- Quick access menu

### 6.3 Pengelolaan User
**Admin Pusat Only**
- Tambah user baru
- Edit data user
- Nonaktifkan/aktifkan user
- Assign role dan divisi
- Reset password user

### 6.4 Pengelolaan Role
**Admin Pusat Only**
- Lihat daftar role
- Kelola permission role (jika diperlukan)

### 6.5 Pengelolaan Divisi
**Admin Pusat Only**
- Tambah divisi baru
- Edit data divisi
- Aktifkan/nonaktifkan divisi
- Lihat user per divisi

### 6.6 Pengelolaan Kode Surat
**Admin Pusat Only**
- Tambah kode surat per divisi
- Edit kode surat
- Atur format nomor surat
- Aktifkan/nonaktifkan kode surat
- Track last number

### 6.7 Surat Keluar
**Admin Divisi:**
- Buat surat keluar baru
- Pilih kode surat
- Sistem auto-generate nomor surat
- Upload attachment (opsional)
- Draft surat (save untuk dilanjutkan)
- Submit surat untuk approval

**Atasan Divisi:**
- Lihat surat pending approval
- Approve surat (dengan notes opsional)
- Reject surat (dengan alasan)
- Lihat history approval

**Admin Pusat:**
- Generate QR Code untuk surat approved
- Administrasi surat

### 6.8 Surat Masuk
**Admin Divisi:**
- Catat surat masuk
- Input data surat (nomor, tanggal, pengirim)
- Upload scan surat
- Kategorisasi surat masuk

### 6.9 Status Surat
**Semua User (sesuai akses):**
- Lihat status surat (draft, submitted, approved, rejected, archived)
- Timeline proses surat
- History persetujuan
- Download surat dengan QR Code

### 6.10 Notulensi Rapat
**Admin Divisi:**
- Buat notulen rapat baru
- Generate nomor notulen
- Input data rapat:
  - Tanggal & waktu rapat
  - Tempat rapat
  - Peserta rapat
  - Agenda rapat
  - Pembahasan
  - Keputusan
  - Notes
- Upload attachment (opsional)
- Simpan notulen

**Atasan Divisi:**
- Lihat notulen divisinya
- Tambah tindak lanjut dari notulen
- Assign task ke user
- Set deadline tindak lanjut

### 6.11 Tindak Lanjut Rapat
**Atasan Divisi:**
- Buat tindak lanjut dari notulen
- Assign ke admin divisi
- Set due date
- Track progress

**Admin Divisi:**
- Lihat tindak lanjut yang assigned
- Update status (pending, in_progress, completed)
- Tambah notes progress
- Mark as completed

### 6.12 Arsip
**Admin Pusat:**
- Arsipkan surat approved
- Generate nomor arsip
- Set lokasi penyimpanan fisik
- Export laporan arsip

**Atasan Divisi & Admin Divisi:**
- Lihat arsip divisinya
- Search & filter arsip
- Download surat dari arsip

---

## 7. Alur Proses

### 7.1 Alur Surat Keluar
```
1. Admin Divisi membuat surat
   ↓
2. Sistem generate nomor surat otomatis
   ↓
3. Surat disimpan (status: draft)
   ↓
4. Admin Divisi submit surat untuk approval
   ↓
5. Surat masuk ke Atasan Divisi (status: submitted)
   ↓
6. Atasan Divisi review surat
   ↓
7a. Approve → Status: approved
7b. Reject → Status: rejected, kembali ke Admin Divisi
   ↓
8. Admin Pusat generate QR Code (untuk surat approved)
   ↓
9. Surat dapat diarsipkan
```

### 7.2 Alur Surat Masuk
```
1. Admin Divisi menerima surat fisik/digital
   ↓
2. Admin Divisi input data surat masuk
   ↓
3. Upload scan/attachment
   ↓
4. Surat tersimpan di sistem
   ↓
5. Notifikasi ke Atasan Divisi (opsional)
```

### 7.3 Alur Notulensi Rapat
```
1. Admin Divisi membuat notulen
   ↓
2. Input data rapat & poin-poin pembahasan
   ↓
3. Notulen disimpan
   ↓
4. Atasan Divisi dapat melihat notulen
   ↓
5. Atasan Divisi buat tindak lanjut
   ↓
6. Task di-assign ke Admin Divisi
   ↓
7. Admin Divisi update progress
   ↓
8. Atasan Divisi monitoring progress
```

---

## 8. Business Rules

### 8.1 Nomor Surat
- Format: `{kode}/{number}/{month}/{year}`
- Contoh: `LPQ/SK/001/IX/2026`
- Nomor increment otomatis per kode per bulan
- Last number tersimpan di database

### 8.2 Approval Surat
- Surat hanya bisa di-approve oleh Atasan Divisi dari divisi yang sama
- Surat yang rejected dapat di-edit dan di-submit ulang
- History approval tersimpan

### 8.3 QR Code
- QR Code hanya di-generate untuk surat approved
- QR Code berisi: nomor surat, tanggal, hash validation
- Admin Pusat yang berwenang generate QR Code

### 8.4 Arsip
- Hanya surat approved yang bisa diarsipkan
- Nomor arsip unique per surat
- Lokasi penyimpanan fisik dicatat

### 8.5 Tindak Lanjut Rapat
- Hanya Atasan Divisi yang bisa assign tindak lanjut
- Due date wajib diisi
- Status otomatis "pending" saat dibuat

---

## 9. Non-Functional Requirements

### 9.1 Performance
- Response time < 2 detik untuk operasi normal
- Support concurrent user sesuai kebutuhan organisasi
- Database optimization untuk query besar

### 9.2 Security
- Password hashing (bcrypt)
- Session management
- CSRF protection
- SQL injection prevention (Eloquent ORM)
- XSS protection
- Role-based access control

### 9.3 Usability
- User-friendly interface
- Responsive design (mobile, tablet, desktop)
- Bahasa Indonesia
- Consistent navigation
- Clear error messages

### 9.4 Reliability
- Data backup mechanism
- Error logging
- Graceful error handling

### 9.5 Maintainability
- Clean code structure (MVC)
- Code documentation
- Database migration system
- Modular design

---

## 10. Success Metrics

1. **Adoption Rate:** 80% user aktif dalam 3 bulan
2. **Process Time:** Pengurangan waktu approval surat 50%
3. **Error Rate:** < 1% error dalam transaksi
4. **User Satisfaction:** Rating 4/5 dalam survey
5. **Data Accuracy:** 99% data valid dan complete

---

## 11. Future Enhancements

- 🔄 Email notification untuk approval surat
- 🔄 Mobile application
- 🔄 Digital signature
- 🔄 Advanced reporting & analytics
- 🔄 Export to PDF untuk surat & notulen
- 🔄 Template surat
- 🔄 Multi-level approval
- 🔄 API untuk integrasi eksternal
- 🔄 Real-time notification
- 🔄 Advanced search & filtering

---

## 12. Glossary

- **SISURAT:** Sistem Informasi Surat & Notulensi
- **Admin Divisi:** User yang mengelola surat di tingkat divisi
- **Atasan Divisi:** User yang menyetujui surat divisi
- **Admin Pusat:** User dengan akses penuh ke sistem
- **QR Code:** Quick Response Code untuk validasi surat
- **Approval:** Proses persetujuan surat
- **Archive:** Penyimpanan surat yang sudah disetujui
- **Follow-up:** Tindak lanjut dari hasil rapat

---

**Document Version:** 1.0  
**Last Updated:** 2026  
**Status:** Active Development
