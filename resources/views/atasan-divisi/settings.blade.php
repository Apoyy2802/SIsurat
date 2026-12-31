@extends('layouts.app')

@section('title', 'Pengaturan')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/settings.css') }}">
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
        <a href="#" class="nav-link" onclick="toggleDropdown(event, 'notulensiDropdown')">
            <i class="bi bi-journal-text"></i>
            Notulensi
            <i class="bi bi-chevron-down dropdown-icon"></i>
        </a>
        <div class="nav-dropdown" id="notulensiDropdown">
            <a href="{{ route('atasan-divisi.notulensi') }}" class="nav-dropdown-item">Daftar Notulensi</a>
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

@section('content')
<div class="settings-container">
    <div class="page-header">
        <div>
            <h1 class="page-title">Pengaturan Akun</h1>
            <nav class="breadcrumb">
                <a href="{{ route('atasan-divisi.dashboard') }}" class="breadcrumb-link">Dashboard</a>
                <span class="breadcrumb-separator">></span>
                <span class="breadcrumb-current">Pengaturan</span>
            </nav>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-error">
            <strong>Terjadi kesalahan!</strong>
            <ul style="margin: 0.5rem 0 0 0; padding-left: 1.5rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    <!-- Profil Singkat -->
    <div class="settings-card" style="margin-bottom: 2rem;">
        <div class="settings-header">
            <h2 class="settings-title">Profil Anda</h2>
            <p class="settings-desc">Informasi dasar tentang akun Anda</p>
        </div>
        <div class="settings-body">
            <div class="profile-info">
                <div class="profile-item">
                    <div class="profile-item-label">Nama Lengkap</div>
                    <div class="profile-item-value">{{ $user->name }}</div>
                </div>
                <div class="profile-item">
                    <div class="profile-item-label">Email</div>
                    <div class="profile-item-value">{{ $user->email }}</div>
                </div>
                <div class="profile-item">
                    <div class="profile-item-label">Divisi</div>
                    <div class="profile-item-value">{{ $user->division->name ?? '-' }}</div>
                </div>
                <div class="profile-item">
                    <div class="profile-item-label">Role</div>
                    <div class="profile-item-value">
                        <span class="status-badge status-active">
                            {{ ucfirst(str_replace('_', ' ', $user->role->name)) }}
                        </span>
                    </div>
                </div>
                <div class="profile-item">
                    <div class="profile-item-label">Status Akun</div>
                    <div class="profile-item-value">
                        <span class="status-badge {{ $user->is_active ? 'status-active' : 'status-inactive' }}">
                            {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                </div>
                <div class="profile-item">
                    <div class="profile-item-label">Terakhir Diperbarui</div>
                    <div class="profile-item-value">{{ $user->updated_at->format('d/m/Y H:i') }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Profil -->
    <div class="settings-card">
        <div class="settings-header">
            <h2 class="settings-title">Edit Informasi Profil</h2>
            <p class="settings-desc">Perbarui informasi pribadi Anda</p>
        </div>
        <div class="settings-body">
            <form method="POST" action="{{ route('atasan-divisi.pengaturan.update') }}">
                @csrf

                <!-- Nama -->
                <div class="form-section">
                    <h3 class="form-section-title">Informasi Dasar</h3>

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="name" class="form-label required">Nama Lengkap</label>
                            <input 
                                type="text" 
                                id="name" 
                                name="name" 
                                class="form-input @error('name') is-invalid @enderror"
                                value="{{ old('name', $user->name) }}"
                                required
                            >
                            @error('name')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email" class="form-label required">Email</label>
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                class="form-input @error('email') is-invalid @enderror"
                                value="{{ old('email', $user->email) }}"
                                required
                            >
                            @error('email')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="phone" class="form-label">Nomor Telepon</label>
                            <input 
                                type="tel" 
                                id="phone" 
                                name="phone" 
                                class="form-input @error('phone') is-invalid @enderror"
                                value="{{ old('phone', $user->phone) }}"
                                placeholder="Misal: 08123456789"
                            >
                            @error('phone')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Biodata -->
                <div class="form-section">
                    <h3 class="form-section-title">Informasi Tambahan</h3>

                    <div class="form-group">
                        <label for="bio" class="form-label">Biografi / Catatan</label>
                        <textarea 
                            id="bio" 
                            name="bio" 
                            class="form-textarea @error('bio') is-invalid @enderror"
                            placeholder="Tuliskan informasi tambahan tentang Anda..."
                        >{{ old('bio', $user->bio) }}</textarea>
                        <span class="form-help">Maksimal 500 karakter</span>
                        @error('bio')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Informasi Divisi -->
                <div class="form-section">
                    <h3 class="form-section-title">Informasi Divisi</h3>

                    <div class="info-box">
                        <div class="info-box-title">Divisi Anda</div>
                        <div class="info-box-text">
                            {{ $user->division->name ?? 'Belum ada divisi' }} ({{ $user->division->code ?? '-' }})
                        </div>
                    </div>

                    <div class="info-box">
                        <div class="info-box-title">Hubungi Administrator</div>
                        <div class="info-box-text">
                            Untuk perubahan divisi atau role, silakan hubungi administrator sistem.
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="form-actions">
                    <a href="{{ route('atasan-divisi.dashboard') }}" class="btn btn-secondary">
                        <i class="bi bi-x-lg"></i>
                        Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function toggleDropdown(event, dropdownId) {
        event.preventDefault();

        const dropdown = document.getElementById(dropdownId);
        if (!dropdown) return;

        // Tutup dropdown lain
        document.querySelectorAll('.nav-dropdown').forEach(function (dd) {
            if (dd.id !== dropdownId) {
                dd.classList.remove('show');
            }
        });

        // Toggle dropdown yang diklik
        dropdown.classList.toggle('show');
    }

    // Tutup semua dropdown saat klik di luar sidebar
    document.addEventListener('click', function (event) {
        if (!event.target.closest('.nav-item')) {
            document.querySelectorAll('.nav-dropdown').forEach(function (dd) {
                dd.classList.remove('show');
            });
        }
    });
</script>
@endsection
