@extends('layouts.app')

@section('title', 'Detail Persetujuan Surat')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/approval-detail.css') }}">
@endsection

@section('sidebar')
    @include('partials.sidebar-admin-pusat')
@endsection

@section('breadcrumb')
    <a href="{{ route('admin-pusat.dashboard') }}" class="breadcrumb-link">Dashboard</a>
    <span class="breadcrumb-separator">></span>
    <a href="{{ route('admin-pusat.pengajuan') }}" class="breadcrumb-link">Persetujuan</a>
    <span class="breadcrumb-separator">></span>
    <span class="breadcrumb-current">Detail Surat</span>
@endsection

@section('content')
<div class="approval-detail-container">
    <div class="page-header">
        <div>
            <h1 class="page-title">Detail Surat untuk Persetujuan</h1>
            <nav class="breadcrumb">
                <span class="breadcrumb-text">Persetujuan</span>
                <span class="breadcrumb-separator">></span>
                <span class="breadcrumb-current">Detail Surat</span>
            </nav>
        </div>
        <a href="{{ route('admin-pusat.pengajuan') }}" class="btn btn-back">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success">
        <i class="bi bi-check-circle-fill"></i>
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-error">
        <i class="bi bi-exclamation-triangle-fill"></i>
        {{ session('error') }}
    </div>
    @endif

    <div class="detail-grid">
        <!-- Left Column: Letter Details -->
        <div class="detail-column">
            <!-- Status Badge -->
            <div class="status-banner status-{{ $letter->status }}">
                <i class="bi bi-{{ $letter->status === 'pending' ? 'clock-history' : ($letter->status === 'archived' ? 'archive-fill' : ($letter->status === 'approved' ? 'check-circle-fill' : 'x-circle-fill')) }}"></i>
                <span>
                    Status: 
                    @if($letter->status === 'pending')
                        Menunggu Persetujuan
                    @elseif($letter->status === 'approved')
                        Disetujui
                    @elseif($letter->status === 'archived')
                        Diarsipkan
                    @else
                        Ditolak
                    @endif
                </span>
            </div>

            <!-- Letter Info Card -->
            <div class="info-card">
                <div class="card-header">
                    <h2 class="card-title">Informasi Surat</h2>
                </div>
                <div class="card-body">
                    <div class="info-row">
                        <span class="info-label">Nomor Surat</span>
                        <span class="info-value">{{ $letter->letter_number }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Kode Surat</span>
                        <span class="info-value">{{ $letter->letterCode->code }} - {{ $letter->letterCode->name }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Divisi</span>
                        <span class="info-value">{{ $letter->division->name }} ({{ $letter->division->code }})</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Tanggal Surat</span>
                        <span class="info-value">{{ \Carbon\Carbon::parse($letter->letter_date)->format('d F Y') }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Dibuat oleh</span>
                        <span class="info-value">{{ $letter->creator->name }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Tujuan</span>
                        <span class="info-value">{{ $letter->recipient ?? '-' }}</span>
                    </div>
                </div>
            </div>

            <!-- Subject Card -->
            <div class="info-card">
                <div class="card-header">
                    <h2 class="card-title">Perihal</h2>
                </div>
                <div class="card-body">
                    <p class="subject-text">{{ $letter->subject }}</p>
                </div>
            </div>

            <!-- Content Card -->
            <div class="info-card">
                <div class="card-header">
                    <h2 class="card-title">Isi Surat</h2>
                </div>
                <div class="card-body">
                    <div class="content-text">
                        {{ $letter->content_plain }}
                    </div>
                </div>
            </div>

            <!-- Attachment Card -->
            @if($letter->attachment)
            <div class="info-card">
                <div class="card-header">
                    <h2 class="card-title">Lampiran</h2>
                </div>
                <div class="card-body">
                    <div class="attachment-item">
                        <i class="bi bi-paperclip"></i>
                        <a href="{{ route('admin-pusat.surat.preview', $letter->id) }}" target="_blank" class="btn btn-preview btn-sm">
                            <i class="bi bi-eye"></i> Preview
                        </a>
                        <a href="{{ Storage::url($letter->attachment) }}" target="_blank" class="attachment-link">
                            Download Lampiran
                        </a>
                    </div>
                </div>
            </div>
            @endif

            <!-- QR Code if approved -->
            @if($letter->status === 'approved' && $letter->qr_code)
            <div class="info-card">
                <div class="card-header">
                    <h2 class="card-title">QR Code Surat</h2>
                </div>
                <div class="card-body">
                    <div class="qr-code-container">
                        <img src="{{ Storage::url($letter->qr_code) }}" alt="QR Code" class="qr-code-image">
                        <p class="qr-code-text">QR Code untuk verifikasi surat</p>
                    </div>
                </div>
            </div>
            @endif

            <!-- Approval History -->
            @if($letter->approvals->count() > 0)
            <div class="info-card">
                <div class="card-header">
                    <h2 class="card-title">Riwayat Persetujuan</h2>
                </div>
                <div class="card-body">
                    @foreach($letter->approvals as $approval)
                    <div class="approval-history-item">
                        <div class="approval-header">
                            <span class="approval-status status-{{ $approval->status }}">
                                <i class="bi bi-{{ $approval->status === 'approved' ? 'check-circle-fill' : 'x-circle-fill' }}"></i>
                                {{ ucfirst($approval->status) }}
                            </span>
                            <span class="approval-date">{{ $approval->approved_at->format('d M Y, H:i') }}</span>
                        </div>
                        <div class="approval-details">
                            <span class="approver-name">{{ $approval->approver->name }}</span>
                            <span class="approver-role">{{ $approval->approver->role->name }}</span>
                        </div>
                        @if($approval->notes)
                        <div class="approval-notes">
                            <strong>Catatan:</strong> {{ $approval->notes }}
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <!-- Right Column: Action Panel -->
        @if($letter->status === 'pending')
        <div class="action-column">
            <!-- Approve Panel -->
            <div class="action-card action-approve">
                <div class="action-header">
                    <i class="bi bi-check-circle-fill"></i>
                    <h3>Setujui Surat</h3>
                </div>
                <form method="POST" action="{{ route('admin-pusat.pengajuan.approve', $letter->id) }}" id="approveForm">
                    @csrf
                    <div class="form-group">
                        <label for="approve_notes" class="form-label">Catatan (Opsional)</label>
                        <textarea 
                            name="notes" 
                            id="approve_notes" 
                            class="form-textarea" 
                            rows="4"
                            placeholder="Tambahkan catatan persetujuan jika diperlukan..."
                        ></textarea>
                    </div>
                    <div class="info-box">
                        <i class="bi bi-info-circle"></i>
                        <span>QR Code akan otomatis dibuat setelah persetujuan</span>
                    </div>
                    <button type="button" onclick="confirmApprove()" class="btn btn-approve">
                        <i class="bi bi-check-circle"></i>
                        Setujui Surat
                    </button>
                </form>
            </div>

            <!-- Reject Panel -->
            <div class="action-card action-reject">
                <div class="action-header">
                    <i class="bi bi-x-circle-fill"></i>
                    <h3>Tolak Surat</h3>
                </div>
                <form method="POST" action="{{ route('admin-pusat.pengajuan.reject', $letter->id) }}" id="rejectForm">
                    @csrf
                    <div class="form-group">
                        <label for="reject_notes" class="form-label">Alasan Penolakan <span class="required">*</span></label>
                        <textarea 
                            name="notes" 
                            id="reject_notes" 
                            class="form-textarea" 
                            rows="4"
                            placeholder="Jelaskan alasan penolakan surat ini..."
                            required
                        ></textarea>
                        @error('notes')
                        <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>
                    <button type="button" onclick="confirmReject()" class="btn btn-reject">
                        <i class="bi bi-x-circle"></i>
                        Tolak Surat
                    </button>
                </form>
            </div>
        </div>
        @endif
    </div>
</div>

<script>
function confirmApprove() {
    if (confirm('Apakah Anda yakin ingin menyetujui surat ini?\n\nQR Code akan otomatis dibuat setelah persetujuan.')) {
        document.getElementById('approveForm').submit();
    }
}

function confirmReject() {
    const notes = document.getElementById('reject_notes').value;
    if (!notes.trim()) {
        alert('Alasan penolakan harus diisi!');
        return;
    }
    
    if (confirm('Apakah Anda yakin ingin menolak surat ini?')) {
        document.getElementById('rejectForm').submit();
    }
}
</script>
@endsection
