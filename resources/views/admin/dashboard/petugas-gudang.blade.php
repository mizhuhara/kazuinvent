@extends('layouts.app')

@section('title', 'Dashboard Petugas Gudang')

@section('breadcrumb')
<li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="page-title">📦 Dashboard Petugas Gudang</h1>
            <p class="page-subtitle">Selamat datang, <strong>{{ auth()->user()->name }}</strong>! Pantau aktivitas gudang hari ini.</p>
        </div>
        <div class="text-muted small">
            <i class="bi bi-calendar3 me-1"></i>{{ now()->translatedFormat('l, d F Y') }}
        </div>
    </div>
</div>

<!-- Stats Cards - Focus on today's activities -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-4">
        <div class="stat-card text-white" style="background: linear-gradient(135deg, #059669, #10b981)">
            <div>
                <div class="stat-value">{{ number_format($stats['masuk_hari_ini']) }}</div>
                <div class="stat-label">Barang Masuk Hari Ini</div>
            </div>
            <div class="stat-icon" style="background:rgba(255,255,255,.2)">
                <i class="bi bi-box-arrow-in-down"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-4">
        <div class="stat-card text-white" style="background: linear-gradient(135deg, #dc2626, #ef4444)">
            <div>
                <div class="stat-value">{{ number_format($stats['keluar_hari_ini']) }}</div>
                <div class="stat-label">Barang Keluar Hari Ini</div>
            </div>
            <div class="stat-icon" style="background:rgba(255,255,255,.2)">
                <i class="bi bi-box-arrow-up"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-4">
        <div class="stat-card text-white" style="background: linear-gradient(135deg, #d97706, #f59e0b)">
            <div>
                <div class="stat-value">{{ $stats['stok_rendah'] }}</div>
                <div class="stat-label">Stok Menipis</div>
            </div>
            <div class="stat-icon" style="background:rgba(255,255,255,.2)">
                <i class="bi bi-exclamation-triangle"></i>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-lightning-fill me-2 text-warning"></i>Aksi Cepat
            </div>
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('barang-masuk.index') }}" class="btn btn-success">
                        <i class="bi bi-box-arrow-in-down me-1"></i>Catat Barang Masuk
                    </a>
                    <a href="{{ route('barang-keluar.index') }}" class="btn btn-danger">
                        <i class="bi bi-box-arrow-up me-1"></i>Catat Barang Keluar
                    </a>
                    <a href="{{ route('stock-opname.index') }}" class="btn btn-info text-white">
                        <i class="bi bi-clipboard-check me-1"></i>Stock Opname
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Today's Transactions -->
<div class="row g-3 mb-4">
    <div class="col-12 col-xl-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-box-arrow-in-down text-success me-2"></i>Barang Masuk Hari Ini</span>
                <a href="{{ route('barang-masuk.index') }}" class="btn btn-sm btn-light">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="px-3">Barang</th>
                                <th>Jumlah</th>
                                <th>Supplier</th>
                                <th class="text-end pe-3">Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentMasuk as $m)
                            <tr>
                                <td class="px-3">
                                    <span class="fw-semibold small">{{ $m->barang?->nama_barang }}</span>
                                </td>
                                <td><span class="badge bg-success">{{ $m->jumlah }}</span></td>
                                <td class="small">{{ $m->supplier?->nama_supplier ?? '-' }}</td>
                                <td class="text-end pe-3 text-muted small">{{ $m->created_at->format('H:i') }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                Belum ada barang masuk hari ini
                            </td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-xl-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-box-arrow-up text-danger me-2"></i>Barang Keluar Hari Ini</span>
                <a href="{{ route('barang-keluar.index') }}" class="btn btn-sm btn-light">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="px-3">Barang</th>
                                <th>Jumlah</th>
                                <th>Tujuan</th>
                                <th class="text-end pe-3">Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentKeluar as $k)
                            <tr>
                                <td class="px-3">
                                    <span class="fw-semibold small">{{ $k->barang?->nama_barang }}</span>
                                </td>
                                <td><span class="badge bg-danger">{{ $k->jumlah }}</span></td>
                                <td class="small">{{ $k->tujuan ?? '-' }}</td>
                                <td class="text-end pe-3 text-muted small">{{ $k->created_at->format('H:i') }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                Belum ada barang keluar hari ini
                            </td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stock Alert -->
<div class="row g-3">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-exclamation-diamond text-danger me-2"></i>Barang dengan Stok Menipis</span>
                <span class="badge bg-danger">{{ $stats['stok_rendah'] }}</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="px-3">Kode</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Lokasi</th>
                                <th class="text-end pe-3">Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($barangStokRendah as $brg)
                            <tr>
                                <td class="px-3"><span class="small text-muted">{{ $brg->kode_barang }}</span></td>
                                <td class="fw-semibold small">{{ $brg->nama_barang }}</td>
                                <td><span class="badge bg-secondary">{{ $brg->kategori?->nama_kategori }}</span></td>
                                <td class="small">{{ $brg->lokasi?->nama_lokasi ?? '-' }}</td>
                                <td class="text-end pe-3"><span class="badge bg-danger fs-6">{{ $brg->stok }}</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">
                                <i class="bi bi-check-circle-fill fs-2 text-success mb-2 d-block"></i>
                                Semua stok dalam batas aman
                            </td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
