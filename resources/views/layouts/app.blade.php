<!DOCTYPE html>
<html lang="en">

@php
// Helper functions
if (!function_exists('formatRupiah')) {
    function formatRupiah($amount) {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}

if (!function_exists('getStatusBadge')) {
    function getStatusBadge($status) {
        $badges = [
            'pending' => '<span class="badge badge-pending">Pending</span>',
            'confirmed' => '<span class="badge badge-confirmed">Confirmed</span>',
            'rejected' => '<span class="badge badge-rejected">Rejected</span>',
            'completed' => '<span class="badge badge-completed">Completed</span>',
            'cancelled' => '<span class="badge badge-cancelled">Cancelled</span>',
            'aktif' => '<span class="badge badge-confirmed">Aktif</span>',
            'tidak_aktif' => '<span class="badge badge-rejected">Tidak Aktif</span>',
            'verified' => '<span class="badge badge-confirmed">Verified</span>',
        ];
        
        return $badges[$status] ?? '<span class="badge badge-default">' . ucfirst($status) . '</span>';
    }
}


if (!function_exists('getPaymentBadgeHtml')) {
    function getPaymentBadgeHtml($status) {
        $badges = [
            'pending' => '<span class="badge badge-pending">Pending</span>',
            'verified' => '<span class="badge badge-confirmed">Verified</span>',
            'rejected' => '<span class="badge badge-rejected">Rejected</span>'
        ];
        
        return $badges[$status] ?? '<span class="badge badge-default">' . ucfirst($status) . '</span>';
    }
}
@endphp

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} - @yield('title', 'Dashboard')</title>
    
    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Select2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    
    <style>
        :root {
            --primary-color: #6366f1;
            --primary-dark: #4f46e5;
            --secondary-color: #ec4899;
            --accent-color: #f59e0b;
            --success-color: #10b981;
            --danger-color: #ef4444;
            --warning-color: #eab308;
            --info-color: #06b6d4;
            --bg-light: #f8fafc;
            --bg-white: #ffffff;
            --border-color: #e2e8f0;
            --text-dark: #1e293b;
            --text-light: #64748b;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: var(--bg-light);
            color: var(--text-dark);
            font-family: 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', sans-serif;
            min-height: 100vh;
        }

        /* Sidebar Styling */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            width: 260px;
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            padding: 0;
            overflow-y: auto;
            z-index: 1000;
            box-shadow: 0 10px 40px rgba(99, 102, 241, 0.2);
            transition: all 0.3s ease;
        }

        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 3px;
        }

        .sidebar .navbar-brand {
            color: white;
            padding: 1.75rem;
            font-size: 1.5rem;
            font-weight: 700;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .sidebar .navbar-brand i {
            font-size: 2rem;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.85);
            padding: 0.875rem 1.5rem;
            border-radius: 8px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            margin: 0.25rem 0.75rem;
            border-left: none;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
        }

        .sidebar .nav-link:hover {
            color: white;
            background-color: rgba(255, 255, 255, 0.15);
            transform: translateX(8px);
        }

        .sidebar .nav-link.active {
            background-color: rgba(255, 255, 255, 0.25);
            color: white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .sidebar .nav-link i {
            width: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar .user-section {
            padding: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.15);
            margin-top: auto;
            background: rgba(0, 0, 0, 0.1);
        }

        .sidebar .user-info {
            color: white;
            margin-bottom: 0;
        }

        .sidebar .user-info .user-name {
            font-weight: 600;
            font-size: 0.95rem;
        }

        .sidebar .user-info .user-role {
            font-size: 0.8rem;
            opacity: 0.9;
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            min-height: 100vh;
            background-color: var(--bg-light);
            padding: 30px;
        }

        /* Top Navigation Bar */
        .navbar-top {
            background: var(--bg-white);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            border-radius: 12px;
            margin-bottom: 30px;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .navbar-top h2 {
            color: var(--text-dark);
            font-weight: 600;
            margin: 0;
            font-size: 1.75rem;
        }

        /* Cards */
        .card {
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: var(--bg-white);
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            border-radius: 12px 12px 0 0;
            color: white;
            padding: 20px;
            border: none;
        }

        .card-header h5, .card-header h6 {
            color: white;
            margin: 0;
            font-weight: 600;
        }

        .card-header i {
            margin-right: 10px;
        }

        .card-body {
            padding: 20px;
        }

        .card-title {
            color: var(--text-dark);
            font-weight: 600;
            margin-bottom: 15px;
        }

        /* Form styling */
        .form-label {
            color: var(--text-dark);
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-control, .form-select {
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 10px 12px;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        /* List styling */
        .list-group-item {
            border: 1px solid var(--border-color);
            border-radius: 8px;
            margin-bottom: 10px;
            transition: all 0.2s ease;
        }

        .list-group-item:hover {
            background-color: var(--bg-light);
            border-color: var(--primary-color);
        }

        /* Buttons */
        .btn {
            border-radius: 8px;
            padding: 0.6rem 1.2rem;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.3);
            background: linear-gradient(135deg, var(--primary-dark) 0%, #4338ca 100%);
            color: white;
        }

        .btn-success {
            background: var(--success-color);
            color: white;
        }

        .btn-success:hover {
            background: #059669;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.3);
            color: white;
        }

        .btn-danger {
            background: var(--danger-color);
            color: white;
        }

        .btn-danger:hover {
            background: #dc2626;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.3);
            color: white;
        }

        .btn-warning {
            background: var(--accent-color);
            color: white;
        }

        .btn-warning:hover {
            background: #d97706;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(245, 158, 11, 0.3);
            color: white;
        }

        /* Badges */
        .badge {
            padding: 0.5rem 0.75rem;
            border-radius: 6px;
            font-weight: 500;
            font-size: 0.85rem;
        }

        .badge-pending {
            background-color: #fef3c7;
            color: #92400e;
        }

        .badge-confirmed {
            background-color: #dcfce7;
            color: #166534;
        }

        .badge-rejected {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .badge-completed {
            background-color: #cffafe;
            color: #164e63;
        }

        .badge-cancelled {
            background-color: #f3f4f6;
            color: #374151;
        }

        .badge-default {
            background-color: #e5e7eb;
            color: #1f2937;
        }

        /* Tables */
        .table {
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid var(--border-color);
        }

        .table thead th {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
            border: none;
            font-weight: 600;
            padding: 15px;
        }

        .table tbody td {
            padding: 15px;
            border-color: var(--border-color);
            vertical-align: middle;
        }

        .table tbody tr {
            transition: all 0.2s ease;
        }

        .table tbody tr:hover {
            background-color: var(--bg-light);
        }

        /* Alerts */
        .alert {
            border-radius: 10px;
            border: 1px solid;
            padding: 15px;
            margin-bottom: 20px;
        }

        .alert-success {
            background-color: #dcfce7;
            border-color: #86efac;
            color: #166534;
        }

        .alert-danger {
            background-color: #fee2e2;
            border-color: #fca5a5;
            color: #991b1b;
        }

        .alert-info {
            background-color: #cffafe;
            border-color: #a5f3fc;
            color: #164e63;
        }

        .alert-warning {
            background-color: #fef3c7;
            border-color: #fde047;
            color: #92400e;
        }

        /* Stats Cards */
        .stat-card {
            background: var(--bg-white);
            border-radius: 12px;
            padding: 20px;
            border: 1px solid var(--border-color);
            text-align: center;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        }

        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 10px;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            margin-left: auto;
            margin-right: auto;
        }

        .stat-icon.primary {
            background: rgba(99, 102, 241, 0.1);
            color: var(--primary-color);
        }

        .stat-icon.success {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success-color);
        }

        .stat-icon.warning {
            background: rgba(245, 158, 11, 0.1);
            color: var(--accent-color);
        }

        .stat-icon.info {
            background: rgba(6, 182, 212, 0.1);
            color: var(--info-color);
        }

        .stat-label {
            color: var(--text-light);
            font-size: 0.9rem;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-value {
            color: var(--text-dark);
            font-size: 1.75rem;
            font-weight: 700;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                padding: 10px;
            }

            .main-content {
                margin-left: 0;
                padding: 15px;
            }

            .navbar-top {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
        }

        /* Animations */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card {
            animation: slideIn 0.3s ease;
        }

        .stat-card {
            animation: slideIn 0.4s ease;
        }

        /* Scrollbar styling */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--bg-light);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary-color);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-dark);
        }
    </style>
