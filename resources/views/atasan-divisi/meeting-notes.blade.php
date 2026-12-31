@extends('layouts.app')

@section('title', 'Daftar Notulensi untuk Atasan')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/atasan-notulensi.css') }}">
@endsection

@section('sidebar')
    <div class="nav-item">
        <a href="{{ route('atasan-divisi.dashboard') }}" class="nav-link">
            <i class="bi bi-grid-fill"></i>
            Dashboard
        </a>
    </div>

    {{-- Pengajuan Surat --}}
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

    {{-- Notulensi --}}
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
    <span class="breadcrumb-current">Daftar Notulensi</span>
@endsection

@section('content')
<div class="atasan-notulensi-container">

    {{-- Alerts --}}
    @if(session('success'))
    <div class="an-alert an-alert-success">
        <i class="bi bi-check-circle-fill"></i>
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="an-alert an-alert-error">
        <i class="bi bi-exclamation-triangle-fill"></i>
        {{ session('error') }}
    </div>
    @endif

    {{-- Page Header --}}
    <div class="page-header" style="margin-bottom: 1.5rem;">
        <h1 class="an-page-title">Daftar Notulensi untuk Atasan</h1>
    </div>

    {{-- Main Card --}}
    <div class="an-card">

        {{-- Card Header --}}
        <div class="an-card-header">
            <h2 class="an-card-title">Notulensi dari Divisi</h2>
            <p class="an-card-desc">Daftar rapat dan notulensi yang dibuat oleh masing-masing divisi</p>
        </div>

        {{-- Division Filter Tabs --}}
        <div class="an-filter-tabs">
            <a href="{{ route('atasan-divisi.notulensi', array_merge(request()->except('division', 'page'), ['division' => 'all'])) }}"
               class="an-tab {{ $selectedDivision === 'all' ? 'active' : '' }}">
                Semua Divisi
            </a>
            @foreach($divisions as $div)
            <a href="{{ route('atasan-divisi.notulensi', array_merge(request()->except('division', 'page'), ['division' => $div->code])) }}"
               class="an-tab {{ $selectedDivision === $div->code ? 'active' : '' }}">
                {{ $div->code }}
            </a>
            @endforeach
        </div>

        {{-- Table --}}
        @if($meetingNotes->count() > 0)
        <div class="an-table-wrapper">
            <table class="an-table">
                <thead>
                    <tr>
                        <th class="col-no">No</th>
                        <th>Judul Rapat</th>
                        <th>Divisi</th>
                        <th>Tanggal Rapat</th>
                        <th>Dibuat Oleh</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($meetingNotes as $index => $note)
                    @php
                        $divCode = strtolower($note->division->code ?? '');
                        $badgeClass = '';
                        if ($divCode === 'lpq') $badgeClass = 'badge-lpq';
                        elseif ($divCode === 'saq') $badgeClass = 'badge-saq';
                        elseif ($divCode === 'ptd') $badgeClass = 'badge-ptd';

                        $attendees = [];
                        if ($note->attendees) {
                            $decoded = json_decode($note->attendees, true);
                            $attendees = is_array($decoded) ? $decoded : explode(',', $note->attendees);
                        }
                    @endphp
                    <tr>
                        <td class="col-no">{{ $meetingNotes->firstItem() + $index }}</td>
                        <td>
                            <span class="an-note-title">{{ \Str::limit($note->title, 55) }}</span>
                        </td>
                        <td>
                            <span class="an-division-badge {{ $badgeClass }}">{{ $note->division->name ?? '-' }}</span>
                        </td>
                        <td>
                            <span class="an-date">
                                {{ \Carbon\Carbon::parse($note->meeting_date)->locale('id')->translatedFormat('j F Y') }}
                            </span>
                        </td>
                        <td>
                            <span class="an-creator">{{ $note->creator->name ?? '-' }}</span>
                        </td>
                        <td>
                            <div class="an-action-group">
                                {{-- Tombol lihat detail (modal) --}}
                                <button
                                    type="button"
                                    class="an-btn-action btn-view"
                                    title="Lihat Detail"
                                    onclick="openModal({{ $note->id }})"
                                    data-id="{{ $note->id }}"
                                    data-title="{{ e($note->title) }}"
                                    data-meeting-number="{{ e($note->meeting_number) }}"
                                    data-division="{{ e($note->division->name ?? '-') }}"
                                    data-date="{{ \Carbon\Carbon::parse($note->meeting_date)->locale('id')->translatedFormat('j F Y') }}"
                                    data-location="{{ e($note->location ?? '-') }}"
                                    data-agenda="{{ e($note->agenda ?? '-') }}"
                                    data-discussion="{{ e($note->discussion ?? '-') }}"
                                    data-decisions="{{ e($note->decisions ?? '-') }}"
                                    data-attendees="{{ e($note->attendees ?? '[]') }}"
                                    data-creator="{{ e($note->creator->name ?? '-') }}"
                                    data-detail-url="{{ route('atasan-divisi.notulensi.detail', $note->id) }}"
                                >
                                    <i class="bi bi-eye"></i>
                                </button>
                                {{-- Tombol aksi lanjutan (link ke detail) --}}
                                <a href="{{ route('atasan-divisi.notulensi.detail', $note->id) }}"
                                   class="an-btn-action btn-more"
                                   title="Lihat Detail Lengkap">
                                    <i class="bi bi-three-dots"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Card Footer --}}
        <div class="an-card-footer">
            <span class="an-pagination-info">
                Menampilkan {{ $meetingNotes->firstItem() }} - {{ $meetingNotes->lastItem() }} dari {{ $meetingNotes->total() }} data
            </span>
            <div class="an-pagination-controls">
                {{-- Prev --}}
                @if($meetingNotes->onFirstPage())
                    <span class="an-page-btn disabled"><i class="bi bi-chevron-left"></i></span>
                @else
                    <a href="{{ $meetingNotes->previousPageUrl() }}" class="an-page-btn"><i class="bi bi-chevron-left"></i></a>
                @endif

                {{-- Page Numbers --}}
                @for($p = 1; $p <= $meetingNotes->lastPage(); $p++)
                    @if($p == $meetingNotes->currentPage())
                        <span class="an-page-btn active">{{ $p }}</span>
                    @else
                        <a href="{{ $meetingNotes->url($p) }}" class="an-page-btn">{{ $p }}</a>
                    @endif
                @endfor

                {{-- Next --}}
                @if($meetingNotes->hasMorePages())
                    <a href="{{ $meetingNotes->nextPageUrl() }}" class="an-page-btn"><i class="bi bi-chevron-right"></i></a>
                @else
                    <span class="an-page-btn disabled"><i class="bi bi-chevron-right"></i></span>
                @endif

                {{-- Refresh --}}
                <a href="{{ route('atasan-divisi.notulensi') }}" class="an-page-btn" title="Reset Filter"><i class="bi bi-arrow-clockwise"></i></a>
            </div>
        </div>

        @else
        {{-- Empty State --}}
        <div class="an-empty-state">
            <i class="bi bi-journal-text an-empty-icon"></i>
            <h3 class="an-empty-title">Belum ada notulensi</h3>
            <p class="an-empty-text">Tidak ada notulensi rapat yang ditemukan untuk divisi Anda.</p>
        </div>
        @endif

    </div>{{-- end .an-card --}}
