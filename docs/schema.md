# Database Schema
# SISURAT - Sistem Informasi Surat & Notulensi Rapat

## Entity Relationship Diagram (ERD)

```
┌─────────────────┐         ┌──────────────────┐
│     roles       │         │    divisions     │
├─────────────────┤         ├──────────────────┤
│ id              │         │ id               │
│ name*           │         │ code*            │
│ display_name    │         │ name             │
│ description     │         │ description      │
│ created_at      │         │ is_active        │
│ updated_at      │         │ created_at       │
└─────────────────┘         │ updated_at       │
        │                   └──────────────────┘
        │                            │
        │ 1                          │ 1
        │                            │
        │ ∞                          │ ∞
┌───────┴──────────────────────────┴────────┐
│              users                         │
├────────────────────────────────────────────┤
│ id                                         │
│ role_id          FK → roles.id             │
│ division_id      FK → divisions.id         │
│ name                                       │
│ email*                                     │
│ phone                                      │
│ password                                   │
│ email_verified_at                          │
│ is_active                                  │
│ remember_token                             │
│ created_at                                 │
│ updated_at                                 │
└────────────────────────────────────────────┘
        │
        │ 1
        │
        │ ∞
┌───────┴──────────────────────────────────┐
│          letter_codes                     │
├───────────────────────────────────────────┤
│ id                                        │
│ division_id      FK → divisions.id        │
│ code*                                     │
│ name                                      │
│ description                               │
│ format                                    │
│ last_number                               │
│ is_active                                 │
│ created_at                                │
│ updated_at                                │
└───────────────────────────────────────────┘
        │
        │ 1
        │
        │ ∞
┌───────┴──────────────────────────────────┐
│             letters                       │
├───────────────────────────────────────────┤
│ id                                        │
│ letter_number*                            │
│ letter_code_id   FK → letter_codes.id     │
│ division_id      FK → divisions.id        │
│ created_by       FK → users.id            │
│ type             ENUM                     │
│ subject                                   │
│ content          TEXT                     │
│ recipient                                 │
│ sender                                    │
│ letter_date                               │
│ status           ENUM                     │
│ attachment                                │
│ qr_code                                   │
│ notes            TEXT                     │
│ created_at                                │
│ updated_at                                │
└───────────────────────────────────────────┘
        │                    │
        │ 1                  │ 1
        │                    │
        │ ∞                  │ 1
        │                    │
┌───────┴───────┐   ┌────────┴─────────┐
│letter_approvals│   │    archives      │
├───────────────┤   ├──────────────────┤
│ id            │   │ id               │
│ letter_id  FK │   │ letter_id     FK │
│ approver_id FK│   │ archived_by   FK │
│ status   ENUM │   │ archive_number*  │
│ notes    TEXT │   │ storage_location │
│ approved_at   │   │ notes       TEXT │
│ created_at    │   │ archived_at      │
│ updated_at    │   │ created_at       │
└───────────────┘   │ updated_at       │
                    └──────────────────┘

┌─────────────────────────────────────────┐
│          meeting_notes                  │
├─────────────────────────────────────────┤
│ id                                      │
│ division_id      FK → divisions.id      │
│ created_by       FK → users.id          │
│ meeting_number*                         │
│ title                                   │
│ meeting_date                            │
│ start_time                              │
│ end_time                                │
│ location                                │
│ attendees        TEXT                   │
│ agenda           TEXT                   │
│ discussion       TEXT                   │
│ decisions        TEXT                   │
│ notes            TEXT                   │
│ attachment                              │
│ created_at                              │
│ updated_at                              │
└─────────────────────────────────────────┘
        │
        │ 1
        │
        │ ∞
┌───────┴──────────────────────────────────┐
│        meeting_follow_ups                │
├──────────────────────────────────────────┤
│ id                                       │
│ meeting_note_id  FK → meeting_notes.id   │
│ assigned_to      FK → users.id           │
│ assigned_by      FK → users.id           │
│ task             TEXT                    │
│ due_date                                 │
│ status           ENUM                    │
│ notes            TEXT                    │
│ completed_at                             │
│ created_at                               │
│ updated_at                               │
└──────────────────────────────────────────┘
```

---

## Table Details

### 1. roles
**Purpose:** Menyimpan daftar role pengguna dalam sistem

| Column | Type | Attributes | Description |
|--------|------|------------|-------------|
| id | BIGINT | PK, AUTO_INCREMENT | Primary key |
| name | VARCHAR(255) | UNIQUE, NOT NULL | Nama role (slug) |
| display_name | VARCHAR(255) | NOT NULL | Nama tampilan role |
| description | TEXT | NULLABLE | Deskripsi role |
| created_at | TIMESTAMP | NULLABLE | Waktu dibuat |
| updated_at | TIMESTAMP | NULLABLE | Waktu diupdate |

