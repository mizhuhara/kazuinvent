@extends('layouts.app')

@section('title', 'Dashboard Pimpinan')

@section('breadcrumb')
<li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="page-title">📈 Dashboard Pimpinan</h1>
            <p class="page-subtitle">Selamat datang, <strong>{{ auth()->user()->name }}</strong>! Berikut ringkasan eksekutif inventaris perusahaan.</p>
        </div>
        <div class="text-muted small">
            <i class="bi bi-calendar3 me-1"></i>{{ now()->translatedFormat('l, d F Y') }}
        </div>
    </div>
</div>

<!-- Executive Stats -->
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
        <div class="stat-card text-white" style="background: linear-gradient(135deg, #059669, #10b981)">
            <div>
                <div class="stat-value">{{ number_format($stats['total_masuk_bulan_ini']) }}</div>
                <div class="stat-label">Barang Masuk (Bulan Ini)</div>
            </div>
            <div class="stat-icon" style="background:rgba(255,255,255,.2)">
                <i class="bi bi-box-arrow-in-down"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card text-white" style="background: linear-gradient(135deg, #dc2626, #ef4444)">
            <div>
                <div class="stat-value">{{ number_format($stats['total_keluar_bulan_ini']) }}</div>
                <div class="stat-label">Barang Keluar (Bulan Ini)</div>
            </div>
            <div class="stat-icon" style="background:rgba(255,255,255,.2)">
                <i class="bi bi-box-arrow-up"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card text-white" style="background: linear-gradient(135deg, #d97706, #f59e0b)">
            <div>
                <div class="stat-value">{{ $stats['total_dipinjam'] }}</div>
                <div class="stat-label">Barang Dipinjam</div>
            </div>
            <div class="stat-icon" style="background:rgba(255,255,255,.2)">
                <i class="bi bi-arrow-left-right"></i>
            </div>
        </div>
    </div>
</div>

<!-- Annual Charts -->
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
    <div class="col-12 col-xl-4">
        <div class="card h-100">
            <div class="card-header">
                <i class="bi bi-pie-chart me-2 text-info"></i>Komposisi Barang per Kategori
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="chartKategori" style="max-height:250px"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Useful Links for Pimpinan -->
<div class="row g-3">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-link-45deg me-2 text-primary"></i>Akses Cepat Laporan
            </div>
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('laporan.barang') }}" class="btn btn-outline-primary">
                        <i class="bi bi-box me-1"></i>Laporan Barang
                    </a>
                    <a href="{{ route('laporan.barang-masuk') }}" class="btn btn-outline-success">
                        <i class="bi bi-box-arrow-in-down me-1"></i>Laporan Masuk
                    </a>
                    <a href="{{ route('laporan.barang-keluar') }}" class="btn btn-outline-danger">
                        <i class="bi bi-box-arrow-up me-1"></i>Laporan Keluar
                    </a>
                    <a href="{{ route('laporan.peminjaman') }}" class="btn btn-outline-info">
                        <i class="bi bi-arrow-left-right me-1"></i>Laporan Peminjaman
                    </a>
                    <a href="{{ route('laporan.barang-rusak') }}" class="btn btn-outline-warning">
                        <i class="bi bi-exclamation-triangle me-1"></i>Laporan Barang Rusak
                    </a>
                    <a href="{{ route('laporan.stock-opname') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-clipboard-check me-1"></i>Laporan Stock Opname
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const colors = {
    primary: '#4f46e5', success: '#059669', danger: '#dc2626',
    warning: '#d97706', info: '#0284c7', purple: '#7c3aed', orange: '#ea580c',
};

// Chart Monthly
const months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
const ctx1 = document.getElementById('chartMonthly').getContext('2d');
new Chart(ctx1, {
    type: 'bar',
    data: {
        labels: months,
        datasets: [
            {
                label: 'Barang Masuk',
                data: {!! json_encode($monthlyMasukData) !!},
                backgroundColor: 'rgba(5,150,105,.8)', borderRadius: 6,
            },
            {
                label: 'Barang Keluar',
                data: {!! json_encode($monthlyKeluarData) !!},
                backgroundColor: 'rgba(220,38,38,.8)', borderRadius: 6,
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

// Chart Kategori (Pie)
const ctx2 = document.getElementById('chartKategori').getContext('2d');
const kategoriData = {!! json_encode($kategoriStats) !!};
new Chart(ctx2, {
    type: 'pie',
    data: {
        labels: kategoriData.map(k => k.kategori?.nama_kategori ?? 'Tanpa Kategori'),
        datasets: [{
            data: kategoriData.map(k => k.total),
            backgroundColor: [
                '#4f46e5', '#059669', '#d97706', '#dc2626',
                '#0284c7', '#7c3aed', '#ea580c', '#84cc16',
                '#14b8a6', '#f43f5e', '#8b5cf6', '#0ea5e9'
            ],
            borderWidth: 2,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom', labels: { padding: 10, font: { size: 11 } } }
        }
    }
});
</script>
@endpush