</div>{{-- end .atasan-notulensi-container --}}

{{-- Modal Detail Notulensi --}}
<div class="an-modal-overlay" id="noteDetailModal" onclick="closeModalOutside(event)">
    <div class="an-modal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
        <div class="an-modal-header">
            <h3 class="an-modal-title" id="modalTitle">Detail Notulensi</h3>
            <button class="an-modal-close" onclick="closeModal()" title="Tutup">&times;</button>
        </div>
        <div class="an-modal-body">
            {{-- Meta info --}}
            <div class="an-modal-meta">
                <span class="an-meta-item">
                    <i class="bi bi-hash"></i>
                    <span id="modalMeetingNumber">-</span>
                </span>
                <span class="an-meta-item">
                    <i class="bi bi-building"></i>
                    <strong id="modalDivision">-</strong>
                </span>
                <span class="an-meta-item">
                    <i class="bi bi-calendar3"></i>
                    <span id="modalDate">-</span>
                </span>
                <span class="an-meta-item">
                    <i class="bi bi-geo-alt"></i>
                    <span id="modalLocation">-</span>
                </span>
                <span class="an-meta-item">
                    <i class="bi bi-person-circle"></i>
                    <span id="modalCreator">-</span>
                </span>
            </div>

            {{-- Peserta --}}
            <div class="an-detail-section">
                <span class="an-detail-label"><i class="bi bi-people"></i> Peserta Rapat</span>
                <ul class="an-attendee-list" id="modalAttendees"></ul>
            </div>

            {{-- Agenda --}}
            <div class="an-detail-section">
                <span class="an-detail-label"><i class="bi bi-list-ul"></i> Agenda</span>
                <div class="an-detail-value" id="modalAgenda">-</div>
            </div>

            {{-- Pembahasan --}}
            <div class="an-detail-section">
                <span class="an-detail-label"><i class="bi bi-chat-left-text"></i> Pembahasan</span>
                <div class="an-detail-value" id="modalDiscussion">-</div>
            </div>

            {{-- Keputusan --}}
            <div class="an-detail-section">
                <span class="an-detail-label"><i class="bi bi-check2-square"></i> Keputusan / Kesimpulan</span>
                <div class="an-detail-value" id="modalDecisions">-</div>
            </div>
        </div>
        <div class="an-modal-footer">
            <button class="an-btn an-btn-secondary" onclick="closeModal()">Tutup</button>
            <a href="#" id="modalDetailLink" class="an-btn an-btn-primary">
                <i class="bi bi-arrow-right-circle"></i>
                Lihat Detail Lengkap
            </a>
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

