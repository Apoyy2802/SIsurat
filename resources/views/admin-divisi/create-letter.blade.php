@extends('layouts.app')

@section('title', 'Buat Surat')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/create-letter.css') }}">
@endsection

@section('sidebar')
    <div class="nav-item">
        <a href="{{ route('admin-divisi.dashboard') }}" class="nav-link {{ Request::routeIs('admin-divisi.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-fill"></i>
            Dashboard
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('admin-divisi.surat.create') }}" class="nav-link {{ Request::routeIs('admin-divisi.surat.create') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-plus"></i>
            Buat Surat
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('admin-divisi.surat.masuk') }}" class="nav-link {{ Request::routeIs('admin-divisi.surat.masuk') ? 'active' : '' }}">
            <i class="bi bi-inbox"></i>
            Surat Masuk
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('admin-divisi.surat.keluar') }}" class="nav-link {{ Request::routeIs('admin-divisi.surat.keluar') ? 'active' : '' }}">
            <i class="bi bi-send"></i>
            Surat Keluar
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('admin-divisi.pengajuan') }}" class="nav-link {{ Request::routeIs('admin-divisi.pengajuan*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-check"></i>
            Pengajuan Surat
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('admin-divisi.notulensi.create') }}" class="nav-link">
            <i class="bi bi-journal-plus"></i>
            Buat Notulensi
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('admin-divisi.notulensi.index') }}" class="nav-link">
            <i class="bi bi-journal-text"></i>
            Daftar Notulensi
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('admin-divisi.arsip') }}" class="nav-link {{ Request::routeIs('admin-divisi.arsip') ? 'active' : '' }}">
            <i class="bi bi-archive"></i>
            Arsip
        </a>
    </div>
@endsection

