@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<!-- Welcome Section -->
<div class="alert alert-info mb-4" style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); border: none; color: white;">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <i class="fas fa-welcome me-2"></i>
            <strong>Selamat datang, {{ Auth::user()->name }}!</strong>
            <span style="margin-left: 10px; opacity: 0.9;">Anda login sebagai <strong>{{ ucfirst(Auth::user()->role) }}</strong></span>
        </div>
        <span style="font-size: 0.9rem; opacity: 0.8;">{{ Auth::user()->email }}</span>
    </div>
</div>

@if(Auth::user()->isCustomer())
    <!-- Customer Dashboard -->
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card">
                <div class="stat-icon primary">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="stat-label">Total Booking</div>
                <div class="stat-value">{{ $totalBookings ?? 0 }}</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card">
                <div class="stat-icon warning">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-label">Menunggu Konfirmasi</div>
                <div class="stat-value">{{ $pendingBookings ?? 0 }}</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card">
                <div class="stat-icon success">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-label">Dikonfirmasi</div>
                <div class="stat-value">{{ ($totalBookings ?? 0) - ($pendingBookings ?? 0) }}</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card">
                <div class="stat-icon info">
                    <i class="fas fa-history"></i>
                </div>
                <div class="stat-label">Selesai</div>
                <div class="stat-value">0</div>
            </div>
        </div>
    </div>
    
    <!-- Recent Bookings -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-calendar-check me-2"></i>Booking Terbaru</h5>
            <a href="{{ route('bookings.create') }}" class="btn btn-primary" style="padding: 0.5rem 1rem;">
                <i class="fas fa-plus me-2"></i>Buat Booking Baru
            </a>
        </div>
        <div class="card-body">
            @if(isset($bookings) && $bookings->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Lapangan</th>
                                <th>Tanggal</th>
                                <th>Jam</th>
                                <th>Harga</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bookings as $booking)
                                <tr>
                                    <td><span class="badge" style="background-color: #6366f1; color: white;">BK{{ str_pad($booking->id, 3, '0', STR_PAD_LEFT) }}</span></td>
                                    <td><strong>{{ $booking->lapangan->nama ?? '-' }}</strong></td>
                                    <td>{{ $booking->tanggal->format('d M Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($booking->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($booking->jam_selesai)->format('H:i') }}</td>
                                    <td><strong>{{ formatRupiah($booking->total_harga) }}</strong></td>
                                    <td>{!! getStatusBadge($booking->status) !!}</td>
                                    <td>
                                        <a href="{{ route('bookings.show', $booking->id) }}" class="btn btn-sm btn-primary" style="padding: 0.25rem 0.5rem;">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-calendar fa-3x" style="color: #cbd5e1; margin-bottom: 15px;"></i>
                    <h5 style="color: #64748b; margin-bottom: 15px;">Belum ada booking</h5>
                    <p style="color: #94a3b8; margin-bottom: 20px;">Mulai buat booking pertama Anda sekarang untuk memesan lapangan.</p>
                    <a href="{{ route('bookings.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Buat Booking Pertama
                    </a>
                </div>
            @endif
        </div>
    </div>

@elseif(Auth::user()->isManager())
    <!-- Manager Dashboard -->
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card">
                <div class="stat-icon primary">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="stat-label">Total Booking</div>
                <div class="stat-value">{{ $totalBookings ?? 0 }}</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card">
                <div class="stat-icon warning">
                    <i class="fas fa-hourglass-start"></i>
                </div>
                <div class="stat-label">Menunggu Konfirmasi</div>
                <div class="stat-value">{{ $pendingBookings ?? 0 }}</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card">
                <div class="stat-icon info">
                    <i class="fas fa-user-friends"></i>
                </div>
                <div class="stat-label">Total Customer</div>
                <div class="stat-value">{{ $totalCustomers ?? 0 }}</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card">
                <div class="stat-icon success">
                    <i class="fas fa-football-ball"></i>
                </div>
                <div class="stat-label">Lapangan Aktif</div>
                <div class="stat-value">{{ $totalLapangan ?? 0 }}</div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Pending Bookings -->
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-inbox me-2"></i>Booking Menunggu Konfirmasi</h5>
                </div>
                <div class="card-body">
                    @if(isset($pendingBookingsList) && $pendingBookingsList->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Kode</th>
                                        <th>Customer</th>
                                        <th>Lapangan</th>
                                        <th>Tanggal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pendingBookingsList as $booking)
                                        <tr>
                                            <td><span class="badge" style="background-color: #6366f1; color: white;">BK{{ str_pad($booking->id, 3, '0', STR_PAD_LEFT) }}</span></td>
                                            <td>{{ $booking->user->name }}</td>
                                            <td>{{ $booking->lapangan->nama }}</td>
                                            <td>{{ $booking->tanggal->format('d M Y') }}</td>
                                            <td>
                                                <a href="{{ route('bookings.show', $booking->id) }}" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-check me-1"></i>Konfirmasi
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-check-circle fa-2x" style="color: #10b981;"></i>
                            <p class="mt-3 text-muted">Tidak ada booking menunggu konfirmasi</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-lightning-bolt me-2"></i>Aksi Cepat</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('lapangans.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-football-ball me-2"></i>Kelola Lapangan
                        </a>
                        <a href="{{ route('bookings.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-list me-2"></i>Lihat Semua Booking
                        </a>
                        <a href="{{ route('keuangan.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-chart-bar me-2"></i>Laporan Keuangan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

@elseif(Auth::user()->isAdmin() || Auth::user()->isSuperAdmin())
    <!-- Admin/SuperAdmin Dashboard -->
    <!-- Key Metrics -->
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card">
                <div class="stat-icon primary">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-label">Total User</div>
                <div class="stat-value">{{ $totalUsers ?? 0 }}</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card">
                <div class="stat-icon success">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="stat-label">Total Booking</div>
                <div class="stat-value">{{ $totalBookings ?? 0 }}</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card">
                <div class="stat-icon info">
                    <i class="fas fa-wallet"></i>
                </div>
                <div class="stat-label">Pendapatan</div>
                <div class="stat-value">Rp 0</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card">
                <div class="stat-icon warning">
                    <i class="fas fa-football-ball"></i>
                </div>
                <div class="stat-label">Lapangan</div>
                <div class="stat-value">{{ $totalLapangan ?? 0 }}</div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- System Activity -->
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-activity me-2"></i>Aktivitas Terbaru</h5>
                </div>
                <div class="card-body">
                    @if(isset($activities) && $activities->count() > 0)
                        <div class="list-group">
                            @foreach($activities->take(5) as $activity)
                                <div class="list-group-item border">
                                    <div class="d-flex w-100 justify-content-between mb-2">
                                        <h6 class="mb-0">{{ $activity->action ?? 'Activity' }}</h6>
                                        <small class="text-muted">{{ $activity->created_at->diffForHumans() }}</small>
                                    </div>
                                    <p class="mb-0 small text-muted">{{ $activity->description ?? 'No description' }}</p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <p class="text-muted">Tidak ada aktivitas</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Quick Management -->
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-cog me-2"></i>Manajemen</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('users.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-users-cog me-2"></i>Kelola User
                        </a>
                        <a href="{{ route('lapangans.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-football-ball me-2"></i>Kelola Lapangan
                        </a>
                        @if(Auth::user()->isSuperAdmin())
                            <a href="{{ route('settings.index') }}" class="btn btn-outline-primary">
                                <i class="fas fa-sliders-h me-2"></i>Pengaturan Web
                            </a>
                        @endif
                        <a href="{{ route('keuangan.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-chart-line me-2"></i>Laporan Keuangan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

@else
    <!-- Guest Dashboard -->
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="fas fa-smile fa-3x" style="color: #6366f1; margin-bottom: 20px;"></i>
            <h4>Selamat datang di Dashboard</h4>
            <p class="text-muted">Silakan hubungi administrator untuk mengakses fitur lengkap.</p>
        </div>
    </div>

@endif

@endsection