</head>
<body>
    @if(Auth::check())
        <!-- Modern Sidebar -->
        <nav class="sidebar">
            <div class="navbar-brand">
                <i class="fas fa-futbol"></i>
                <span>{{ config('app.name') }}</span>
            </div>
            
            <ul class="nav flex-column mt-3">
                <!-- Dashboard -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" 
                       href="{{ route('dashboard') }}">
                        <i class="fas fa-chart-line"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                
                <!-- Bookings -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('bookings.*') ? 'active' : '' }}" 
                       href="{{ route('bookings.index') }}">
                        <i class="fas fa-calendar-alt"></i>
                        <span>
                            @if(Auth::user()->isCustomer())
                                Booking Saya
                            @elseif(Auth::user()->isManager())
                                Konfirmasi
                            @else
                                Semua Booking
                            @endif
                        </span>
                    </a>
                </li>
                
                <!-- Lapangans -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('lapangans.*') ? 'active' : '' }}" 
                       href="{{ route('lapangans.index') }}">
                        <i class="fas fa-football-ball"></i>
                        <span>
                            @if(Auth::user()->isCustomer())
                                Cari Lapangan
                            @else
                                Kelola Lapangan
                            @endif
                        </span>
                    </a>
                </li>
                
                <!-- Users - hanya admin dan superadmin -->
                @if(Auth::user()->isAdmin() || Auth::user()->isSuperAdmin())
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" 
                           href="{{ route('users.index') }}">
                            <i class="fas fa-users"></i>
                            <span>Kelola User</span>
                        </a>
                    </li>
                @endif
                
                <!-- Keuangan - manager dan admin -->
                @if(Auth::user()->isManager() || Auth::user()->isAdmin())
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('keuangan.*') ? 'active' : '' }}" 
                           href="{{ route('keuangan.index') }}">
                            <i class="fas fa-wallet"></i>
                            <span>Keuangan</span>
                        </a>
                    </li>
                @endif
                
                <!-- Settings - hanya superadmin -->
                @if(Auth::user()->isSuperAdmin())
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}" 
                           href="{{ route('settings.index') }}">
                            <i class="fas fa-sliders-h"></i>
                            <span>Pengaturan</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('permissions.*') ? 'active' : '' }}" 
                           href="{{ route('users.index') }}">
                            <i class="fas fa-shield-alt"></i>
                            <span>Hak Akses</span>
                        </a>
                    </li>
                @endif
                
                <!-- Activities -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('activities.*') ? 'active' : '' }}" 
                       href="{{ route('activities.index') }}">
                        <i class="fas fa-history"></i>
                        <span>Log Activity</span>
                    </a>
                </li>
            </ul>

            <!-- User Section -->
            <div class="user-section">
                <div class="user-info">
                    <div class="user-name">
                        <i class="fas fa-user-circle me-2"></i>{{ Auth::user()->name }}
                    </div>
                    <div class="user-role">{{ ucfirst(Auth::user()->role) }}</div>
                </div>
                <a class="nav-link mt-3" href="{{ route('logout') }}" 
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>
        </nav>
        
        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Navigation Bar -->
            <div class="navbar-top">
                <h2>@yield('title', 'Dashboard')</h2>
                <div class="text-muted" style="font-size: 0.9rem;">
                    <i class="fas fa-clock me-2"></i>
                    <span id="current-time"></span>
                </div>
            </div>
            
            <!-- Flash Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <strong>Sukses!</strong> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <strong>Error!</strong> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Perhatian!</strong> Silakan periksa kembali input Anda.
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @yield('content')
        </main>
    @else
        @yield('content')
    @endif

    <!-- Logout Form -->
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery (dibutuhkan Select2) -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    
    <!-- JavaScript Helper Functions -->
    <script>
        // Update current time
        function updateTime() {
            const now = new Date();
            const options = { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' };
            document.getElementById('current-time').textContent = now.toLocaleDateString('id-ID', options);
        }
        updateTime();
        setInterval(updateTime, 60000);

        // Format number to Rupiah
        function formatRupiah(amount) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
        }
        
        // Get status badge HTML
        function getStatusBadgeHtml(status) {
            const badges = {
                'pending': '<span class="badge badge-pending">Pending</span>',
                'confirmed': '<span class="badge badge-confirmed">Confirmed</span>',
                'rejected': '<span class="badge badge-rejected">Rejected</span>',
                'completed': '<span class="badge badge-completed">Completed</span>',
                'cancelled': '<span class="badge badge-cancelled">Cancelled</span>',
                'aktif': '<span class="badge badge-confirmed">Aktif</span>',
                'tidak_aktif': '<span class="badge badge-rejected">Tidak Aktif</span>',
                'verified': '<span class="badge badge-confirmed">Verified</span>',
            };
            
            return badges[status] || '<span class="badge badge-default">' + status.charAt(0).toUpperCase() + status.slice(1) + '</span>';
        }
        
        // Get payment badge HTML
        function getPaymentBadgeHtml(status) {
            const badges = {
                'pending': '<span class="badge badge-pending">Pending</span>',
                'verified': '<span class="badge badge-confirmed">Verified</span>',
                'rejected': '<span class="badge badge-rejected">Rejected</span>'
            };
            
            return badges[status] || '<span class="badge badge-default">' + status.charAt(0).toUpperCase() + status.slice(1) + '</span>';
        }
    </script>
    
    @yield('scripts')
</body>
</html>
