# UI/UX Design Documentation
# SISURAT - Sistem Informasi Surat & Notulensi Rapat

## 1. Design Overview

### 1.1 Design Principles
- **Simple & Clean**: Interface yang bersih dan mudah dipahami
- **Consistent**: Konsistensi dalam layout, warna, dan interaksi
- **Responsive**: Dapat diakses di desktop, tablet, dan mobile
- **Accessible**: Mudah digunakan untuk semua kalangan
- **Professional**: Tampilan profesional untuk lingkungan kerja

### 1.2 Target Users
- **Primary**: Admin Divisi (menggunakan sistem sehari-hari)
- **Secondary**: Atasan Divisi (approval & monitoring)
- **Tertiary**: Admin Pusat (administrasi & manajemen)

---

## 2. Color Palette

### 2.1 Primary Colors
```css
/* Brand Color - Green (Islamic theme) */
--primary: #10b981;        /* Green-500 */
--primary-dark: #059669;   /* Green-600 */
--primary-light: #34d399;  /* Green-400 */

/* Secondary Color - Purple (Modern accent) */
--secondary: #667eea;      /* Indigo-500 */
--secondary-dark: #5a67d8; /* Indigo-600 */
```

### 2.2 Role-based Colors
```css
/* Admin Pusat - Blue */
--admin-pusat: #3b82f6;    /* Blue-500 */

/* Atasan Divisi - Green */
--atasan-divisi: #10b981;  /* Green-500 */

/* Admin Divisi - Cyan */
--admin-divisi: #06b6d4;   /* Cyan-500 */
```

### 2.3 Status Colors
```css
/* Status Surat */
--status-draft: #6b7280;     /* Gray-500 */
--status-submitted: #f59e0b; /* Amber-500 */
--status-approved: #10b981;  /* Green-500 */
--status-rejected: #ef4444;  /* Red-500 */
--status-archived: #8b5cf6;  /* Purple-500 */
```

### 2.4 Neutral Colors
```css
/* Text Colors */
--text-primary: #1f2937;     /* Gray-800 */
--text-secondary: #6b7280;   /* Gray-500 */
--text-tertiary: #9ca3af;    /* Gray-400 */

/* Background Colors */
--bg-primary: #ffffff;       /* White */
--bg-secondary: #f9fafb;     /* Gray-50 */
--bg-tertiary: #f3f4f6;      /* Gray-100 */

/* Border Colors */
--border-light: #e5e7eb;     /* Gray-200 */
--border-medium: #d1d5db;    /* Gray-300 */
--border-dark: #9ca3af;      /* Gray-400 */
```

---

## 3. Typography

### 3.1 Font Family
```css
/* Primary Font */
font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;

/* Alternative (jika ingin custom font) */
font-family: 'Inter', 'Roboto', sans-serif;
```

### 3.2 Font Sizes
```css
/* Headings */
--h1: 32px;  /* Page title */
--h2: 28px;  /* Section title */
--h3: 24px;  /* Card title */
--h4: 20px;  /* Subtitle */
--h5: 18px;  /* Small heading */
--h6: 16px;  /* Mini heading */

/* Body */
--body-large: 16px;
--body: 14px;
--body-small: 12px;

/* Others */
--caption: 11px;
--button: 14px;
```

### 3.3 Font Weights
```css
--font-light: 300;
--font-regular: 400;
--font-medium: 500;
--font-semibold: 600;
--font-bold: 700;
```

---

## 4. Layout & Spacing

### 4.1 Container
```css
/* Max width for content */
.container {
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 20px;
}
```

### 4.2 Spacing Scale
```css
--space-xs: 4px;
--space-sm: 8px;
--space-md: 16px;
--space-lg: 24px;
--space-xl: 32px;
--space-2xl: 48px;
--space-3xl: 64px;
```

### 4.3 Border Radius
```css
--radius-sm: 6px;
--radius-md: 10px;
--radius-lg: 16px;
--radius-xl: 20px;
--radius-full: 9999px;
```

---

## 5. Components

### 5.1 Buttons

#### Primary Button
```css
.btn-primary {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    padding: 12px 24px;
    border-radius: 10px;
    font-weight: 600;
    border: none;
    transition: all 0.3s;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(16, 185, 129, 0.3);
}
```

#### Secondary Button
```css
.btn-secondary {
    background: white;
    color: #10b981;
    border: 2px solid #10b981;
    padding: 12px 24px;
    border-radius: 10px;
    font-weight: 600;
}

.btn-secondary:hover {
    background: #f0fdf4;
}
```

