# System Architecture
# SISURAT - Sistem Informasi Surat & Notulensi Rapat

## 1. Overview

SISURAT menggunakan arsitektur **Monolithic MVC (Model-View-Controller)** berbasis Laravel 12 dengan pola desain yang terstruktur dan modular.

---

## 2. Technology Stack

### 2.1 Backend
- **Framework:** Laravel 12
- **Language:** PHP 8.2+
- **Database:** MySQL 8.0+
- **ORM:** Eloquent
- **Authentication:** Laravel Built-in Auth
- **Session:** Database-based session

### 2.2 Frontend
- **Template Engine:** Blade
- **CSS Framework:** Bootstrap 5.3
- **JavaScript:** Vanilla JS + Alpine.js (optional)
- **Icons:** Bootstrap Icons / SVG

### 2.3 Additional Libraries
- **QR Code:** simplesoftwareio/simple-qrcode
- **PDF Generation:** barryvdh/laravel-dompdf (future)
- **Excel Export:** maatwebsite/laravel-excel (future)

### 2.4 Development Tools
- **Package Manager:** Composer (PHP), NPM (JS)
- **Build Tool:** Vite
- **Version Control:** Git

---

## 3. Architecture Pattern

### 3.1 MVC Pattern

```
┌─────────────────────────────────────────────────────┐
│                   USER INTERFACE                     │
│              (Browser - Blade Views)                 │
└─────────────────────────────────────────────────────┘
                          ↕
┌─────────────────────────────────────────────────────┐
│                    CONTROLLER                        │
│  - AuthController                                    │
│  - AdminPusatController                              │
│  - AtasanDivisiController                            │
│  - AdminDivisiController                             │
│  - LetterController                                  │
│  - MeetingNoteController                             │
│  - etc.                                              │
└─────────────────────────────────────────────────────┘
                          ↕
┌─────────────────────────────────────────────────────┐
│                   SERVICE LAYER                      │
│  - LetterService                                     │
│  - ApprovalService                                   │
│  - QRCodeService                                     │
│  - ArchiveService                                    │
│  - NotificationService                               │
└─────────────────────────────────────────────────────┘
                          ↕
┌─────────────────────────────────────────────────────┐
│                      MODEL                           │
│  - User                                              │
│  - Role                                              │
│  - Division                                          │
│  - Letter                                            │
│  - LetterApproval                                    │
│  - MeetingNote                                       │
│  - etc.                                              │
└─────────────────────────────────────────────────────┘
                          ↕
┌─────────────────────────────────────────────────────┐
│                    DATABASE                          │
│                   MySQL 8.0+                         │
└─────────────────────────────────────────────────────┘
```

---

## 4. Directory Structure

```
SISURAT/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/          # Request handling
│   │   │   ├── AuthController.php
│   │   │   ├── AdminPusatController.php
│   │   │   ├── AtasanDivisiController.php
│   │   │   ├── AdminDivisiController.php
│   │   │   ├── UserController.php
│   │   │   ├── DivisionController.php
│   │   │   ├── LetterCodeController.php
│   │   │   ├── LetterController.php
│   │   │   ├── MeetingNoteController.php
│   │   │   └── ArchiveController.php
│   │   │
│   │   ├── Middleware/           # Request filtering
│   │   │   ├── RoleMiddleware.php
│   │   │   └── CheckActiveUser.php
│   │   │
│   │   └── Requests/             # Form validation
│   │       ├── LoginRequest.php
│   │       ├── UserRequest.php
│   │       ├── LetterRequest.php
│   │       └── MeetingNoteRequest.php
│   │
│   ├── Models/                   # Database entities
│   │   ├── User.php
│   │   ├── Role.php
│   │   ├── Division.php
│   │   ├── LetterCode.php
│   │   ├── Letter.php
│   │   ├── LetterApproval.php
│   │   ├── MeetingNote.php
│   │   ├── MeetingFollowUp.php
│   │   └── Archive.php
│   │
│   └── Services/                 # Business logic
│       ├── LetterService.php
│       ├── ApprovalService.php
│       ├── QRCodeService.php
│       ├── ArchiveService.php
│       └── NotificationService.php
│
├── database/
│   ├── migrations/               # Database schema
│   ├── seeders/                  # Sample data
│   └── factories/                # Test data generators
│
├── resources/
│   ├── views/                    # Blade templates
│   │   ├── auth/
│   │   │   └── login.blade.php
│   │   ├── layouts/
│   │   │   ├── app.blade.php
│   │   │   └── guest.blade.php
│   │   ├── admin-pusat/
│   │   ├── atasan-divisi/
│   │   └── admin-divisi/
│   │
│   ├── css/                      # Styles
│   └── js/                       # Scripts
│
├── routes/
│   ├── web.php                   # Web routes
│   ├── api.php                   # API routes (future)
│   └── console.php               # CLI commands
│
├── public/                       # Public assets
│   ├── uploads/                  # User uploads
│   │   ├── letters/
│   │   ├── meetings/
│   │   └── qrcodes/
│   └── assets/
│
├── storage/                      # Generated files
│   ├── app/
│   ├── logs/
│   └── framework/
│
├── tests/                        # Automated tests
│   ├── Feature/
│   └── Unit/
│
└── docs/                         # Documentation
    ├── prd.md
    ├── architecture.md
    ├── schema.md
    ├── database.md
    └── design.md
```

