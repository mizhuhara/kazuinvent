@extends('layouts.app')

@section('title', 'Dashboard')

@section('breadcrumb')
<li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="page-title">📊 Dashboard</h1>
            <p class="page-subtitle">Selamat datang, {{ auth()->user()->name }}! Berikut ringkasan inventaris hari ini.</p>
        </div>
        <div class="text-muted small">
            <i class="bi bi-calendar3 me-1"></i>{{ now()->translatedFormat('l, d F Y') }}
        </div>
    </div>
</div>

<!-- Stats Cards Row 1 -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="stat-card text-white" style="background: linear-gradient(135deg, #4f46e5, #7c3aed)">
            <div>
                <div class="stat-value">{{ number_format($stats['total_barang']) }}</div>
                <div class="stat-label">Total Barang</div>
            </div>
            <div class="stat-icon" style="background:rgba(255,255,255,.2)">
                <i class="bi bi-box-seam"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card text-white" style="background: linear-gradient(135deg, #0284c7, #0891b2)">
            <div>
                <div class="stat-value">{{ number_format($stats['total_kategori']) }}</div>
                <div class="stat-label">Kategori</div>
            </div>
            <div class="stat-icon" style="background:rgba(255,255,255,.2)">
                <i class="bi bi-tags"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card text-white" style="background: linear-gradient(135deg, #059669, #10b981)">
            <div>
                <div class="stat-value">{{ number_format($stats['total_supplier']) }}</div>
                <div class="stat-label">Supplier</div>
            </div>
            <div class="stat-icon" style="background:rgba(255,255,255,.2)">
                <i class="bi bi-truck"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card text-white" style="background: linear-gradient(135deg, #d97706, #f59e0b)">
            <div>
                <div class="stat-value">{{ number_format($stats['total_user']) }}</div>
                <div class="stat-label">Total User</div>
            </div>
            <div class="stat-icon" style="background:rgba(255,255,255,.2)">
                <i class="bi bi-people"></i>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards Row 2 -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="card p-3 h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 p-2" style="background:#dcfce7">
                    <i class="bi bi-box-arrow-in-down fs-4 text-success"></i>
                </div>
                <div>
                    <div class="fw-bold fs-4">{{ number_format($stats['total_masuk_bulan_ini']) }}</div>
                    <div class="text-muted small">Masuk Bulan Ini</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card p-3 h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 p-2" style="background:#fee2e2">
                    <i class="bi bi-box-arrow-up fs-4 text-danger"></i>
                </div>
                <div>
                    <div class="fw-bold fs-4">{{ number_format($stats['total_keluar_bulan_ini']) }}</div>
                    <div class="text-muted small">Keluar Bulan Ini</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card p-3 h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 p-2" style="background:#dbeafe">
                    <i class="bi bi-arrow-left-right fs-4 text-primary"></i>
                </div>
                <div>
                    <div class="fw-bold fs-4">{{ number_format($stats['total_dipinjam']) }}</div>
                    <div class="text-muted small">Sedang Dipinjam</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card p-3 h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 p-2" style="background:#fef9c3">
                    <i class="bi bi-exclamation-triangle fs-4 text-warning"></i>
                </div>
                <div>
                    <div class="fw-bold fs-4">{{ number_format($stats['total_rusak']) }}</div>
                    <div class="text-muted small">Barang Rusak</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-3 mb-4">
    <!-- Barang Masuk vs Keluar (7 Hari) -->
    <div class="col-12 col-xl-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-graph-up-arrow me-2 text-primary"></i>Barang Masuk & Keluar (7 Hari Terakhir)</span>
            </div>
            <div class="card-body">
                <canvas id="chartMasukKeluar" height="100"></canvas>
            </div>
        </div>
    </div>

    <!-- Peminjaman Status -->
    <div class="col-12 col-xl-4">
        <div class="card h-100">
            <div class="card-header">
                <i class="bi bi-pie-chart me-2 text-info"></i>Status Peminjaman
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="chartPeminjaman" style="max-height:220px"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Monthly Chart + Stok Rendah -->
<div class="row g-3 mb-4">
    <div class="col-12 col-xl-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-bar-chart me-2 text-success"></i>Tren Barang Masuk & Keluar ({{ now()->year }})
            </div>
            <div class="card-body">
                <canvas id="chartMonthly" height="100"></canvas>
            </div>
        </div>
    </div>

    <!-- Stok Rendah Alert -->
    <div class="col-12 col-xl-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-exclamation-diamond text-danger me-2"></i>Stok Rendah</span>
                <span class="badge bg-danger">{{ $stats['stok_rendah'] }}</span>
            </div>
            <div class="card-body p-0">
                @forelse($barangStokRendah as $brg)
                <div class="d-flex align-items-center px-3 py-2 border-bottom gap-2">
                    <div class="rounded-2 p-1" style="background:#fee2e2; width:36px; height:36px; display:flex; align-items:center; justify-content:center">
                        <i class="bi bi-box text-danger"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold small">{{ $brg->nama_barang }}</div>
                        <div class="text-muted" style="font-size:.75rem">{{ $brg->kategori?->nama_kategori }}</div>
                    </div>
                    <span class="badge bg-danger">{{ $brg->stok }}</span>
                </div>
                @empty
                <div class="text-center text-muted py-4">
                    <i class="bi bi-check-circle-fill fs-2 text-success mb-2 d-block"></i>
                    Semua stok dalam batas aman
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Recent Peminjaman + Aktivitas -->
<div class="row g-3">
    <!-- Recent Peminjaman -->
    <div class="col-12 col-xl-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock-history me-2 text-primary"></i>Peminjaman Terbaru</span>
                <a href="{{ route('peminjaman.index') }}" class="btn btn-sm btn-light">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="px-3">No Peminjaman</th>
                                <th>Peminjam</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentPeminjaman as $p)
                            <tr>
                                <td class="px-3">
                                    <a href="{{ route('peminjaman.show', $p) }}" class="text-decoration-none fw-semibold small">
                                        {{ $p->no_peminjaman }}
                                    </a>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $p->peminjam?->avatar_url }}" class="rounded-circle" width="24" height="24">
                                        <span class="small">{{ $p->peminjam?->name }}</span>
                                    </div>
                                </td>
                                <td><span class="badge bg-{{ $p->status_badge }}">{{ $p->status_label }}</span></td>
                                <td class="small text-muted">{{ $p->created_at->diffForHumans() }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">Belum ada data peminjaman</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Aktivitas -->
    <div class="col-12 col-xl-5">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-activity me-2 text-info"></i>Aktivitas Terbaru</span>
                <a href="{{ route('laporan.audit-log') }}" class="btn btn-sm btn-light">Lihat Log</a>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($recentActivities as $log)
                    <div class="list-group-item px-3 py-2">
                        <div class="d-flex gap-2 align-items-start">
                            <div class="mt-1">
                                <span class="badge bg-{{ $log->event_badge }} rounded-circle p-1" style="font-size:.65rem">
                                    <i class="{{ $log->event_icon }}"></i>
                                </span>
                            </div>
                            <div class="flex-grow-1">
                                <div class="small fw-semibold">{{ $log->description }}</div>
                                <div class="d-flex gap-2 align-items-center mt-1">
                                    <span class="text-muted" style="font-size:.72rem">
                                        {{ $log->user?->name ?? 'System' }}
                                    </span>
                                    <span class="text-muted" style="font-size:.7rem">·</span>
                                    <span class="text-muted" style="font-size:.72rem">{{ $log->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center text-muted py-3 px-3">Belum ada aktivitas</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Chart colors
const colors = {
    primary: '#4f46e5',
    success: '#059669',
    danger: '#dc2626',
    warning: '#d97706',
    info: '#0284c7',
    purple: '#7c3aed',
    orange: '#ea580c',
};

// Chart Masuk vs Keluar (7 hari)
const ctx1 = document.getElementById('chartMasukKeluar').getContext('2d');
new Chart(ctx1, {
    type: 'line',
    data: {
        labels: {!! json_encode($chartLabels) !!},
        datasets: [
            {
                label: 'Barang Masuk',
                data: {!! json_encode($chartMasuk) !!},
                borderColor: colors.success,
                backgroundColor: 'rgba(5,150,105,.1)',
                fill: true,
                tension: 0.4,
                pointRadius: 5,
                pointBackgroundColor: colors.success,
            },
            {
                label: 'Barang Keluar',
                data: {!! json_encode($chartKeluar) !!},
                borderColor: colors.danger,
                backgroundColor: 'rgba(220,38,38,.1)',
                fill: true,
                tension: 0.4,
                pointRadius: 5,
                pointBackgroundColor: colors.danger,
            },
        ]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'top' } },
        scales: {
            y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,.05)' } },
            x: { grid: { display: false } }
        }
    }
});

