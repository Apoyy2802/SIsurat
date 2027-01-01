<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Surat - {{ $letter->letter_number }} | SISURAT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f3f6f9;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 12px;
        }
        .verify-card {
            max-width: 640px;
            width: 100%;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
            overflow: hidden;
        }
        .verify-header {
            padding: 28px 24px;
            text-align: center;
            color: #fff;
        }
        .verify-header.valid {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
        }
        .verify-header.invalid {
            background: linear-gradient(135deg, #b45309 0%, #f59e0b 100%);
        }
        .verify-icon {
            font-size: 48px;
            margin-bottom: 8px;
            display: block;
        }
        .verify-body {
            padding: 24px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            padding: 10px 0;
            border-bottom: 1px solid #f1f5f9;
            font-size: 14px;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            color: #64748b;
            font-weight: 500;
            min-width: 140px;
        }
        .detail-value {
            color: #0f172a;
            font-weight: 600;
            text-align: right;
        }
    </style>
</head>
<body>
    @php
        $isValid = in_array($letter->status, ['approved', 'archived'], true);
        $latestApproval = $letter->approvals->where('status', 'approved')->sortByDesc('approved_at')->first();
    @endphp
    <div class="verify-card">
        <div class="verify-header {{ $isValid ? 'valid' : 'invalid' }}">
            <i class="bi {{ $isValid ? 'bi-patch-check-fill' : 'bi-exclamation-triangle-fill' }} verify-icon"></i>
            <h1 class="h4 fw-bold mb-1">
                {{ $isValid ? 'Surat Terverifikasi Resmi' : 'Status Surat Belum Disetujui' }}
            </h1>
            <p class="mb-0 small opacity-75">
                Sistem Informasi Surat &amp; Notulensi (SISURAT) — Ar Rahman Islamic Center
            </p>
        </div>

        <div class="verify-body">
            <div class="detail-row">
                <span class="detail-label">Nomor Surat</span>
                <span class="detail-value">{{ $letter->letter_number }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Perihal</span>
                <span class="detail-value">{{ $letter->subject }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Jenis Surat</span>
                <span class="detail-value">{{ $letter->letterCode->name ?? '-' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Divisi</span>
                <span class="detail-value">{{ $letter->division->name ?? '-' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Tujuan</span>
                <span class="detail-value">{{ $letter->recipient ?? '-' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Tanggal Surat</span>
                <span class="detail-value">{{ $letter->letter_date?->format('d F Y') ?? '-' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Dibuat Oleh</span>
                <span class="detail-value">{{ $letter->creator->name ?? '-' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Status</span>
                <span class="detail-value text-uppercase">{{ $letter->status }}</span>
            </div>
            @if($latestApproval)
            <div class="detail-row">
                <span class="detail-label">Disetujui Oleh</span>
                <span class="detail-value">
                    {{ $latestApproval->approver->name ?? '-' }}
                    ({{ $latestApproval->approved_at?->format('d/m/Y H:i') ?? '-' }})
                </span>
            </div>
            @endif
        </div>
    </div>
</body>
</html>
