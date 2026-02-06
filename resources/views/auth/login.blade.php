@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="login-wrapper">
    <!-- Left Side - Branding -->
    <div class="login-branding">
        <div class="brand-icon">
            <i class="fas fa-futbol"></i>
        </div>
        <h1 class="brand-title">ManFutsal</h1>
        <p class="brand-subtitle">Platform Manajemen Lapangan Futsal</p>
        
        <div class="brand-features">
            <div class="feature-item">
                <i class="fas fa-check"></i>
                <span>Pesan lapangan dengan mudah</span>
            </div>
            <div class="feature-item">
                <i class="fas fa-check"></i>
                <span>Kelola pembayaran otomatis</span>
            </div>
            <div class="feature-item">
                <i class="fas fa-check"></i>
                <span>Akses laporan real-time</span>
            </div>
        </div>
    </div>
    
    <!-- Right Side - Form -->
    <div class="login-form-wrapper">
        <!-- Flash Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Error!</strong> Silakan periksa kembali input Anda.
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="login-card">
            <div class="login-header">
                <h2>Login</h2>
                <p>Masuk ke akun Anda</p>
            </div>
            
            <div class="login-body">
                <form method="POST" action="{{ route('login.store') }}" id="loginForm">
                    @csrf
                    
                    <div class="form-group">
                        <label for="email">
                            <i class="fas fa-envelope"></i> Email
                        </label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            class="@error('email') is-invalid @enderror"
                            value="{{ old('email') }}" 
                            placeholder="Masukkan email Anda"
                            required
                        >
                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">
                            <i class="fas fa-lock"></i> Password
                        </label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            class="@error('password') is-invalid @enderror"
                            placeholder="Masukkan password Anda"
                            required
                        >
                        @error('password')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="remember-forgot">
                        <label class="d-flex align-items-center">
                            <input type="checkbox" class="form-check-input" name="remember">
                            <span class="form-check-label">Ingat saya</span>
                        </label>
                        <a href="#" class="forgot-password">Lupa password?</a>
                    </div>

                    <button type="submit" class="btn-login">
                        <span class="btn-text">Masuk</span>
                        <div class="btn-loader">
                            <div class="spinner"></div>
                        </div>
                    </button>
                </form>
            </div>
        </div>

        <!-- REGISTER SECTION - COMPACT -->
        <div style="margin-top: 1rem; padding: 1rem; background: rgba(255, 255, 255, 0.95); border-radius: 12px; text-align: center; box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08); border: 1px solid rgba(102, 126, 234, 0.1);">
            <p style="color: #2d3436; font-size: 0.9rem; margin: 0 0 0.75rem 0; font-weight: 600;">
                <i class="fas fa-info-circle" style="color: #667eea; margin-right: 0.5rem;"></i>Belum punya akun?
            </p>
            <a href="{{ route('register') }}" style="display: inline-block; width: 100%; padding: 10px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; border-radius: 8px; font-weight: 600; font-size: 0.9rem; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);" class="register-btn">
                <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
            </a>
        </div>
    </div>
</div>

<script>
function fillDemo(email, password) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = password;
    document.getElementById('loginForm').scrollIntoView({ behavior: 'smooth' });
}

// Show loader on form submit
document.getElementById('loginForm').addEventListener('submit', function() {
    const btn = this.querySelector('.btn-login');
    const btnText = btn.querySelector('.btn-text');
    const btnLoader = btn.querySelector('.btn-loader');
    
    btnText.style.opacity = '0';
    btnLoader.style.display = 'block';
    btn.disabled = true;
});

// Register button hover effect
const registerBtn = document.querySelector('.register-btn');
if (registerBtn) {
    registerBtn.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-2px)';
        this.style.boxShadow = '0 8px 25px rgba(102, 126, 234, 0.5)';
    });
    
    registerBtn.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0)';
        this.style.boxShadow = '0 4px 15px rgba(102, 126, 234, 0.3)';
    });
}
</script>
@endsection
