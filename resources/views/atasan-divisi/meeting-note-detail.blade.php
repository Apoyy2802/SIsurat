@extends('layouts.app')

@section('title', 'Detail Notulensi - ' . $meetingNote->title)

@section('styles')
<link rel="stylesheet" href="{{ asset('css/atasan-notulensi.css') }}">
<link rel="stylesheet" href="{{ asset('css/meeting-note-detail.css') }}">
@endsection

@section('sidebar')
    <div class="nav-item">
        <a href="{{ route('atasan-divisi.dashboard') }}" class="nav-link">
            <i class="bi bi-grid-fill"></i>
            Dashboard
        </a>
    </div>

    <div class="nav-item">
        <a href="#" class="nav-link" onclick="toggleDropdown(event, 'pengajuanDropdown')">
            <i class="bi bi-file-earmark-check"></i>
            Pengajuan Surat
            <i class="bi bi-chevron-down dropdown-icon"></i>
        </a>
        <div class="nav-dropdown" id="pengajuanDropdown">
            <a href="{{ route('atasan-divisi.pengajuan', ['status' => 'pending']) }}" class="nav-dropdown-item">Menunggu Persetujuan</a>
            <a href="{{ route('atasan-divisi.pengajuan', ['status' => 'approved']) }}" class="nav-dropdown-item">Disetujui</a>
            <a href="{{ route('atasan-divisi.pengajuan', ['status' => 'rejected']) }}" class="nav-dropdown-item">Ditolak</a>
        </div>
    </div>

    <div class="nav-item">
        <a href="#" class="nav-link active" onclick="toggleDropdown(event, 'notulensiDropdown')">
            <i class="bi bi-journal-text"></i>
            Notulensi
            <i class="bi bi-chevron-down dropdown-icon"></i>
        </a>
        <div class="nav-dropdown show" id="notulensiDropdown">
            <a href="{{ route('atasan-divisi.notulensi') }}" class="nav-dropdown-item active">Daftar Notulensi</a>
            <a href="{{ route('atasan-divisi.tindak-lanjut') }}" class="nav-dropdown-item">Tindak Lanjut</a>
        </div>
    </div>

    <div class="nav-item">
        <a href="{{ route('atasan-divisi.arsip') }}" class="nav-link {{ Request::routeIs('atasan-divisi.arsip') ? 'active' : '' }}">
            <i class="bi bi-archive"></i>
            Arsip
        </a>
    </div>

    <div class="nav-item">
        <a href="{{ route('atasan-divisi.pengaturan') }}" class="nav-link {{ Request::routeIs('atasan-divisi.pengaturan') ? 'active' : '' }}">
            <i class="bi bi-gear"></i>
            Pengaturan
        </a>
    </div>
@endsection

@section('breadcrumb')
    <a href="{{ route('atasan-divisi.dashboard') }}" class="breadcrumb-link">Dashboard</a>
    <span class="breadcrumb-separator">></span>
    <a href="{{ route('atasan-divisi.notulensi') }}" class="breadcrumb-link">Daftar Notulensi</a>
    <span class="breadcrumb-separator">></span>
    <span class="breadcrumb-current">Detail Notulensi</span>
@endsection

@section('content')
@php
    $attendees = [];
    if ($meetingNote->attendees) {
        $decoded = json_decode($meetingNote->attendees, true);
        $attendees = is_array($decoded) ? $decoded : explode(',', $meetingNote->attendees);
    }
@endphp

