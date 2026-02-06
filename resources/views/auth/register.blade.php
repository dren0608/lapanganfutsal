@extends('layouts.auth')

@section('title', 'Register')

@section('content')
<div class="login-wrapper">
    <!-- Left Side - Branding -->
    <div class="login-branding">
        <div class="brand-icon">
            <i class="fas fa-users"></i>
        </div>
        <h1 class="brand-title">Bergabunglah</h1>
        <p class="brand-subtitle">dengan ManFutsal Community</p>
        
        <div class="brand-features">
            <div class="feature-item">
                <i class="fas fa-check"></i>
                <span>Akses semua fitur premium</span>
            </div>
            <div class="feature-item">
                <i class="fas fa-check"></i>
                <span>Nikmati kemudahan booking</span>
            </div>
            <div class="feature-item">
                <i class="fas fa-check"></i>
                <span>Dapatkan notifikasi real-time</span>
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
                <h2>Daftar Akun</h2>
                <p>Buat akun baru Anda</p>
            </div>
            
            <div class="login-body">
                <form method="POST" action="{{ route('register.store') }}" id="registerForm">
                    @csrf
                    
                    <!-- Row 1: Nama dan Email -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                        <div class="form-group">
                            <label for="name">
                                <i class="fas fa-user"></i> Nama Lengkap
                            </label>
                            <input 
                                type="text" 
                                id="name" 
                                name="name" 
                                class="@error('name') is-invalid @enderror"
                                value="{{ old('name') }}" 
                                placeholder="Nama Anda"
                                required
                                autofocus
                            >
                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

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
                                placeholder="Email Anda"
                                required
                            >
                            @error('email')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <!-- Row 2: Password dan Konfirmasi -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                        <div class="form-group">
                            <label for="password">
                                <i class="fas fa-lock"></i> Password
                            </label>
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                class="@error('password') is-invalid @enderror"
                                placeholder="Minimal 8 karakter"
                                required
                            >
                            @error('password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password_confirmation">
                                <i class="fas fa-lock"></i> Konfirmasi Password
                            </label>
                            <input 
                                type="password" 
                                id="password_confirmation" 
                                name="password_confirmation" 
                                class="@error('password_confirmation') is-invalid @enderror"
                                placeholder="Ulangi password"
                                required
                            >
                            @error('password_confirmation')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <!-- Row 3: Phone dan Address -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                        <div class="form-group">
                            <label for="phone">
                                <i class="fas fa-phone"></i> No. HP
                            </label>
                            <input 
                                type="tel" 
                                id="phone" 
                                name="phone" 
                                class="@error('phone') is-invalid @enderror"
                                value="{{ old('phone') }}" 
                                placeholder="Nomor telepon (opsional)"
                            >
                            @error('phone')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="address">
                                <i class="fas fa-map-marker-alt"></i> Alamat
                            </label>
                            <input 
                                type="text" 
                                id="address" 
                                name="address" 
                                class="@error('address') is-invalid @enderror"
                                value="{{ old('address') }}" 
                                placeholder="Alamat (opsional)"
                            >
                            @error('address')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <!-- Terms Checkbox -->
                    <div style="margin-bottom: 1.5rem; display: flex; align-items: flex-start;">
                        <input 
                            type="checkbox" 
                            id="terms" 
                            name="terms"
                            class="form-check-input" 
                            required
                            style="margin-right: 0.5rem; margin-top: 0.25rem;"
                        >
                        <label class="form-check-label" for="terms" style="font-size: 0.85rem; color: #2d3436;">
                            Saya setuju dengan <a href="#" class="forgot-password" style="color: #ff6b6b;">syarat dan ketentuan</a>
                        </label>
                    </div>

                    <button type="submit" class="btn-login">
                        <span class="btn-text">Daftar Sekarang</span>
                        <div class="btn-loader">
                            <div class="spinner"></div>
                        </div>
                    </button>
                </form>
                
                <div class="divider">
                    <span>atau</span>
                </div>
                
                <div style="text-align: center; margin-top: 1.5rem;">
                    <p style="color: #2d3436; font-size: 0.9rem; margin-bottom: 0;">
                        Sudah punya akun? 
                        <a href="{{ route('login') }}" class="forgot-password" style="color: #ff6b6b;">
                            Login di sini
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Show loader on form submit
document.getElementById('registerForm').addEventListener('submit', function() {
    const btn = this.querySelector('.btn-login');
    const btnText = btn.querySelector('.btn-text');
    const btnLoader = btn.querySelector('.btn-loader');
    
    btnText.style.opacity = '0';
    btnLoader.style.display = 'block';
    btn.disabled = true;
});
</script>

<style>
    .form-group input.is-invalid {
        border-color: #dc3545 !important;
        background-color: #fff5f5 !important;
    }
    
    .form-group input.is-invalid:focus {
        box-shadow: 0 0 0 4px rgba(220, 53, 69, 0.1) !important;
    }

    @media (max-width: 768px) {
        .login-wrapper {
            flex-direction: column;
        }

        .login-branding {
            flex: 0 0 100%;
            margin-bottom: 2rem;
        }

        .login-form-wrapper {
            flex: 0 0 100%;
        }

        [style*="grid-template-columns: 1fr 1fr"] {
            grid-template-columns: 1fr !important;
        }
    }
</style>
@endsection