**Indexes:**
- PRIMARY KEY (id)
- UNIQUE KEY (name)

**Data Master:**
- admin_pusat
- atasan_divisi
- admin_divisi

---

### 2. divisions
**Purpose:** Menyimpan daftar divisi dalam organisasi

| Column | Type | Attributes | Description |
|--------|------|------------|-------------|
| id | BIGINT | PK, AUTO_INCREMENT | Primary key |
| code | VARCHAR(255) | UNIQUE, NOT NULL | Kode divisi |
| name | VARCHAR(255) | NOT NULL | Nama divisi |
| description | TEXT | NULLABLE | Deskripsi divisi |
| is_active | BOOLEAN | DEFAULT TRUE | Status aktif |
| created_at | TIMESTAMP | NULLABLE | Waktu dibuat |
| updated_at | TIMESTAMP | NULLABLE | Waktu diupdate |

**Indexes:**
- PRIMARY KEY (id)
- UNIQUE KEY (code)
- INDEX (is_active)

**Data Master:**
- LPQ - Lembaga Pendidikan Al-Quran
- SAQ - Sekolah Alam Quran
- PTD - PTD Ar Rahman

---

### 3. users
**Purpose:** Menyimpan data pengguna sistem

| Column | Type | Attributes | Description |
|--------|------|------------|-------------|
| id | BIGINT | PK, AUTO_INCREMENT | Primary key |
| role_id | BIGINT | FK, NOT NULL | Foreign key ke roles |
| division_id | BIGINT | FK, NULLABLE | Foreign key ke divisions |
| name | VARCHAR(255) | NOT NULL | Nama lengkap user |
| email | VARCHAR(255) | UNIQUE, NOT NULL | Email user |
| phone | VARCHAR(255) | NULLABLE | Nomor telepon |
| password | VARCHAR(255) | NOT NULL | Password (hashed) |
| email_verified_at | TIMESTAMP | NULLABLE | Waktu verifikasi email |
| is_active | BOOLEAN | DEFAULT TRUE | Status aktif |
| remember_token | VARCHAR(100) | NULLABLE | Remember token |
| created_at | TIMESTAMP | NULLABLE | Waktu dibuat |
| updated_at | TIMESTAMP | NULLABLE | Waktu diupdate |

**Indexes:**
- PRIMARY KEY (id)
- UNIQUE KEY (email)
- FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE RESTRICT
- FOREIGN KEY (division_id) REFERENCES divisions(id) ON DELETE RESTRICT
- INDEX (is_active)

**Business Rules:**
- Admin Pusat: division_id = NULL
- Admin Divisi & Atasan Divisi: division_id NOT NULL

---

### 4. letter_codes
**Purpose:** Menyimpan kode surat per divisi

| Column | Type | Attributes | Description |
|--------|------|------------|-------------|
| id | BIGINT | PK, AUTO_INCREMENT | Primary key |
| division_id | BIGINT | FK, NOT NULL | Foreign key ke divisions |
| code | VARCHAR(255) | UNIQUE, NOT NULL | Kode surat |
| name | VARCHAR(255) | NOT NULL | Nama kode surat |
| description | TEXT | NULLABLE | Deskripsi |
| format | VARCHAR(255) | NOT NULL | Format nomor surat |
| last_number | INT | DEFAULT 0 | Nomor terakhir |
| is_active | BOOLEAN | DEFAULT TRUE | Status aktif |
| created_at | TIMESTAMP | NULLABLE | Waktu dibuat |
| updated_at | TIMESTAMP | NULLABLE | Waktu diupdate |

**Indexes:**
- PRIMARY KEY (id)
- UNIQUE KEY (code)
- FOREIGN KEY (division_id) REFERENCES divisions(id) ON DELETE CASCADE
- INDEX (is_active)

**Format Example:**
- `{code}/{number}/{month}/{year}`
- Result: `LPQ/SK/001/IX/2026`

---

### 5. letters
**Purpose:** Menyimpan data surat (masuk & keluar)

