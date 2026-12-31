# Database Documentation
# SISURAT - Sistem Informasi Surat & Notulensi Rapat

## 1. Database Information

**Database Name:** `siSurat`  
**Database Engine:** MySQL 8.0+  
**Character Set:** utf8mb4  
**Collation:** utf8mb4_unicode_ci  
**Storage Engine:** InnoDB  

---

## 2. Database Configuration

### 2.1 Environment Configuration (.env)
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=siSurat
DB_USERNAME=root
DB_PASSWORD=
```

### 2.2 Laravel Database Config (config/database.php)
```php
'mysql' => [
    'driver' => 'mysql',
    'host' => env('DB_HOST', '127.0.0.1'),
    'port' => env('DB_PORT', '3306'),
    'database' => env('DB_DATABASE', 'siSurat'),
    'username' => env('DB_USERNAME', 'root'),
    'password' => env('DB_PASSWORD', ''),
    'charset' => 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
    'prefix' => '',
    'strict' => true,
    'engine' => 'InnoDB',
],
```

---

## 3. Migration Files

### 3.1 Urutan Migration

| No | File Name | Description | Dependencies |
|----|-----------|-------------|--------------|
| 1 | `0001_01_01_000000_create_users_table.php` | Tabel users (default Laravel) | - |
| 2 | `0001_01_01_000001_create_cache_table.php` | Tabel cache (default Laravel) | - |
| 3 | `0001_01_01_000002_create_jobs_table.php` | Tabel jobs (default Laravel) | - |
| 4 | `0001_01_01_000003_create_roles_table.php` | Tabel roles | - |
| 5 | `0001_01_01_000004_create_divisions_table.php` | Tabel divisions | - |
| 6 | `0001_01_01_000005_add_role_and_division_to_users_table.php` | Modifikasi users | roles, divisions |
| 7 | `2024_01_01_000006_create_letter_codes_table.php` | Tabel letter_codes | divisions |
| 8 | `2024_01_01_000007_create_letters_table.php` | Tabel letters | letter_codes, divisions, users |
| 9 | `2024_01_01_000008_create_letter_approvals_table.php` | Tabel letter_approvals | letters, users |
| 10 | `2024_01_01_000009_create_meeting_notes_table.php` | Tabel meeting_notes | divisions, users |
| 11 | `2024_01_01_000010_create_meeting_follow_ups_table.php` | Tabel meeting_follow_ups | meeting_notes, users |
| 12 | `2024_01_01_000011_create_archives_table.php` | Tabel archives | letters, users |

### 3.2 Migration Commands

```bash
# Run all migrations
php artisan migrate

# Run migrations with seeder
php artisan migrate --seed

# Fresh migration (drop all tables and re-migrate)
php artisan migrate:fresh

# Fresh migration with seeder
php artisan migrate:fresh --seed

# Rollback last migration
php artisan migrate:rollback

# Rollback all migrations
php artisan migrate:reset

# Show migration status
php artisan migrate:status
```

---

## 4. Seeders

### 4.1 Seeder Files

| No | File Name | Description | Data Count |
|----|-----------|-------------|------------|
| 1 | `RoleSeeder.php` | Data role | 3 rows |
| 2 | `DivisionSeeder.php` | Data divisi | 3 rows |
| 3 | `UserSeeder.php` | Data user | 7 rows |
| 4 | `LetterCodeSeeder.php` | Data kode surat | 9 rows |
| 5 | `DatabaseSeeder.php` | Orchestrator | - |

### 4.2 Seeder Execution Order

```php
// database/seeders/DatabaseSeeder.php
public function run(): void
{
    $this->call([
        RoleSeeder::class,        // 1. Roles first
        DivisionSeeder::class,    // 2. Divisions second
        UserSeeder::class,        // 3. Users (depends on roles & divisions)
        LetterCodeSeeder::class,  // 4. Letter codes (depends on divisions)
    ]);
}
```

### 4.3 Seeder Commands

```bash
# Run all seeders
php artisan db:seed