#### Button Sizes
- **Large**: padding 16px 32px, font-size 16px
- **Medium**: padding 12px 24px, font-size 14px
- **Small**: padding 8px 16px, font-size 12px

### 5.2 Forms

#### Input Field
```css
.form-control {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e5e7eb;
    border-radius: 10px;
    font-size: 14px;
    transition: all 0.3s;
}

.form-control:focus {
    border-color: #10b981;
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
    outline: none;
}
```

#### Label
```css
.form-label {
    display: block;
    font-weight: 600;
    color: #374151;
    margin-bottom: 8px;
    font-size: 14px;
}
```

### 5.3 Cards

#### Basic Card
```css
.card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    padding: 24px;
    transition: all 0.3s;
}

.card:hover {
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
}
```

#### Card Header
```css
.card-header {
    padding: 20px 24px;
    border-bottom: 1px solid #e5e7eb;
    background: #f9fafb;
    border-radius: 16px 16px 0 0;
}
```

### 5.4 Tables

```css
.table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
}

.table thead th {
    background: #f9fafb;
    padding: 12px 16px;
    font-weight: 600;
    text-align: left;
    border-bottom: 2px solid #e5e7eb;
}

.table tbody td {
    padding: 12px 16px;
    border-bottom: 1px solid #e5e7eb;
}

.table tbody tr:hover {
    background: #f9fafb;
}
```

### 5.5 Badges/Status

```css
.badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.badge-draft { 
    background: #f3f4f6; 
    color: #6b7280; 
}
.badge-submitted { 
    background: #fef3c7; 
    color: #d97706; 
}
.badge-approved { 
    background: #d1fae5; 
    color: #059669; 
}
.badge-rejected { 
    background: #fee2e2; 
    color: #dc2626; 
}
```

### 5.6 Alerts

```css
.alert {
    padding: 16px;
    border-radius: 10px;
    margin-bottom: 20px;
    border-left: 4px solid;
}

.alert-success {
    background: #d1fae5;
    border-color: #10b981;
    color: #065f46;
}

.alert-error {
    background: #fee2e2;
    border-color: #ef4444;
    color: #991b1b;
}

.alert-warning {
    background: #fef3c7;
    border-color: #f59e0b;
    color: #92400e;
}

.alert-info {
    background: #dbeafe;
    border-color: #3b82f6;
    color: #1e40af;
}
```

---

## 6. Page Layouts

### 6.1 Login Page

**Layout:**
```
┌─────────────────────────────────────┐
│                                     │
│         [LOGO/ICON]                 │
│                                     │
│           SISURAT                   │
│   Sistem Informasi Surat &          │
│        Notulensi                    │
│                                     │
│   Masuk ke akun Anda                │
│                                     │
│   ┌─────────────────────────┐       │
│   │ Email                   │       │
│   └─────────────────────────┘       │
│                                     │
│   ┌─────────────────────────┐       │
│   │ Password                │       │
│   └─────────────────────────┘       │
│                                     │
│   □ Ingat saya   Lupa Password?     │
│                                     │
│   ┌─────────────────────────┐       │
│   │        MASUK            │       │
│   └─────────────────────────┘       │
│                                     │
│   © 2026 Ar Rahman Islamic Center   │
│                                     │
└─────────────────────────────────────┘
```

**Features:**
- Centered card layout
- Gradient background
- Logo dengan icon leaf (Islamic theme)
- Toggle show/hide password
- Remember me checkbox
- Responsive design

### 6.2 Dashboard Layout

**Structure:**
```
┌─────────────────────────────────────────────────┐
│  SIDEBAR          │  MAIN CONTENT               │
│                   │                             │
│  [Logo]           │  ┌─ Breadcrumb ────────┐    │
│  SISURAT          │  │ Home > Dashboard    │    │
│                   │  └─────────────────────┘    │
│  Dashboard        │                             │
│  Surat            │  ┌─ Stats Cards ───────┐    │
│  Notulen          │  │ [Draft] [Approved]  │    │
│  Arsip            │  │ [Pending] [Total]   │    │
│  User (Admin)     │  └─────────────────────┘    │
│                   │                             │
│  ─────────        │  ┌─ Recent Activity ───┐    │
│  [Profile]        │  │ Table/List          │    │
│  Logout           │  │                     │    │
│                   │  └─────────────────────┘    │
└─────────────────────────────────────────────────┘
```