| Column | Type | Attributes | Description |
|--------|------|------------|-------------|
| id | BIGINT | PK, AUTO_INCREMENT | Primary key |
| letter_number | VARCHAR(255) | UNIQUE, NOT NULL | Nomor surat |
| letter_code_id | BIGINT | FK, NOT NULL | Foreign key ke letter_codes |
| division_id | BIGINT | FK, NOT NULL | Foreign key ke divisions |
| created_by | BIGINT | FK, NOT NULL | Foreign key ke users |
| type | ENUM | NOT NULL | Tipe: incoming, outgoing |
| subject | VARCHAR(255) | NOT NULL | Perihal surat |
| content | TEXT | NOT NULL | Isi surat |
| recipient | VARCHAR(255) | NULLABLE | Penerima (outgoing) |
| sender | VARCHAR(255) | NULLABLE | Pengirim (incoming) |
| letter_date | DATE | NOT NULL | Tanggal surat |
| status | ENUM | DEFAULT 'draft' | Status surat |
| attachment | VARCHAR(255) | NULLABLE | Path file attachment |
| qr_code | VARCHAR(255) | NULLABLE | Path file QR code |
| notes | TEXT | NULLABLE | Catatan tambahan |
| created_at | TIMESTAMP | NULLABLE | Waktu dibuat |
| updated_at | TIMESTAMP | NULLABLE | Waktu diupdate |

**Indexes:**
- PRIMARY KEY (id)
- UNIQUE KEY (letter_number)
- FOREIGN KEY (letter_code_id) REFERENCES letter_codes(id) ON DELETE RESTRICT
- FOREIGN KEY (division_id) REFERENCES divisions(id) ON DELETE RESTRICT
- FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT
- INDEX (status)
- INDEX (letter_date)
- INDEX (type)

**ENUM Values:**
- type: `incoming`, `outgoing`
- status: `draft`, `submitted`, `approved`, `rejected`, `archived`

---

### 6. letter_approvals
**Purpose:** Menyimpan riwayat persetujuan surat

| Column | Type | Attributes | Description |
|--------|------|------------|-------------|
| id | BIGINT | PK, AUTO_INCREMENT | Primary key |
| letter_id | BIGINT | FK, NOT NULL | Foreign key ke letters |
| approver_id | BIGINT | FK, NOT NULL | Foreign key ke users |
| status | ENUM | DEFAULT 'pending' | Status approval |
| notes | TEXT | NULLABLE | Catatan approval |
| approved_at | TIMESTAMP | NULLABLE | Waktu approval |
| created_at | TIMESTAMP | NULLABLE | Waktu dibuat |
| updated_at | TIMESTAMP | NULLABLE | Waktu diupdate |

**Indexes:**
- PRIMARY KEY (id)
- FOREIGN KEY (letter_id) REFERENCES letters(id) ON DELETE CASCADE
- FOREIGN KEY (approver_id) REFERENCES users(id) ON DELETE RESTRICT
- INDEX (status)

**ENUM Values:**
- status: `pending`, `approved`, `rejected`

---

### 7. meeting_notes
**Purpose:** Menyimpan notulen rapat

| Column | Type | Attributes | Description |
|--------|------|------------|-------------|
| id | BIGINT | PK, AUTO_INCREMENT | Primary key |
| division_id | BIGINT | FK, NOT NULL | Foreign key ke divisions |
| created_by | BIGINT | FK, NOT NULL | Foreign key ke users |
| meeting_number | VARCHAR(255) | UNIQUE, NOT NULL | Nomor notulen |
| title | VARCHAR(255) | NOT NULL | Judul rapat |
| meeting_date | DATE | NOT NULL | Tanggal rapat |
| start_time | TIME | NOT NULL | Waktu mulai |
| end_time | TIME | NULLABLE | Waktu selesai |
| location | VARCHAR(255) | NOT NULL | Lokasi rapat |
| attendees | TEXT | NOT NULL | Daftar peserta |
| agenda | TEXT | NOT NULL | Agenda rapat |
| discussion | TEXT | NOT NULL | Pembahasan |
| decisions | TEXT | NULLABLE | Keputusan |
| notes | TEXT | NULLABLE | Catatan tambahan |
| attachment | VARCHAR(255) | NULLABLE | Path file attachment |
| created_at | TIMESTAMP | NULLABLE | Waktu dibuat |
| updated_at | TIMESTAMP | NULLABLE | Waktu diupdate |

**Indexes:**
- PRIMARY KEY (id)
- UNIQUE KEY (meeting_number)
- FOREIGN KEY (division_id) REFERENCES divisions(id) ON DELETE RESTRICT
- FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT
- INDEX (meeting_date)

---

### 8. meeting_follow_ups
**Purpose:** Menyimpan tindak lanjut dari rapat

