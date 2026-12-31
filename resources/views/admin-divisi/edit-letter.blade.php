@extends('layouts.app')

@section('title', 'Edit Surat')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/create-letter.css') }}">
@endsection

@section('sidebar')
    <div class="nav-item">
        <a href="{{ route('admin-divisi.dashboard') }}" class="nav-link">
            <i class="bi bi-grid-fill"></i>
            Dashboard
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('admin-divisi.surat.create') }}" class="nav-link">
            <i class="bi bi-file-earmark-plus"></i>
            Buat Surat
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('admin-divisi.surat.masuk') }}" class="nav-link">
            <i class="bi bi-inbox"></i>
            Surat Masuk
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('admin-divisi.surat.keluar') }}" class="nav-link active">
            <i class="bi bi-send"></i>
            Surat Keluar
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('admin-divisi.pengajuan') }}" class="nav-link">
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
        <h1 class="page-title">Edit Surat</h1>
        <nav class="breadcrumb">
            <a href="{{ route('admin-divisi.dashboard') }}" class="breadcrumb-link">Surat</a>
            <span class="breadcrumb-separator">></span>
            <a href="{{ route('admin-divisi.surat.keluar') }}" class="breadcrumb-link">Surat Keluar</a>
            <span class="breadcrumb-separator">></span>
            <span class="breadcrumb-current">Edit Surat</span>
        </nav>
    </div>

    <div class="form-card">
        <div class="form-header">
            <h2 class="form-title">Form Edit Surat</h2>
            <p class="form-description">Perbarui informasi surat sebelum mengirim pengajuan.</p>
        </div>

        <form action="{{ route('admin-divisi.surat.update', $letter->id) }}" method="POST" enctype="multipart/form-data" class="letter-form">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <!-- Jenis Surat -->
                <div class="form-group">
                    <label for="letter_code_id" class="form-label">Jenis Surat</label>
                    <select name="letter_code_id" id="letter_code_id" class="form-select @error('letter_code_id') is-invalid @enderror" required>
                        <option value="" disabled>Surat Keluar</option>
                        @foreach($letterCodes as $code)
                            <option value="{{ $code->id }}" {{ (old('letter_code_id', $letter->letter_code_id) == $code->id) ? 'selected' : '' }}>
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
                        value="{{ old('subject', $letter->subject) }}"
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
                        value="{{ old('recipient', $letter->recipient) }}"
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
                        value="{{ old('letter_date', $letter->letter_date instanceof \Carbon\Carbon ? $letter->letter_date->format('Y-m-d') : $letter->letter_date) }}"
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
                @if($letter->attachment)
                <div class="current-attachment">
                    <i class="bi bi-paperclip"></i>
                    <span>File saat ini: {{ basename($letter->attachment) }}</span>
                    <small>(Upload file baru untuk mengganti)</small>
                </div>
                @endif
                <div class="file-upload-wrapper">
                    <label for="attachment" class="file-upload-label">
                        <svg class="upload-icon" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M17.5 12.5V15.8333C17.5 16.2754 17.3244 16.6993 17.0118 17.0118C16.6993 17.3244 16.2754 17.5 15.8333 17.5H4.16667C3.72464 17.5 3.30072 17.3244 2.98816 17.0118C2.67559 16.6993 2.5 16.2754 2.5 15.8333V12.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M14.1667 6.66667L10 2.5L5.83334 6.66667" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M10 2.5V12.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span id="file-name">Pilih File Baru</span>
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

            <!-- Tipe Tanda Tangan -->
            <div class="form-group full-width">
                <label for="signature_type" class="form-label">Tipe Tanda Tangan</label>
                <select 
                    name="signature_type" 
                    id="signature_type" 
                    class="form-input @error('signature_type') is-invalid @enderror"
                    required
                    onchange="toggleSignatureFields()"
                >
                    <option value="">-- Pilih Tipe Tanda Tangan --</option>
                    <option value="qr_code" {{ old('signature_type', $letter->signature_type) === 'qr_code' ? 'selected' : '' }}>QR Code</option>
                    <option value="manual" {{ old('signature_type', $letter->signature_type) === 'manual' ? 'selected' : '' }}>Manual</option>
                </select>
                @error('signature_type')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <!-- Manual Signature Fields -->
            <div id="manual-signature-section" style="display: none;">
                <!-- Jumlah Penanda Tangan -->
                <div class="form-group full-width">
                    <label for="signer_count" class="form-label">Jumlah Penanda Tangan</label>
                    <select 
                        id="signer_count" 
                        class="form-input"
                        onchange="toggleSignerInputs()"
                    >
                        <option value="1" {{ old('signer_count', $letter->signer_count ?? 1) == 1 ? 'selected' : '' }}>1 Penanda Tangan</option>
                        <option value="2" {{ old('signer_count', $letter->signer_count ?? 1) == 2 ? 'selected' : '' }}>2 Penanda Tangan</option>
                        <option value="3" {{ old('signer_count', $letter->signer_count ?? 1) == 3 ? 'selected' : '' }}>3 Penanda Tangan</option>
                    </select>
                </div>

                <!-- Penanda Tangan 1 -->
                <div class="signer-section" id="signer-1">
                    <h4 style="margin-bottom: 15px; color: #2C5F2D;">Penanda Tangan 1</h4>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="signer_1_name" class="form-label">Nama Lengkap</label>
                            <input 
                                type="text" 
                                name="signer_1_name" 
                                id="signer_1_name" 
                                class="form-input @error('signer_1_name') is-invalid @enderror"
                                value="{{ old('signer_1_name', $letter->signer_1_name) }}"
                                placeholder="Masukkan nama lengkap"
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
                                value="{{ old('signer_1_position', $letter->signer_1_position) }}"
                                placeholder="Masukkan jabatan"
                            >
                            @error('signer_1_position')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Penanda Tangan 2 -->
                <div class="signer-section" id="signer-2" style="display: none;">
                    <h4 style="margin-bottom: 15px; color: #2C5F2D;">Penanda Tangan 2</h4>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="signer_2_name" class="form-label">Nama Lengkap</label>
                            <input 
                                type="text" 
                                name="signer_2_name" 
                                id="signer_2_name" 
                                class="form-input @error('signer_2_name') is-invalid @enderror"
                                value="{{ old('signer_2_name', $letter->signer_2_name) }}"
                                placeholder="Masukkan nama lengkap"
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
                                value="{{ old('signer_2_position', $letter->signer_2_position) }}"
                                placeholder="Masukkan jabatan"
                            >
                            @error('signer_2_position')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Penanda Tangan 3 -->
                <div class="signer-section" id="signer-3" style="display: none;">
                    <h4 style="margin-bottom: 15px; color: #2C5F2D;">Penanda Tangan 3</h4>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="signer_3_name" class="form-label">Nama Lengkap</label>
                            <input 
                                type="text" 
                                name="signer_3_name" 
                                id="signer_3_name" 
                                class="form-input @error('signer_3_name') is-invalid @enderror"
                                value="{{ old('signer_3_name', $letter->signer_3_name) }}"
                                placeholder="Masukkan nama lengkap"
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
                                value="{{ old('signer_3_position', $letter->signer_3_position) }}"
                                placeholder="Masukkan jabatan"
                            >
                            @error('signer_3_position')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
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
                >{{ old('content', $letter->content_plain) }}</div>
                <textarea name="content" id="content" style="display: none;">{{ old('content', $letter->content_plain) }}</textarea>
                @error('content')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <!-- Form Actions -->
            <div class="form-actions">
                <a href="{{ route('admin-divisi.surat.keluar') }}" class="btn btn-cancel">Batal</a>
                @if($letter->attachment)
                <a href="{{ route('admin-divisi.surat.preview', $letter->id) }}" target="_blank" class="btn btn-preview">
                    <i class="bi bi-eye"></i> Preview PDF
                </a>
                @endif
                <button type="button" id="preview-new-btn" class="btn btn-preview" style="display: none;" onclick="previewNewAttachment()">
                    <i class="bi bi-eye"></i> Preview File Baru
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
    const previewNewBtn = document.getElementById('preview-new-btn');
    let selectedFile = null;

    fileInput.addEventListener('change', function() {
        if (this.files && this.files.length > 0) {
            selectedFile = this.files[0];
            fileName.textContent = selectedFile.name;
            
            // Show preview button only for PDF/image files
            const fileExtension = selectedFile.name.split('.').pop().toLowerCase();
            if (['pdf', 'png', 'jpg', 'jpeg'].includes(fileExtension)) {
                previewNewBtn.style.display = 'inline-block';
            } else {
                previewNewBtn.style.display = 'none';
            }
        } else {
            selectedFile = null;
            fileName.textContent = 'Pilih File Baru';
            previewNewBtn.style.display = 'none';
        }
    });

    // Preview new attachment in new tab
    function previewNewAttachment() {
        if (!selectedFile) {
            alert('Silakan pilih file terlebih dahulu');
            return;
        }

        const fileURL = URL.createObjectURL(selectedFile);
        window.open(fileURL, '_blank');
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

    // Sinkronkan isi awal editor dengan isi surat yang sudah ada
    syncContent();

    // ============================================
    // Signature Type Toggle Functions
    // ============================================
    
    function toggleSignatureFields() {
        const signatureType = document.getElementById('signature_type').value;
        const manualSection = document.getElementById('manual-signature-section');
        
        if (signatureType === 'manual') {
            manualSection.style.display = 'block';
            toggleSignerInputs(); // Show appropriate number of signers
        } else {
            manualSection.style.display = 'none';
        }
    }
    
    function toggleSignerInputs() {
        const signerCount = parseInt(document.getElementById('signer_count').value);
        const signer1 = document.getElementById('signer-1');
        const signer2 = document.getElementById('signer-2');
        const signer3 = document.getElementById('signer-3');
        
        // Always show signer 1
        signer1.style.display = 'block';
        
        // Show/hide signer 2
        if (signerCount >= 2) {
            signer2.style.display = 'block';
        } else {
            signer2.style.display = 'none';
        }
        
        // Show/hide signer 3
        if (signerCount >= 3) {
            signer3.style.display = 'block';
        } else {
            signer3.style.display = 'none';
        }
    }
    
    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        toggleSignatureFields();
        
        // Count existing signers if editing
        const existingSigners = [
            document.getElementById('signer_1_name').value,
            document.getElementById('signer_2_name').value,
            document.getElementById('signer_3_name').value
        ].filter(val => val && val.trim() !== '').length;
        
        if (existingSigners > 0 && document.getElementById('signature_type').value === 'manual') {
            document.getElementById('signer_count').value = existingSigners;
            toggleSignerInputs();
        }
    });
</script>
@endsection