# Run specific seeder
php artisan db:seed --class=RoleSeeder

# Fresh database with seeder
php artisan migrate:fresh --seed
```

---

## 5. Master Data

### 5.1 Roles

| ID | Name | Display Name | Description |
|----|------|--------------|-------------|
| 1 | admin_divisi | Admin Divisi | Admin yang mengelola surat dan notulen di divisi |
| 2 | atasan_divisi | Atasan Divisi | Atasan yang menyetujui surat dan memberikan tindak lanjut rapat |
| 3 | admin_pusat | Admin Pusat | Admin pusat yang mengelola seluruh sistem dan generate QR Code |

### 5.2 Divisions

| ID | Code | Name | Description | Is Active |
|----|------|------|-------------|-----------|
| 1 | LPQ | Lembaga Pendidikan Al-Quran | Divisi yang mengelola pendidikan Al-Quran | TRUE |
| 2 | SAQ | Sekolah Alam Quran | Divisi yang mengelola Sekolah Alam Quran | TRUE |
| 3 | PTD | PTD Ar Rahman | Divisi PTD Ar Rahman | TRUE |

### 5.3 Users (Default)

| ID | Email | Password | Role | Division |
|----|-------|----------|------|----------|
| 1 | admin@arrahman.com | password | Admin Pusat | - |
| 2 | admin.lpq@arrahman.com | password | Admin Divisi | LPQ |
| 3 | kepala.lpq@arrahman.com | password | Atasan Divisi | LPQ |
| 4 | admin.saq@arrahman.com | password | Admin Divisi | SAQ |
| 5 | kepala.saq@arrahman.com | password | Atasan Divisi | SAQ |
| 6 | admin.ptd@arrahman.com | password | Admin Divisi | PTD |
| 7 | kepala.ptd@arrahman.com | password | Atasan Divisi | PTD |

### 5.4 Letter Codes

| ID | Division | Code | Name | Format |
|----|----------|------|------|--------|
| 1 | LPQ | LPQ/SK | Surat Keputusan LPQ | {code}/{number}/{month}/{year} |
| 2 | LPQ | LPQ/UND | Surat Undangan LPQ | {code}/{number}/{month}/{year} |
| 3 | LPQ | LPQ/PEM | Surat Pemberitahuan LPQ | {code}/{number}/{month}/{year} |
| 4 | SAQ | SAQ/SK | Surat Keputusan SAQ | {code}/{number}/{month}/{year} |
| 5 | SAQ | SAQ/UND | Surat Undangan SAQ | {code}/{number}/{month}/{year} |
| 6 | SAQ | SAQ/PEM | Surat Pemberitahuan SAQ | {code}/{number}/{month}/{year} |
| 7 | PTD | PTD/SK | Surat Keputusan PTD | {code}/{number}/{month}/{year} |
| 8 | PTD | PTD/UND | Surat Undangan PTD | {code}/{number}/{month}/{year} |
| 9 | PTD | PTD/PEM | Surat Pemberitahuan PTD | {code}/{number}/{month}/{year} |

---

## 6. Database Queries

### 6.1 Common Queries

#### Get all active users with role and division
```sql
SELECT 
    u.id,
    u.name,
    u.email,
    r.display_name as role,
    d.name as division
FROM users u
INNER JOIN roles r ON u.role_id = r.id
LEFT JOIN divisions d ON u.division_id = d.id
WHERE u.is_active = 1
ORDER BY u.name;
```

#### Get letters pending approval by division
```sql
SELECT 
    l.id,
    l.letter_number,
    l.subject,
    l.letter_date,
    u.name as created_by,
    d.name as division
FROM letters l
INNER JOIN users u ON l.created_by = u.id
INNER JOIN divisions d ON l.division_id = d.id
WHERE l.status = 'submitted'
  AND l.division_id = :division_id
ORDER BY l.created_at DESC;
```

#### Get approval history of a letter
```sql
SELECT 
    la.id,
    la.status,
    la.notes,
    la.approved_at,
    u.name as approver_name,
    r.display_name as approver_role
