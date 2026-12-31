<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - SISURAT</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/forgot-password.css') }}">
</head>
<body>
    <div class="forgot-container">
        <div class="forgot-card">
            <h1 class="forgot-title">Lupa Password</h1>
            <p class="forgot-desc">
                Masukkan email Anda dan kami akan mengirimkan link untuk reset password.
            </p>

            @if(session('status'))
                <div class="alert-box alert-success" role="alert">
                    {{ session('status') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert-box alert-error" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        class="form-input @error('email') is-invalid @enderror" 
                        value="{{ old('email') }}" 
                        placeholder="email@contoh.com" 
                        required 
                        autofocus
                    >
                    @error('email')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn-reset">
                    Kirim Link Reset
                </button>
            </form>

            <div class="back-link-wrapper">
                <a href="{{ route('login') }}" class="back-link">
                    Kembali ke Login
                </a>
            </div>
        </div>
    </div>
</body>
</html>