**Components:**
1. **Sidebar Navigation**
   - Logo & app name
   - Menu items dengan icon
   - Active state highlight
   - Collapsible (mobile)

2. **Top Bar**
   - Breadcrumb navigation
   - User profile dropdown
   - Notifications (future)
   - Search (future)

3. **Main Content**
   - Stats cards (dashboard)
   - Data tables
   - Forms
   - Action buttons

### 6.3 List/Table Page

**Layout:**
```
┌─────────────────────────────────────────┐
│  Page Title                    [+ Add]  │
│  ─────────────────────────────────────  │
│                                         │
│  [Search]  [Filter ▼]  [Export ▼]       │
│                                         │
│  ┌─────────────────────────────────┐    │
│  │ # │ Title │ Date │ Status │ □  │    │
│  ├───┼───────┼──────┼────────┼────┤    │
│  │ 1 │ ...   │ ...  │ [✓]    │ □  │    │
│  │ 2 │ ...   │ ...  │ [!]    │ □  │    │
│  └─────────────────────────────────┘    │
│                                         │
│  Showing 1-10 of 50    [< 1 2 3 >]      │
└─────────────────────────────────────────┘
```

**Features:**
- Search bar
- Filter dropdown
- Bulk actions
- Sortable columns
- Pagination
- Actions per row (view, edit, delete)

### 6.4 Form Page

**Layout:**
```
┌─────────────────────────────────────────┐
│  ← Back    Form Title                   │
│  ─────────────────────────────────────  │
│                                         │
│  ┌─ Section 1 ──────────────────┐       │
│  │                              │       │
│  │  Label                       │       │
│  │  [Input field]               │       │
│  │                              │       │
│  │  Label                       │       │
│  │  [Input field]               │       │
│  │                              │       │
│  └──────────────────────────────┘       │
│                                         │
│  ┌─ Section 2 ──────────────────┐       │
│  │  ...                         │       │
│  └──────────────────────────────┘       │
│                                         │
│  [Cancel]              [Save Draft]     │
│                        [Submit]         │
└─────────────────────────────────────────┘
```

**Features:**
- Grouped sections
- Clear labels
- Validation errors inline
- Multiple action buttons
- Auto-save (future)

### 6.5 Detail/View Page

**Layout:**
```
┌─────────────────────────────────────────┐
│  ← Back    Detail Title      [Actions▼] │
│  ─────────────────────────────────────  │
│                                         │
│  ┌─ Info Card ──────────────────┐       │
│  │ Status: [Approved]           │       │
│  │ Date: 09 Sep 2026            │       │
│  │ By: John Doe                 │       │
│  └──────────────────────────────┘       │
│                                         │
│  ┌─ Content ────────────────────┐       │
│  │                              │       │
│  │  Main content here...        │       │
│  │                              │       │
│  └──────────────────────────────┘       │
│                                         │
│  ┌─ Timeline/History ───────────┐       │
│  │  ● Created - 09 Sep 2026     │       │
│  │  ● Submitted - 09 Sep 2026   │       │
│  │  ● Approved - 10 Sep 2026    │       │
│  └──────────────────────────────┘       │
└─────────────────────────────────────────┘
```

**Features:**
- Status badge prominent
- Metadata displayed clearly
- Timeline/history
- Related documents
- Action dropdown

---

## 7. Navigation Structure

### 7.1 Admin Pusat Navigation
```
Dashboard
├─ User Management
│  ├─ List Users
│  ├─ Add User
│  └─ Edit User
├─ Role Management
│  └─ List Roles
├─ Division Management
│  ├─ List Divisions
│  ├─ Add Division
│  └─ Edit Division
├─ Letter Code Management
│  ├─ List Letter Codes
│  ├─ Add Letter Code
│  └─ Edit Letter Code
├─ Letters
│  ├─ All Letters
│  ├─ Incoming
│  └─ Outgoing
├─ Meeting Notes
│  └─ All Meeting Notes
└─ Archives
   └─ All Archives
```

### 7.2 Atasan Divisi Navigation
```
Dashboard
├─ Letters
│  ├─ Pending Approval
│  ├─ Approved
│  └─ Rejected
├─ Meeting Notes
│  ├─ List Meeting Notes
│  └─ Follow-ups
└─ Archives
   └─ Division Archives
```