// Chart Peminjaman (Donut)
const ctx2 = document.getElementById('chartPeminjaman').getContext('2d');
const pStats = {!! json_encode($peminjamanStats) !!};
new Chart(ctx2, {
    type: 'doughnut',
    data: {
        labels: Object.keys(pStats).map(k => k.charAt(0).toUpperCase() + k.slice(1)),
        datasets: [{
            data: Object.values(pStats),
            backgroundColor: [colors.warning, colors.info, colors.danger, colors.primary, colors.success, '#94a3b8'],
            borderWidth: 0,
        }]
    },
    options: {
        responsive: true,
        cutout: '65%',
        plugins: {
            legend: { position: 'bottom', labels: { padding: 12, font: { size: 12 } } }
        }
    }
});

// Chart Monthly
const months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
const ctx3 = document.getElementById('chartMonthly').getContext('2d');
new Chart(ctx3, {
    type: 'bar',
    data: {
        labels: months,
        datasets: [
            {
                label: 'Barang Masuk',
                data: {!! json_encode($monthlyMasukData) !!},
                backgroundColor: 'rgba(5,150,105,.8)',
                borderRadius: 6,
            },
            {
                label: 'Barang Keluar',
                data: {!! json_encode($monthlyKeluarData) !!},
                backgroundColor: 'rgba(220,38,38,.8)',
                borderRadius: 6,
            }
        ]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'top' } },
        scales: {
            y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,.05)' } },
            x: { grid: { display: false } }
        }
    }
});
</script>
@endpush
