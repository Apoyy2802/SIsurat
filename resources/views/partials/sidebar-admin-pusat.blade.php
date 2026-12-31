{{--
    Sidebar navigasi Admin Pusat (satu sumber untuk semua halaman Admin Pusat).
    Dipakai melalui: @include('partials.sidebar-admin-pusat') di dalam @section('sidebar').
--}}
<div class="nav-item">
    <a href="{{ route('admin-pusat.dashboard') }}"
       class="nav-link {{ Request::routeIs('admin-pusat.dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid-fill"></i>
        Dashboard
    </a>
</div>

<div class="nav-item">
    <a href="{{ route('admin-pusat.pengajuan') }}"
       class="nav-link {{ Request::routeIs('admin-pusat.pengajuan*') ? 'active' : '' }}">
        <i class="bi bi-file-earmark-check"></i>
        Pengajuan Surat
    </a>
</div>

<div class="nav-item">
    <a href="{{ route('admin-pusat.users') }}"
       class="nav-link {{ Request::routeIs('admin-pusat.users*') ? 'active' : '' }}">
        <i class="bi bi-people"></i>
        User Management
    </a>
</div>

<div class="nav-item">
    <a href="{{ route('admin-pusat.divisi') }}"
       class="nav-link {{ Request::routeIs('admin-pusat.divisi*') ? 'active' : '' }}">
        <i class="bi bi-diagram-3"></i>
        Divisi
    </a>
</div>

<div class="nav-item">
    <a href="{{ route('admin-pusat.kode-surat') }}"
       class="nav-link {{ Request::routeIs('admin-pusat.kode-surat*') ? 'active' : '' }}">
        <i class="bi bi-code-square"></i>
        Kode Surat
    </a>
</div>

<div class="nav-item">
    <a href="{{ route('admin-pusat.semua-surat') }}"
       class="nav-link {{ Request::routeIs('admin-pusat.semua-surat*') ? 'active' : '' }}">
        <i class="bi bi-file-earmark-text"></i>
        Semua Surat
    </a>
</div>

<div class="nav-item">
    <a href="{{ route('admin-pusat.notulensi') }}"
       class="nav-link {{ Request::routeIs('admin-pusat.notulensi*') ? 'active' : '' }}">
        <i class="bi bi-journal-text"></i>
        Semua Notulensi
    </a>
</div>

<div class="nav-item">
    <a href="{{ route('admin-pusat.arsip') }}"
       class="nav-link {{ Request::routeIs('admin-pusat.arsip') ? 'active' : '' }}">
        <i class="bi bi-archive"></i>
        Arsip
    </a>
</div>

<div class="nav-item">
    <a href="{{ route('admin-pusat.pengaturan') }}"
       class="nav-link {{ Request::routeIs('admin-pusat.pengaturan*') ? 'active' : '' }}">
        <i class="bi bi-gear"></i>
        Pengaturan
    </a>
</div>