function openModal(id) {
    const btn = document.querySelector(`[data-id="${id}"]`);
    if (!btn) return;

    // Title
    document.getElementById('modalTitle').textContent = btn.dataset.title || 'Detail Notulensi';
    document.getElementById('modalMeetingNumber').textContent = btn.dataset.meetingNumber || '-';
    document.getElementById('modalDivision').textContent = btn.dataset.division || '-';
    document.getElementById('modalDate').textContent = btn.dataset.date || '-';
    document.getElementById('modalLocation').textContent = btn.dataset.location || '-';
    document.getElementById('modalCreator').textContent = btn.dataset.creator || '-';
    document.getElementById('modalAgenda').textContent = btn.dataset.agenda || '-';
    document.getElementById('modalDiscussion').textContent = btn.dataset.discussion || '-';
    document.getElementById('modalDecisions').textContent = btn.dataset.decisions || '-';

    // Attendees
    const attendeesList = document.getElementById('modalAttendees');
    attendeesList.innerHTML = '';
    try {
        const attendees = JSON.parse(btn.dataset.attendees || '[]');
        const arr = Array.isArray(attendees) ? attendees : [attendees];
        if (arr.length > 0) {
            arr.forEach(name => {
                const li = document.createElement('li');
                li.className = 'an-attendee-chip';
                li.textContent = String(name).trim();
                attendeesList.appendChild(li);
            });
        } else {
            attendeesList.innerHTML = '<li class="an-attendee-chip">Tidak ada data peserta</li>';
        }
    } catch (e) {
        attendeesList.innerHTML = '<li class="an-attendee-chip">-</li>';
    }

    // Detail link
    document.getElementById('modalDetailLink').href = btn.dataset.detailUrl || '#';

    // Show overlay
    const overlay = document.getElementById('noteDetailModal');
    overlay.classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    const overlay = document.getElementById('noteDetailModal');
    overlay.classList.remove('show');
    document.body.style.overflow = '';
}

function closeModalOutside(event) {
    if (event.target === document.getElementById('noteDetailModal')) {
        closeModal();
    }
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeModal();
});
</script>
@endsection
