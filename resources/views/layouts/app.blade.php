<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - SISURAT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/main.css') }}" rel="stylesheet">
    @yield('styles')
    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-brand">SISURAT</div>
            <div class="sidebar-subtitle">Sistem Informasi Surat</div>
        </div>
        
        <nav class="sidebar-nav">
            @yield('sidebar')
        </nav>
        
        <div class="sidebar-footer">
            <div class="user-info">
                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="user-details">
                    <div class="user-name">{{ auth()->user()->name }}</div>
                    <div class="user-role">{{ auth()->user()->role->display_name }}</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="bi bi-box-arrow-right"></i>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Topbar -->
        <div class="topbar">
            <div class="page-breadcrumb">
                @yield('breadcrumb')
            </div>
            <div class="topbar-right">
                <div class="topbar-user">
                    <i class="bi bi-person-circle"></i>
                    <span>{{ auth()->user()->name }}</span>
                </div>
                <div class="topbar-date">
                    {{ now()->format('d M Y') }}
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="content-wrapper">
            @if(session('success'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
            </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sidebar dropdown (Pengajuan Surat, Notulensi, dll)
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

        // Buka otomatis dropdown yang berisi halaman aktif
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.nav-item').forEach(function (item) {
                if (item.querySelector('.nav-link.active')) {
                    const dropdown = item.querySelector('.nav-dropdown');
                    if (dropdown) {
                        dropdown.classList.add('show');
                    }
                }
            });
        });
    </script>
    @yield('scripts')
    @stack('scripts')
</body>
</html>
