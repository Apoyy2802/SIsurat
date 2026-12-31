# SISURAT
## Sistem Informasi Surat & Notulensi Rapat Ar Rahman Islamic Center

SISURAT merupakan sistem informasi yang digunakan untuk mengelola surat menyurat,
notulensi rapat, persetujuan surat, serta tindak lanjut rapat pada Ar Rahman Islamic Center.

Sistem ini dikembangkan menggunakan framework Laravel dengan konsep MVC dan Eloquent ORM.

---

# 1. Deskripsi Sistem

Sistem SISURAT dibuat untuk menggantikan proses pengelolaan surat dan notulensi
yang sebelumnya dilakukan secara manual.

Sistem memiliki beberapa role pengguna, yaitu:

- Admin Divisi
- Atasan Divisi
- Admin Pusat

Setiap role memiliki hak akses yang berbeda sesuai dengan tugas dan tanggung jawabnya.

---

# 2. Tujuan Sistem

Tujuan dari pembangunan sistem SISURAT adalah:

1. Mempermudah proses pembuatan surat.
2. Mengelola surat masuk dan surat keluar secara digital.
3. Mengotomatisasi pembuatan nomor surat.
4. Mempermudah proses pengajuan dan persetujuan surat.
5. Menghasilkan QR Code pada surat.
6. Menyimpan notulensi rapat secara terstruktur.
7. Mempermudah pemberian dan pemantauan tindak lanjut rapat.
8. Menyediakan arsip surat dan notulen secara digital.
9. Membatasi akses sistem berdasarkan role pengguna.

---

# 3. Teknologi yang Digunakan

| Teknologi | Keterangan |
|---|---|
| Laravel | Framework Backend |
| PHP | Bahasa Pemrograman |
| MySQL | Database |
| Blade | Template Engine |
| Eloquent ORM | Pengelolaan Database |
| Bootstrap | UI Framework |
| JavaScript | Interaksi pada halaman |
| QR Code | Generate QR Code Surat |
| Git & GitHub | Version Control |

---

# 4. Role Pengguna

## 4.1 Admin Divisi

Admin Divisi bertugas mengelola surat dan notulen pada divisinya.

Fitur:

- Login
- Dashboard
- Membuat surat keluar
- Mengirim pengajuan surat
- Melihat status surat
- Mengelola surat masuk
- Membuat notulen
- Melihat notulen
- Melihat tindak lanjut
- Arsip
- Logout

---

## 4.2 Atasan Divisi

Atasan Divisi bertugas melakukan pemeriksaan dan persetujuan surat
serta memberikan tindak lanjut terhadap notulen.

Fitur:

- Login
- Dashboard
- Melihat pengajuan surat
- Menyetujui surat
- Menolak surat
- Melihat surat keluar divisi
- Melihat surat masuk divisi
- Melihat notulen
- Melihat isi notulen
- Memberikan tindak lanjut
- Logout

---

## 4.3 Admin Pusat

Admin Pusat bertugas mengelola sistem dan administrasi surat secara keseluruhan.

Fitur:

- Login
- Dashboard
- Mengelola user
- Mengelola role
- Mengelola divisi
- Mengelola kode surat
- Melihat seluruh surat
- Mengelola surat masuk
- Mengelola surat keluar
- Mengelola persetujuan
- Generate QR Code
- Mengelola notulen
- Mengelola tindak lanjut
- Arsip
- Logout

---

# 5. Alur Utama Sistem

## 5.1 Alur Surat

```text
Admin Divisi
     |
     v
Membuat Surat
     |
     v
Sistem Generate Nomor Surat
     |
     v
Surat Disimpan
     |
     v
Admin Divisi Mengirim Pengajuan
     |
     v
Atasan Divisi
     |
     +------> Tolak
     |
     +------> Setujui
                  |
                  v
             Admin Pusat
                  |
                  v
             Generate QR Code
                  |
                  v
             Surat Selesai