---

## 5. Layer Responsibilities

### 5.1 Controller Layer
**Tanggung Jawab:**
- Menerima HTTP request
- Validasi input (via Form Request)
- Memanggil Service Layer
- Mengembalikan response (view/JSON)

**Tidak Boleh:**
- Business logic kompleks
- Direct database query
- Data manipulation

**Contoh:**
```php
public function store(LetterRequest $request)
{
    $letter = $this->letterService->createLetter($request->validated());
    
    return redirect()
        ->route('letters.show', $letter)
        ->with('success', 'Surat berhasil dibuat');
}
```

### 5.2 Service Layer
**Tanggung Jawab:**
- Business logic
- Data processing
- Transaction management
- Orchestrate multiple models

**Contoh:**
```php
public function createLetter(array $data): Letter
{
    return DB::transaction(function () use ($data) {
        // Generate nomor surat
        $letterNumber = $this->generateLetterNumber($data['letter_code_id']);
        
        // Create letter
        $letter = Letter::create([...$data, 'letter_number' => $letterNumber]);
        
        // Update last number
        $this->updateLastNumber($data['letter_code_id']);
        
        return $letter;
    });
}
```

### 5.3 Model Layer
**Tanggung Jawab:**
- Database interaction
- Eloquent relationships
- Attribute casting
- Query scopes
- Model events

**Contoh:**
```php
class Letter extends Model
{
    protected $fillable = [...];
    
    protected function casts(): array
    {
        return ['letter_date' => 'date'];
    }
    
    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }
    
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }
}
```

### 5.4 Request Layer
**Tanggung Jawab:**
- Input validation
- Authorization check
- Custom validation messages

**Contoh:**
```php
class LetterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->can('create', Letter::class);
    }
    
    public function rules(): array
    {
        return [
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
            // ...
        ];
    }
}
```

---

## 6. Request Flow

### 6.1 Authentication Flow
```
1. User → POST /login (email, password)
   ↓
2. AuthController@login
   ↓
3. LoginRequest validation
   ↓
4. Auth::attempt()
   ↓
5. Check user is_active
   ↓
6. Redirect based on role
   ↓
7. Dashboard View
```

### 6.2 Create Letter Flow
```
1. Admin Divisi → POST /letters (form data)
   ↓
2. RoleMiddleware check (admin_divisi)
   ↓
3. LetterController@store
   ↓
4. LetterRequest validation
   ↓
5. LetterService@createLetter
   │  ├─ Generate letter number
   │  ├─ Save to database
   │  └─ Update last_number
   ↓
6. Redirect to letter detail
   ↓
7. Success message
```

### 6.3 Approval Flow
```
1. Atasan Divisi → POST /letters/{id}/approve
   ↓
2. RoleMiddleware check (atasan_divisi)
   ↓
3. LetterController@approve
   ↓
4. ApprovalService@approve
   │  ├─ Check authorization
   │  ├─ Create approval record
   │  ├─ Update letter status
   │  └─ Send notification
   ↓
5. Redirect back
   ↓
6. Success message
```

---

## 7. Database Strategy

### 7.1 Connection
- **Driver:** MySQL
- **Connection Pool:** Laravel default
- **Character Set:** utf8mb4
- **Collation:** utf8mb4_unicode_ci

### 7.2 Migration Strategy
- **Naming Convention:** `YYYY_MM_DD_HHMMSS_action_table_name.php`
- **Rollback Support:** Yes
- **Foreign Key:** ON DELETE RESTRICT/CASCADE
- **Indexes:** Primary key, foreign keys, unique constraints

### 7.3 Query Optimization
- **Eager Loading:** Gunakan `with()` untuk N+1 problem
- **Pagination:** Gunakan `paginate()` untuk dataset besar
- **Index:** Tambahkan index pada kolom yang sering di-query
- **Cache:** Cache query result untuk data yang jarang berubah

---

## 8. Security Architecture

### 8.1 Authentication
- **Method:** Session-based authentication
- **Storage:** Database sessions
- **Password:** Bcrypt hashing (rounds: 12)
- **Remember Token:** Secure random token

