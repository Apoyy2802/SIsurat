@extends('layouts.app')

@section('title', 'Pengaturan')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/settings-admin-pusat.css') }}">
@endsection

@section('sidebar')
@include('partials.sidebar-admin-pusat')
@endsection

@section('content')
<div class="settings-container">
    <h1 class="page-title">Pengaturan Akun</h1>

    @if($errors->any())
    <div class="alert alert-danger">
        <strong>Terjadi kesalahan!</strong>
        <ul>
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @if(session('success'))
    <div class="alert alert-success">
        <i class="bi bi-check-circle-fill"></i>
        {{ session('success') }}
    </div>
    @endif

    <!-- Profile Card -->
    <div class="settings-card">
        <div class="card-header">
            <h2 class="card-title">Profil Anda</h2>
            <p class="card-subtitle">Informasi dasar tentang akun Anda</p>
        </div>
        <div class="card-body">
            <div class="profile-grid">
                <div class="profile-item">
                    <span class="label">Nama Lengkap</span>
                    <span class="value">{{ $user->name }}</span>
                </div>
                <div class="profile-item">
                    <span class="label">Email</span>
                    <span class="value">{{ $user->email }}</span>
                </div>
                <div class="profile-item">
                    <span class="label">Role</span>
                    <span class="value">
                        <span class="badge badge-primary">Admin Pusat</span>
                    </span>
                </div>
                <div class="profile-item">
                    <span class="label">Status Akun</span>
                    <span class="value">
                        <span class="badge {{ $user->is_active ? 'badge-success' : 'badge-danger' }}">
                            {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Profile Form -->
    <div class="settings-card">
        <div class="card-header">
            <h2 class="card-title">Edit Profil</h2>
            <p class="card-subtitle">Perbarui informasi pribadi Anda</p>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin-pusat.pengaturan.update') }}">
                @csrf
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Nama Lengkap <span class="required">*</span></label>
                        <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email <span class="required">*</span></label>
                        <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="phone">Nomor Telepon</label>
                    <input type="tel" id="phone" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" placeholder="08123456789">
                </div>

                <div class="form-group">
                    <label for="bio">Bio</label>
                    <textarea id="bio" name="bio" class="form-control" rows="3" placeholder="Ceritakan tentang diri Anda">{{ old('bio', $user->bio) }}</textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Change Password Form -->
    <div class="settings-card">
        <div class="card-header">
            <h2 class="card-title">Ubah Password</h2>
            <p class="card-subtitle">Pastikan password Anda aman</p>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin-pusat.pengaturan.password') }}">
                @csrf

                <div class="form-group">
                    <label for="current_password">Password Lama <span class="required">*</span></label>
                    <input type="password" id="current_password" name="current_password" class="form-control" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="password">Password Baru <span class="required">*</span></label>
                        <input type="password" id="password" name="password" class="form-control" required>
                        <small class="form-text">Minimal 8 karakter</small>
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Konfirmasi Password <span class="required">*</span></label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-shield-lock"></i>
                        Ubah Password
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
    const allDropdowns = document.querySelectorAll('.nav-dropdown');
    
    allDropdowns.forEach(dd => {
        if (dd.id !== dropdownId) {
            dd.classList.remove('show');
        }
    });
    
    dropdown.classList.toggle('show');
}

document.addEventListener('click', function(event) {
    if (!event.target.closest('.nav-item')) {
        document.querySelectorAll('.nav-dropdown').forEach(dd => {
            dd.classList.remove('show');
        });
    }
});
</script>
@endsection