FROM letter_approvals la
INNER JOIN users u ON la.approver_id = u.id
INNER JOIN roles r ON u.role_id = r.id
WHERE la.letter_id = :letter_id
ORDER BY la.created_at DESC;
```

#### Get meeting follow-ups by user
```sql
SELECT 
    mf.id,
    mf.task,
    mf.due_date,
    mf.status,
    mn.title as meeting_title,
    mn.meeting_date,
    u.name as assigned_by
FROM meeting_follow_ups mf
INNER JOIN meeting_notes mn ON mf.meeting_note_id = mn.id
INNER JOIN users u ON mf.assigned_by = u.id
WHERE mf.assigned_to = :user_id
  AND mf.status != 'completed'
ORDER BY mf.due_date ASC;
```

#### Get statistics for dashboard
```sql
-- Admin Divisi Dashboard
SELECT 
    COUNT(CASE WHEN status = 'draft' THEN 1 END) as draft,
    COUNT(CASE WHEN status = 'submitted' THEN 1 END) as submitted,
    COUNT(CASE WHEN status = 'approved' THEN 1 END) as approved,
    COUNT(CASE WHEN status = 'rejected' THEN 1 END) as rejected
FROM letters
WHERE division_id = :division_id
  AND created_by = :user_id;
```

### 6.2 Query Optimization

#### Create indexes for performance
```sql
-- Index on letter status for filtering
CREATE INDEX idx_letters_status ON letters(status);

-- Index on letter date for sorting
CREATE INDEX idx_letters_date ON letters(letter_date);

-- Composite index for user division queries
CREATE INDEX idx_letters_division_status ON letters(division_id, status);

-- Index on meeting date
CREATE INDEX idx_meeting_notes_date ON meeting_notes(meeting_date);

-- Index on follow-up status and due date
CREATE INDEX idx_follow_ups_status_due ON meeting_follow_ups(status, due_date);
```

---

## 7. Database Backup & Restore

### 7.1 Backup Commands

#### MySQL Command Line
```bash
# Backup database
mysqldump -u root -p siSurat > backup_sisurat_2026_09_09.sql

# Backup with compression
mysqldump -u root -p siSurat | gzip > backup_sisurat_2026_09_09.sql.gz

# Backup structure only
mysqldump -u root -p --no-data siSurat > structure_sisurat.sql

# Backup data only
mysqldump -u root -p --no-create-info siSurat > data_sisurat.sql
```

#### Laravel Backup (using package)
```bash
# Install backup package
composer require spatie/laravel-backup

# Run backup
php artisan backup:run

# Backup database only
php artisan backup:run --only-db
```

### 7.2 Restore Commands

```bash
# Restore database
mysql -u root -p siSurat < backup_sisurat_2026_09_09.sql

# Restore from compressed backup
gunzip < backup_sisurat_2026_09_09.sql.gz | mysql -u root -p siSurat
```

### 7.3 Backup Schedule (Recommended)

| Frequency | Type | Retention |
|-----------|------|-----------|
| Daily | Full backup | 7 days |
| Weekly | Full backup | 4 weeks |
| Monthly | Full backup | 12 months |
| Before deployment | Full backup | Permanent |

---

## 8. Database Maintenance

### 8.1 Optimize Tables
```sql
-- Optimize all tables
OPTIMIZE TABLE users, roles, divisions, letter_codes, letters, 
                letter_approvals, meeting_notes, meeting_follow_ups, archives;

-- Analyze tables for query optimization
ANALYZE TABLE users, roles, divisions, letter_codes, letters, 
               letter_approvals, meeting_notes, meeting_follow_ups, archives;
```

### 8.2 Check Table Integrity
```sql
-- Check all tables
CHECK TABLE users, roles, divisions, letter_codes, letters, 
            letter_approvals, meeting_notes, meeting_follow_ups, archives;

-- Repair tables if needed
REPAIR TABLE table_name;
```

### 8.3 Clean Up Old Data

```sql
-- Archive old letters (older than 2 years and already archived)
-- This should be done carefully with proper backup