| Column | Type | Attributes | Description |
|--------|------|------------|-------------|
| id | BIGINT | PK, AUTO_INCREMENT | Primary key |
| meeting_note_id | BIGINT | FK, NOT NULL | Foreign key ke meeting_notes |
| assigned_to | BIGINT | FK, NOT NULL | Foreign key ke users |
| assigned_by | BIGINT | FK, NOT NULL | Foreign key ke users |
| task | TEXT | NOT NULL | Deskripsi tugas |
| due_date | DATE | NOT NULL | Deadline |
| status | ENUM | DEFAULT 'pending' | Status tugas |
| notes | TEXT | NULLABLE | Catatan progress |
| completed_at | TIMESTAMP | NULLABLE | Waktu selesai |
| created_at | TIMESTAMP | NULLABLE | Waktu dibuat |
| updated_at | TIMESTAMP | NULLABLE | Waktu diupdate |

**Indexes:**
- PRIMARY KEY (id)
- FOREIGN KEY (meeting_note_id) REFERENCES meeting_notes(id) ON DELETE CASCADE
- FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE RESTRICT
- FOREIGN KEY (assigned_by) REFERENCES users(id) ON DELETE RESTRICT
- INDEX (status)
- INDEX (due_date)

**ENUM Values:**
- status: `pending`, `in_progress`, `completed`, `cancelled`

---

### 9. archives
**Purpose:** Menyimpan arsip surat yang sudah disetujui

| Column | Type | Attributes | Description |
|--------|------|------------|-------------|
| id | BIGINT | PK, AUTO_INCREMENT | Primary key |
| letter_id | BIGINT | FK, NOT NULL | Foreign key ke letters |
| archived_by | BIGINT | FK, NOT NULL | Foreign key ke users |
| archive_number | VARCHAR(255) | UNIQUE, NOT NULL | Nomor arsip |
| storage_location | VARCHAR(255) | NULLABLE | Lokasi penyimpanan fisik |
| notes | TEXT | NULLABLE | Catatan arsip |
| archived_at | TIMESTAMP | NOT NULL | Waktu pengarsipan |
| created_at | TIMESTAMP | NULLABLE | Waktu dibuat |
| updated_at | TIMESTAMP | NULLABLE | Waktu diupdate |

**Indexes:**
- PRIMARY KEY (id)
- UNIQUE KEY (archive_number)
- FOREIGN KEY (letter_id) REFERENCES letters(id) ON DELETE CASCADE
- FOREIGN KEY (archived_by) REFERENCES users(id) ON DELETE RESTRICT

---

## Relationships Summary

### One-to-Many Relationships
```
roles (1) ──────< users (∞)
divisions (1) ──< users (∞)
divisions (1) ──< letter_codes (∞)
divisions (1) ──< letters (∞)
divisions (1) ──< meeting_notes (∞)

letter_codes (1) ─< letters (∞)

users (1) ──< letters (∞) [via created_by]
users (1) ──< letter_approvals (∞) [via approver_id]
users (1) ──< meeting_notes (∞) [via created_by]
users (1) ──< meeting_follow_ups (∞) [via assigned_to]
users (1) ──< meeting_follow_ups (∞) [via assigned_by]
users (1) ──< archives (∞) [via archived_by]

letters (1) ──< letter_approvals (∞)

meeting_notes (1) ─< meeting_follow_ups (∞)
```

### One-to-One Relationships
```
letters (1) ──── archives (1)
```

---

## Data Integrity Rules

### Foreign Key Constraints
- `ON DELETE RESTRICT`: Mencegah penghapusan jika masih ada referensi
  - users.role_id
  - users.division_id
  - letters.letter_code_id
  - letters.division_id
  - letters.created_by
  - letter_approvals.approver_id
  - meeting_notes.division_id
  - meeting_notes.created_by
  - meeting_follow_ups.assigned_to
  - meeting_follow_ups.assigned_by
  - archives.archived_by

- `ON DELETE CASCADE`: Hapus data terkait jika parent dihapus
  - letter_codes.division_id
  - letter_approvals.letter_id
  - meeting_follow_ups.meeting_note_id
  - archives.letter_id

### Unique Constraints
- roles.name
- divisions.code
- users.email
- letter_codes.code
- letters.letter_number
- meeting_notes.meeting_number
- archives.archive_number

### Default Values
- divisions.is_active = TRUE
- users.is_active = TRUE
- letter_codes.last_number = 0
- letter_codes.is_active = TRUE
- letters.type = 'outgoing'
- letters.status = 'draft'
- letter_approvals.status = 'pending'
- meeting_follow_ups.status = 'pending'

---

**Document Version:** 1.0  
**Last Updated:** 2026  
**Database Engine:** InnoDB  
**Character Set:** utf8mb4_unicode_ci