### 7.3 Admin Divisi Navigation
```
Dashboard
├─ Letters
│  ├─ Create Outgoing Letter
│  ├─ Record Incoming Letter
│  ├─ My Letters
│  │  ├─ Draft
│  │  ├─ Submitted
│  │  ├─ Approved
│  │  └─ Rejected
│  └─ Incoming Letters
├─ Meeting Notes
│  ├─ Create Meeting Note
│  ├─ My Meeting Notes
│  └─ Follow-ups Assigned to Me
└─ Archives
   └─ Division Archives
```

---

## 8. Responsive Design

### 8.1 Breakpoints
```css
/* Mobile First Approach */
--mobile: 320px;      /* Small phones */
--tablet: 768px;      /* Tablets */
--desktop: 1024px;    /* Desktops */
--wide: 1280px;       /* Wide screens */
```

### 8.2 Mobile Adaptations

#### Sidebar
- Desktop: Fixed sidebar (250px width)
- Tablet: Collapsible sidebar (overlay)
- Mobile: Bottom navigation or hamburger menu

#### Tables
- Desktop: Full table view
- Tablet: Horizontal scroll
- Mobile: Card view (stack columns)

#### Forms
- Desktop: 2-column grid
- Tablet: 2-column grid
- Mobile: Single column

---

## 9. Icons

### 9.1 Icon Library
**Recommended:** Bootstrap Icons, Heroicons, atau Feather Icons

### 9.2 Common Icons Usage
```
📊 Dashboard
📝 Surat/Letters
📋 Notulen/Meeting Notes
📁 Arsip/Archives
👤 User
⚙️ Settings
🔔 Notifications
🔍 Search
➕ Add/Create
✏️ Edit
🗑️ Delete
👁️ View
✓ Approve
✗ Reject
📤 Submit
💾 Save
↩️ Back
```

---

## 10. Interactions & Animations

### 10.1 Hover Effects
```css
/* Button hover */
transition: all 0.3s ease;
transform: translateY(-2px);

/* Card hover */
box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);

/* Link hover */
color: var(--primary-dark);
```

### 10.2 Loading States
```css
/* Spinner */
.spinner {
    border: 3px solid #f3f4f6;
    border-top: 3px solid #10b981;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
```

### 10.3 Transitions
- Page transitions: Fade in (300ms)
- Modal open: Scale + fade (200ms)
- Toast notifications: Slide in from top (300ms)

---

## 11. Accessibility

### 11.1 WCAG Guidelines
- **Color Contrast**: Minimum 4.5:1 for normal text
- **Focus States**: Visible focus indicators
- **Alt Text**: Images have descriptive alt text
- **Keyboard Navigation**: All interactive elements accessible via keyboard
- **ARIA Labels**: Proper ARIA labels for screen readers

### 11.2 Best Practices
- Use semantic HTML
- Proper heading hierarchy (h1, h2, h3...)
- Skip to content link
- Form labels associated with inputs
- Error messages clearly announced

---

## 12. UI Patterns

### 12.1 Empty States
```
┌─────────────────────────────┐
│                             │
│        [Icon]               │
│                             │
│    No data available        │
│  Click below to get started │
│                             │
│      [Create New]           │
│                             │
└─────────────────────────────┘
```

### 12.2 Confirmation Dialogs
```
┌─────────────────────────────┐
│  ⚠️  Confirm Action          │
│  ─────────────────────────  │
│                             │
│  Are you sure you want to   │
│  delete this item?          │
│                             │
│  [Cancel]        [Confirm]  │
│                             │
└─────────────────────────────┘
```

### 12.3 Success Messages
```
┌─────────────────────────────┐
│  ✓ Success!                 │
│  Your letter has been       │
│  submitted successfully.    │
└─────────────────────────────┘
```

---

## 13. Print Stylesheet (for Letters)

```css
@media print {
    /* Hide navigation, sidebar, buttons */
    .sidebar, .navbar, .btn, .no-print {
        display: none;
    }
    
    /* Full width content */
    .content {
        width: 100%;
        margin: 0;
        padding: 0;
    }
    
    /* Page breaks */
    .page-break {
        page-break-after: always;
    }
    
    /* Show QR code */
    .qr-code {
        display: block;
    }
}
```

---

**Document Version:** 1.0  
**Last Updated:** 2026  
**Design System:** Bootstrap 5 + Custom Components  
**Responsive:** Mobile First Approach