-- View old data first
SELECT COUNT(*) FROM letters 
WHERE status = 'archived' 
  AND created_at < DATE_SUB(NOW(), INTERVAL 2 YEAR);

-- Delete old sessions
DELETE FROM sessions WHERE last_activity < UNIX_TIMESTAMP(DATE_SUB(NOW(), INTERVAL 30 DAY));

-- Clean up old cache
DELETE FROM cache WHERE expiration < UNIX_TIMESTAMP();
```

### 8.4 Monitor Database Size

```sql
-- Check database size
SELECT 
    table_schema as 'Database',
    ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) as 'Size (MB)'
FROM information_schema.tables
WHERE table_schema = 'siSurat'
GROUP BY table_schema;

-- Check table sizes
SELECT 
    table_name as 'Table',
    ROUND(((data_length + index_length) / 1024 / 1024), 2) as 'Size (MB)',
    table_rows as 'Rows'
FROM information_schema.tables
WHERE table_schema = 'siSurat'
ORDER BY (data_length + index_length) DESC;
```

---

## 9. Database Security

### 9.1 User Privileges

```sql
-- Create database user
CREATE USER 'sisurat_user'@'localhost' IDENTIFIED BY 'secure_password_here';

-- Grant privileges
GRANT SELECT, INSERT, UPDATE, DELETE ON siSurat.* TO 'sisurat_user'@'localhost';

-- Flush privileges
FLUSH PRIVILEGES;

-- Revoke privileges if needed
REVOKE ALL PRIVILEGES ON siSurat.* FROM 'sisurat_user'@'localhost';
```

### 9.2 Security Best Practices

1. **Strong Password**: Gunakan password yang kuat untuk database user
2. **Limited Privileges**: Berikan privilege minimal yang dibutuhkan
3. **Remote Access**: Batasi akses remote jika tidak diperlukan
4. **Backup**: Regular backup dengan encryption
5. **Update**: Keep MySQL updated ke versi terbaru
6. **Monitoring**: Monitor database access logs

---

## 10. Troubleshooting

### 10.1 Common Issues

#### Connection Error
```
SQLSTATE[HY000] [2002] Connection refused
```
**Solution:**
- Check if MySQL service is running
- Verify DB_HOST, DB_PORT in .env
- Check firewall settings

#### Foreign Key Constraint Error
```
SQLSTATE[23000]: Integrity constraint violation
```
**Solution:**
- Check migration order
- Ensure parent records exist before inserting child records
- Use `migrate:fresh` for development

#### Character Set Issues
```
Incorrect string value: '\xF0\x9F...'
```
**Solution:**
- Ensure database charset is utf8mb4
- Check table charset: `SHOW CREATE TABLE table_name;`
- Alter table: `ALTER TABLE table_name CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`

### 10.2 Database Reset

```bash
# Development: Reset everything
php artisan migrate:fresh --seed

# Production: Be careful!
# 1. Backup first
mysqldump -u root -p siSurat > backup_before_reset.sql

# 2. Reset (use with caution)
php artisan migrate:fresh --seed --force
```

---

## 11. Performance Monitoring

### 11.1 Slow Query Log

```sql
-- Enable slow query log
SET GLOBAL slow_query_log = 'ON';
SET GLOBAL long_query_time = 2;
SET GLOBAL slow_query_log_file = '/var/log/mysql/slow-query.log';

-- View slow queries
SELECT * FROM mysql.slow_log ORDER BY query_time DESC LIMIT 10;
```

### 11.2 Database Connections

```sql
-- Show current connections
SHOW PROCESSLIST;

-- Show max connections
SHOW VARIABLES LIKE 'max_connections';

-- Show current connection count
SHOW STATUS LIKE 'Threads_connected';
```

---

**Document Version:** 1.0  
**Last Updated:** 2026  
**Database Version:** MySQL 8.0+  
**Maintenance Schedule:** Weekly optimization, Daily backup