@section('content')
<div class="create-letter-container">
    <div class="page-header">
        <h1 class="page-title">Buat Surat</h1>
        <nav class="breadcrumb">
            <a href="{{ route('admin-divisi.dashboard') }}" class="breadcrumb-link">Surat</a>
            <span class="breadcrumb-separator">></span>
            <span class="breadcrumb-current">Buat Surat</span>
        </nav>
    </div>

    <div class="form-card">
        <div class="form-header">
            <h2 class="form-title">Form Buat Surat</h2>
            <p class="form-description">Lengkapi informasi surat sebelum mengirim pengajuan.</p>
        </div>

        <form action="{{ route('admin-divisi.surat.store') }}" method="POST" enctype="multipart/form-data" class="letter-form">
            @csrf

            <div class="form-grid">
                <!-- Jenis Surat -->
                <div class="form-group">
                    <label for="letter_code_id" class="form-label">Jenis Surat</label>
                    <select name="letter_code_id" id="letter_code_id" class="form-select @error('letter_code_id') is-invalid @enderror" required>
                        <option value="" disabled selected>Surat Keluar</option>
                        @foreach($letterCodes as $code)
                            <option value="{{ $code->id }}" {{ old('letter_code_id') == $code->id ? 'selected' : '' }}>
                                {{ $code->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('letter_code_id')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Perihal -->
                <div class="form-group">
                    <label for="subject" class="form-label">Perihal</label>
                    <input 
                        type="text" 
                        name="subject" 
                        id="subject" 
                        class="form-input @error('subject') is-invalid @enderror" 
                        placeholder="Masukkan perihal surat"
                        value="{{ old('subject') }}"
                        required
                    >
                    @error('subject')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Tujuan -->
                <div class="form-group">
                    <label for="recipient" class="form-label">Tujuan</label>
                    <input 
                        type="text" 
                        name="recipient" 
                        id="recipient" 
                        class="form-input @error('recipient') is-invalid @enderror" 
                        placeholder="Masukkan tujuan surat"
                        value="{{ old('recipient') }}"
                    >
                    @error('recipient')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Tanggal Surat -->
                <div class="form-group">
                    <label for="letter_date" class="form-label">Tanggal Surat</label>
                    <input 
                        type="date" 
                        name="letter_date" 
                        id="letter_date" 
                        class="form-input @error('letter_date') is-invalid @enderror"
                        value="{{ old('letter_date', date('Y-m-d')) }}"
                        required
                    >
                    @error('letter_date')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Lampiran -->
            <div class="form-group full-width">
                <label for="attachment" class="form-label">Lampiran</label>
                <div class="file-upload-wrapper">
                    <label for="attachment" class="file-upload-label">
                        <svg class="upload-icon" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M17.5 12.5V15.8333C17.5 16.2754 17.3244 16.6993 17.0118 17.0118C16.6993 17.3244 16.2754 17.5 15.8333 17.5H4.16667C3.72464 17.5 3.30072 17.3244 2.98816 17.0118C2.67559 16.6993 2.5 16.2754 2.5 15.8333V12.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M14.1667 6.66667L10 2.5L5.83334 6.66667" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M10 2.5V12.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span id="file-name">Pilih File</span>
                    </label>
                    <input 
                        type="file" 
                        name="attachment" 
                        id="attachment" 
                        class="file-input"
                        accept=".pdf,.doc,.docx,.png,.jpg,.jpeg"
                    >
                </div>
                <p class="file-info">PDF, DOC, DOCX, PNG, JPG (Maks. 5MB)</p>
                @error('attachment')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <!-- Jenis Tanda Tangan -->
            <div class="form-group">
                <label for="signature_type" class="form-label">Jenis Tanda Tangan</label>
                <select name="signature_type" id="signature_type" class="form-select @error('signature_type') is-invalid @enderror" required>
                    <option value="qr_code" {{ old('signature_type', 'qr_code') == 'qr_code' ? 'selected' : '' }}>QR Code / Barcode</option>
                    <option value="manual" {{ old('signature_type') == 'manual' ? 'selected' : '' }}>Tanda Tangan Manual</option>
                </select>
                @error('signature_type')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <!-- Jumlah Penanda Tangan (hanya muncul jika pilih manual) -->
            <div class="form-group" id="signer-count-group" style="display: none;">
                <label for="signer_count" class="form-label">Jumlah Penanda Tangan</label>
                <select name="signer_count" id="signer_count" class="form-select">
                    <option value="1" selected>1 Penanda Tangan</option>
                    <option value="2">2 Penanda Tangan</option>
                    <option value="3">3 Penanda Tangan</option>
                </select>
            </div>

            <!-- Form Penanda Tangan 1 -->
            <div class="signer-section" id="signer-1-section" style="display: none;">
                <h3 class="signer-title">Penanda Tangan 1</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="signer_1_name" class="form-label">Nama Penanda Tangan</label>
                        <input 
                            type="text" 
                            name="signer_1_name" 
                            id="signer_1_name" 
                            class="form-input @error('signer_1_name') is-invalid @enderror" 
                            placeholder="Masukkan nama penanda tangan"
                            value="{{ old('signer_1_name') }}"
                        >
                        @error('signer_1_name')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="signer_1_position" class="form-label">Jabatan</label>
                        <input 
                            type="text" 
                            name="signer_1_position" 
                            id="signer_1_position" 
                            class="form-input @error('signer_1_position') is-invalid @enderror" 
                            placeholder="Masukkan jabatan"
                            value="{{ old('signer_1_position') }}"
                        >
                        @error('signer_1_position')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Form Penanda Tangan 2 -->
            <div class="signer-section" id="signer-2-section" style="display: none;">
                <h3 class="signer-title">Penanda Tangan 2</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="signer_2_name" class="form-label">Nama Penanda Tangan</label>
                        <input 
                            type="text" 
                            name="signer_2_name" 
                            id="signer_2_name" 
                            class="form-input @error('signer_2_name') is-invalid @enderror" 
                            placeholder="Masukkan nama penanda tangan"
                            value="{{ old('signer_2_name') }}"
                        >
                        @error('signer_2_name')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="signer_2_position" class="form-label">Jabatan</label>
                        <input 
                            type="text" 
                            name="signer_2_position" 
                            id="signer_2_position" 
                            class="form-input @error('signer_2_position') is-invalid @enderror" 
                            placeholder="Masukkan jabatan"
                            value="{{ old('signer_2_position') }}"
                        >
                        @error('signer_2_position')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Form Penanda Tangan 3 -->
            <div class="signer-section" id="signer-3-section" style="display: none;">
                <h3 class="signer-title">Penanda Tangan 3</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="signer_3_name" class="form-label">Nama Penanda Tangan</label>
                        <input 
                            type="text" 
                            name="signer_3_name" 
                            id="signer_3_name" 
                            class="form-input @error('signer_3_name') is-invalid @enderror" 
                            placeholder="Masukkan nama penanda tangan"
                            value="{{ old('signer_3_name') }}"
                        >
                        @error('signer_3_name')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="signer_3_position" class="form-label">Jabatan</label>
                        <input 
                            type="text" 
                            name="signer_3_position" 
                            id="signer_3_position" 
                            class="form-input @error('signer_3_position') is-invalid @enderror" 
                            placeholder="Masukkan jabatan"
                            value="{{ old('signer_3_position') }}"
                        >
                        @error('signer_3_position')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Isi Surat -->
            <div class="form-group full-width">
                <label for="content" class="form-label">Isi Surat</label>
                <div class="editor-toolbar">
                    <button type="button" class="editor-btn" data-command="bold" title="Bold">
                        <strong>B</strong>
                    </button>
                    <button type="button" class="editor-btn" data-command="italic" title="Italic">
                        <em>I</em>
                    </button>
                    <button type="button" class="editor-btn" data-command="underline" title="Underline">
                        <u>U</u>
                    </button>
                    <span class="toolbar-divider"></span>
                    <button type="button" class="editor-btn" data-command="insertUnorderedList" title="Bullet List">
                        ≡
                    </button>
                    <button type="button" class="editor-btn" data-command="insertOrderedList" title="Numbered List">
                        ≣
                    </button>
                    <button type="button" class="editor-btn" data-command="justifyLeft" title="Align Left">
                        ⊣
                    </button>
                </div>
                <div 
                    id="content-editor" 
                    class="content-editor @error('content') is-invalid @enderror" 
                    contenteditable="true"
                    placeholder="Tulis isi surat di sini..."
                >{{ old('content') }}</div>
                <textarea name="content" id="content" style="display: none;"></textarea>
                @error('content')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <!-- Form Actions -->
            <div class="form-actions">
                <a href="{{ route('admin-divisi.dashboard') }}" class="btn btn-cancel">Batal</a>
                <button type="button" class="btn btn-preview" onclick="previewLetterPDF()">
                    <i class="bi bi-eye"></i> Preview PDF
                </button>
                <button type="submit" name="action" value="draft" class="btn btn-draft">Simpan Draft</button>
                <button type="submit" name="action" value="submit" class="btn btn-submit">Kirim Pengajuan</button>
            </div>
        </form>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // File upload preview
    const fileInput = document.getElementById('attachment');
    const fileName = document.getElementById('file-name');

    fileInput.addEventListener('change', function() {
        if (this.files && this.files.length > 0) {
            fileName.textContent = this.files[0].name;
        } else {
            fileName.textContent = 'Pilih File';
        }
    });

    // Signature Type Toggle
    const signatureType = document.getElementById('signature_type');
    const signerCountGroup = document.getElementById('signer-count-group');
    const signerCount = document.getElementById('signer_count');
    const signer1Section = document.getElementById('signer-1-section');
    const signer2Section = document.getElementById('signer-2-section');
    const signer3Section = document.getElementById('signer-3-section');

    // Toggle signature fields based on type
    signatureType.addEventListener('change', function() {
        if (this.value === 'manual') {
            signerCountGroup.style.display = 'flex';
            updateSignerFields();
        } else {
            signerCountGroup.style.display = 'none';
            signer1Section.style.display = 'none';
            signer2Section.style.display = 'none';
            signer3Section.style.display = 'none';
            clearSignerFields();
        }
    });

    // Toggle signer fields based on count
    signerCount.addEventListener('change', function() {
        updateSignerFields();
    });

    function updateSignerFields() {
        const count = parseInt(signerCount.value);
        
        // Show/hide sections based on count
        signer1Section.style.display = count >= 1 ? 'block' : 'none';
        signer2Section.style.display = count >= 2 ? 'block' : 'none';
        signer3Section.style.display = count >= 3 ? 'block' : 'none';

        // Set required attribute
        setRequiredAttribute('signer_1_name', count >= 1);
        setRequiredAttribute('signer_1_position', count >= 1);
        setRequiredAttribute('signer_2_name', count >= 2);
        setRequiredAttribute('signer_2_position', count >= 2);
        setRequiredAttribute('signer_3_name', count >= 3);
        setRequiredAttribute('signer_3_position', count >= 3);
    }

    function setRequiredAttribute(fieldId, required) {
        const field = document.getElementById(fieldId);
        if (field) {
            if (required) {
                field.setAttribute('required', 'required');
            } else {
                field.removeAttribute('required');
                field.value = ''; // Clear value when not required
            }
        }
    }

    function clearSignerFields() {
        for (let i = 1; i <= 3; i++) {
            document.getElementById(`signer_${i}_name`).value = '';
            document.getElementById(`signer_${i}_position`).value = '';
            document.getElementById(`signer_${i}_name`).removeAttribute('required');
            document.getElementById(`signer_${i}_position`).removeAttribute('required');
        }
    }

    // Initialize on page load
    if (signatureType.value === 'manual') {
        signerCountGroup.style.display = 'flex';
        updateSignerFields();
    }

    // Preview Letter PDF Function
    function previewLetterPDF() {
        // Get form data
        const form = document.querySelector('.letter-form');
        const formData = new FormData(form);
        
        // Validate required fields
        const letterCodeId = document.getElementById('letter_code_id').value;
        const subject = document.getElementById('subject').value;
        const letterDate = document.getElementById('letter_date').value;
        const content = document.getElementById('content').value;
        
        if (!letterCodeId || !subject || !letterDate || !content.trim()) {
            alert('Mohon lengkapi semua field yang wajib diisi (Jenis Surat, Perihal, Tanggal Surat, dan Isi Surat)');
            return;
        }

        // Validate signer fields if manual signature
        if (signatureType.value === 'manual') {
            const count = parseInt(signerCount.value);
            for (let i = 1; i <= count; i++) {
                const name = document.getElementById(`signer_${i}_name`).value;
                const position = document.getElementById(`signer_${i}_position`).value;
                if (!name || !position) {
                    alert(`Mohon lengkapi data Penanda Tangan ${i}`);
                    return;
                }
            }
        }
        
        // Create a temporary form to submit
        const tempForm = document.createElement('form');
        tempForm.method = 'POST';
        tempForm.action = '{{ route("admin-divisi.surat.preview-pdf") }}';
        tempForm.target = '_blank';
        
        // Add CSRF token
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = '{{ csrf_token() }}';
        tempForm.appendChild(csrfInput);
        
        // Add form fields
        const fields = ['letter_code_id', 'subject', 'recipient', 'letter_date', 'content', 'signature_type', 'signer_count', 
                        'signer_1_name', 'signer_1_position', 'signer_2_name', 'signer_2_position', 'signer_3_name', 'signer_3_position'];
        fields.forEach(fieldName => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = fieldName;
            input.value = formData.get(fieldName) || '';
            tempForm.appendChild(input);
        });
        
        // Submit form
        document.body.appendChild(tempForm);
        tempForm.submit();
        document.body.removeChild(tempForm);
    }

    // Rich text editor
    const editor = document.getElementById('content-editor');
    const contentField = document.getElementById('content');
    const editorButtons = document.querySelectorAll('.editor-btn');

    // Isi surat disimpan sebagai teks biasa: tombol Enter menjadi baris baru,
    // bukan tag <div>/<br> (dulu tag tersebut ikut terbaca di halaman persetujuan).
    function syncContent() {
        contentField.value = editor.textContent.trim() === '' ? '' : editor.innerText;
    }

    // Sync editor content with hidden textarea
    editor.addEventListener('input', syncContent);

    // Handle editor commands
    editorButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const command = this.getAttribute('data-command');
            document.execCommand(command, false, null);
            editor.focus();
        });
    });

    // Handle form submission
    const form = document.querySelector('.letter-form');
    form.addEventListener('submit', function() {
        syncContent();
    });

    // Sinkronkan isi awal editor (mis. saat validasi gagal)
    syncContent();
</script>
@endsection