<div class="detail-container">

    {{-- Alerts --}}
    @if(session('success'))
    <div class="an-alert an-alert-success" style="margin-bottom:1.25rem;">
        <i class="bi bi-check-circle-fill"></i>
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="an-alert an-alert-error" style="margin-bottom:1.25rem;">
        <i class="bi bi-exclamation-triangle-fill"></i>
        {{ session('error') }}
    </div>
    @endif

    {{-- Header --}}
    <div class="page-header" style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:1rem;margin-bottom:1.5rem;">
        <div>
            <h1 class="an-page-title" style="font-size:1.5rem;">{{ $meetingNote->title }}</h1>
            <p class="an-page-subtitle">{{ $meetingNote->meeting_number }}</p>
        </div>
        <div style="display:flex;gap:0.5rem;flex-wrap:wrap;align-items:center;">
            <a href="{{ route('atasan-divisi.notulensi') }}" class="btn-back">
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>
            <button class="btn-add-followup" onclick="toggleFollowUpForm()">
                <i class="bi bi-plus-circle"></i>
                Tambah Tindak Lanjut
            </button>
        </div>
    </div>

    {{-- Info Card --}}
    <div class="detail-card">
        <div class="detail-card-header">
            <h2 class="detail-card-title"><i class="bi bi-info-circle"></i> Informasi Rapat</h2>
        </div>
        <div class="detail-card-body">
            <div class="detail-meta-grid">
                <div class="detail-meta-item">
                    <div class="detail-meta-label"><i class="bi bi-building"></i> Divisi</div>
                    <div class="detail-meta-value">{{ $meetingNote->division->name ?? '-' }}</div>
                </div>
                <div class="detail-meta-item">
                    <div class="detail-meta-label"><i class="bi bi-calendar3"></i> Tanggal Rapat</div>
                    <div class="detail-meta-value">
                        {{ \Carbon\Carbon::parse($meetingNote->meeting_date)->locale('id')->translatedFormat('j F Y') }}
                    </div>
                </div>
                @if($meetingNote->start_time)
                <div class="detail-meta-item">
                    <div class="detail-meta-label"><i class="bi bi-clock"></i> Waktu</div>
                    <div class="detail-meta-value">
                        {{ \Carbon\Carbon::parse($meetingNote->start_time)->format('H:i') }}
                        @if($meetingNote->end_time) – {{ \Carbon\Carbon::parse($meetingNote->end_time)->format('H:i') }} @endif
                    </div>
                </div>
                @endif
                @if($meetingNote->location)
                <div class="detail-meta-item">
                    <div class="detail-meta-label"><i class="bi bi-geo-alt"></i> Lokasi</div>
                    <div class="detail-meta-value">{{ $meetingNote->location }}</div>
                </div>
                @endif
                <div class="detail-meta-item">
                    <div class="detail-meta-label"><i class="bi bi-person-circle"></i> Dibuat Oleh</div>
                    <div class="detail-meta-value">{{ $meetingNote->creator->name ?? '-' }}</div>
                </div>
            </div>

            {{-- Peserta --}}
            @if(count($attendees) > 0)
            <div class="detail-section">
                <div class="detail-section-label"><i class="bi bi-people"></i> Peserta Rapat</div>
                <div class="attendee-chips">
                    @foreach($attendees as $name)
                    <span class="attendee-chip">{{ trim($name) }}</span>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Agenda --}}
            @if($meetingNote->agenda)
            <div class="detail-section">
                <div class="detail-section-label"><i class="bi bi-list-ul"></i> Agenda</div>
                <div class="detail-section-body">{{ $meetingNote->agenda }}</div>
            </div>
            @endif

            {{-- Pembahasan --}}
            @if($meetingNote->discussion)
            <div class="detail-section">
                <div class="detail-section-label"><i class="bi bi-chat-left-text"></i> Pembahasan</div>
                <div class="detail-section-body">{{ $meetingNote->discussion }}</div>
            </div>
            @endif

            {{-- Keputusan --}}
            @if($meetingNote->decisions)
            <div class="detail-section">
                <div class="detail-section-label"><i class="bi bi-check2-square"></i> Keputusan / Kesimpulan</div>
                <div class="detail-section-body">{{ $meetingNote->decisions }}</div>
            </div>
            @endif

            {{-- Catatan tambahan --}}
            @if($meetingNote->notes)
            <div class="detail-section">
                <div class="detail-section-label"><i class="bi bi-sticky"></i> Catatan Tambahan</div>
                <div class="detail-section-body">{{ $meetingNote->notes }}</div>
            </div>
            @endif
        </div>
    </div>

    {{-- Tindak Lanjut Card --}}
    <div class="detail-card">
        <div class="detail-card-header">
            <h2 class="detail-card-title"><i class="bi bi-list-check"></i> Tindak Lanjut</h2>
        </div>
        <div class="detail-card-body" style="padding: 0;">
            @if($meetingNote->followUps->count() > 0)
            <div style="overflow-x: auto;">
                <table class="followup-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tugas</th>
                            <th>Ditugaskan Kepada</th>
                            <th>Tenggat Waktu</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($meetingNote->followUps as $index => $fu)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                {{ $fu->task }}
                                @if($fu->notes)
                                <div style="font-size:0.75rem;color:#9ca3af;margin-top:0.25rem;">{{ $fu->notes }}</div>
                                @endif
                            </td>
                            <td>{{ $fu->assignedTo->name ?? '-' }}</td>
                            <td>
                                {{ \Carbon\Carbon::parse($fu->due_date)->locale('id')->translatedFormat('j F Y') }}
                                @if(\Carbon\Carbon::parse($fu->due_date)->isPast() && $fu->status !== 'completed')
                                <div style="color:#dc2626;font-size:0.75rem;font-weight:600;">
                                    <i class="bi bi-exclamation-triangle"></i> Terlambat
                                </div>
                                @endif
                            </td>
                            <td>
                                @if($fu->status === 'pending')
                                <span class="followup-status status-pending"><i class="bi bi-clock"></i> Menunggu</span>
                                @elseif($fu->status === 'in_progress')
                                <span class="followup-status status-progress"><i class="bi bi-arrow-repeat"></i> Diproses</span>
                                @else
                                <span class="followup-status status-completed"><i class="bi bi-check-circle-fill"></i> Selesai</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="an-empty-state" style="padding: 2.5rem 2rem;">
                <i class="bi bi-clipboard-check an-empty-icon" style="font-size: 2.5rem;"></i>
                <h3 class="an-empty-title" style="font-size:1rem;">Belum ada tindak lanjut</h3>
                <p class="an-empty-text">Tambahkan tindak lanjut untuk rapat ini.</p>
            </div>
            @endif

            {{-- Form Tambah Tindak Lanjut --}}
            <div class="followup-form-card" id="followUpForm" style="display: none; margin: 1rem 1.75rem 1.75rem;">
                <h4 class="followup-form-title"><i class="bi bi-plus-circle-fill"></i> Tambah Tindak Lanjut Baru</h4>
                <form method="POST" action="{{ route('atasan-divisi.notulensi.follow-up.store', $meetingNote->id) }}">
                    @csrf
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Ditugaskan Kepada <span style="color:#ef4444;">*</span></label>
                            <select name="assigned_to" class="form-control" required>
                                <option value="">-- Pilih Anggota --</option>
                                @foreach($divisionUsers as $du)
                                <option value="{{ $du->id }}">{{ $du->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tenggat Waktu <span style="color:#ef4444;">*</span></label>
                            <input type="date" name="due_date" class="form-control" required
                                   min="{{ now()->addDay()->format('Y-m-d') }}">
                        </div>
                        <div class="form-group full-width">
                            <label class="form-label">Tugas / Deskripsi <span style="color:#ef4444;">*</span></label>
                            <textarea name="task" class="form-control" rows="3"
                                      placeholder="Deskripsi tugas yang harus dikerjakan..." required></textarea>
                        </div>
                        <div class="form-group full-width">
                            <label class="form-label">Catatan (Opsional)</label>
                            <input type="text" name="notes" class="form-control"
                                   placeholder="Catatan tambahan...">
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="button" class="btn-cancel-form" onclick="toggleFollowUpForm()">Batal</button>
                        <button type="submit" class="btn-submit">
                            <i class="bi bi-check-circle"></i>
                            Simpan Tindak Lanjut
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

<script>
function toggleDropdown(event, dropdownId) {
    event.preventDefault();
    const dropdown = document.getElementById(dropdownId);
    const allDropdowns = document.querySelectorAll('.nav-dropdown');
    allDropdowns.forEach(dd => {
        if (dd.id !== dropdownId) dd.classList.remove('show');
    });
    dropdown.classList.toggle('show');
}

document.addEventListener('click', function(event) {
    if (!event.target.closest('.nav-item')) {
        document.querySelectorAll('.nav-dropdown').forEach(dd => dd.classList.remove('show'));
    }
});

function toggleFollowUpForm() {
    const form = document.getElementById('followUpForm');
    const isHidden = form.style.display === 'none' || form.style.display === '';
    form.style.display = isHidden ? 'block' : 'none';
    if (isHidden) {
        form.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}
</script>
@endsection