### 8.2 Authorization
- **Role-based:** admin_pusat, atasan_divisi, admin_divisi
- **Middleware:** RoleMiddleware untuk route protection
- **Policy:** Laravel Policy untuk model-level authorization (future)

### 8.3 Data Protection
- **CSRF Protection:** Laravel default (@csrf)
- **XSS Prevention:** Blade automatic escaping
- **SQL Injection:** Eloquent ORM parameter binding
- **File Upload:** Validation (type, size, extension)
- **Sensitive Data:** Environment variables (.env)

### 8.4 Session Security
- **Lifetime:** 120 minutes (configurable)
- **Encryption:** Yes
- **HTTP Only:** Yes
- **Secure:** Yes (in production)
- **Same Site:** Lax

---

## 9. File Storage Strategy

### 9.1 Upload Structure
```
public/uploads/
├── letters/
│   ├── 2026/
│   │   ├── 01/
│   │   │   ├── letter_123_attachment.pdf
│   │   │   └── letter_124_attachment.pdf
│   │   └── 02/
│   └── ...
│
├── meetings/
│   └── 2026/
│       └── 01/
│
└── qrcodes/
    └── letter_123_qr.png
```

### 9.2 Storage Rules
- **Max File Size:** 10MB
- **Allowed Types:** PDF, DOC, DOCX, XLS, XLSX, JPG, PNG
- **Naming:** `{type}_{id}_{timestamp}_{original_name}`
- **Access:** Protected (require authentication)

---

## 10. Error Handling

### 10.1 Error Levels
- **400 Bad Request:** Invalid input
- **401 Unauthorized:** Not logged in
- **403 Forbidden:** No permission
- **404 Not Found:** Resource not found
- **422 Unprocessable Entity:** Validation failed
- **500 Internal Server Error:** Server error

### 10.2 Error Response
```php
// Validation Error
return back()->withErrors($validator)->withInput();

// Authorization Error
abort(403, 'Anda tidak memiliki akses.');

// Not Found
abort(404, 'Data tidak ditemukan.');

// Custom Error
throw new \Exception('Error message');
```

### 10.3 Error Logging
- **Channel:** Stack (file + daily)
- **Level:** Debug, Info, Warning, Error, Critical
- **Location:** `storage/logs/laravel.log`

---

## 11. Performance Optimization

### 11.1 Database
- ✅ Proper indexing
- ✅ Eager loading relationships
- ✅ Pagination for large datasets
- 🔄 Query result caching
- 🔄 Database connection pooling

### 11.2 Application
- ✅ Config caching (`php artisan config:cache`)
- ✅ Route caching (`php artisan route:cache`)
- ✅ View caching
- 🔄 Queue for heavy tasks
- 🔄 Redis for session & cache

### 11.3 Frontend
- ✅ Asset minification (Vite)
- ✅ Lazy loading images
- ✅ CSS/JS bundling
- 🔄 CDN for static assets
- 🔄 Browser caching

---

## 12. Scalability Considerations

### 12.1 Horizontal Scaling (Future)
- Load balancer
- Multiple app servers
- Shared session storage (Redis)
- Centralized file storage (S3)

### 12.2 Vertical Scaling
- Increase server resources
- Database optimization
- Opcode caching (OPcache)

### 12.3 Database Scaling (Future)
- Read replicas
- Database sharding
- Connection pooling

---

## 13. Deployment Architecture

### 13.1 Development Environment
```
Laptop/PC
├── PHP 8.2+ (XAMPP/Laragon/Docker)
├── MySQL 8.0+
├── Composer
├── Node.js & NPM
└── Git
```

### 13.2 Production Environment (Recommended)
```
Web Server (Apache/Nginx)
├── PHP 8.2+ with OPcache
├── MySQL 8.0+ (separate server)
├── SSL Certificate
├── Firewall
└── Backup system
```

### 13.3 Deployment Process
```
1. Git pull latest code
2. composer install --optimize-autoloader --no-dev
3. npm run build
4. php artisan migrate --force
5. php artisan config:cache
6. php artisan route:cache
7. php artisan view:cache
8. Restart services
```

---

## 14. Monitoring & Maintenance

### 14.1 Logging
- Application logs (`storage/logs/`)
- Web server logs
- Database slow query log
- Error tracking (Sentry - future)

### 14.2 Backup Strategy
- **Database:** Daily backup
- **Files:** Weekly backup
- **Retention:** 30 days
- **Location:** Off-site storage

### 14.3 Maintenance Tasks
- Log rotation
- Session cleanup
- Cache clearing
- Database optimization
- Security updates

---

**Document Version:** 1.0  
**Last Updated:** 2026  
**Status:** Implementation Phase
