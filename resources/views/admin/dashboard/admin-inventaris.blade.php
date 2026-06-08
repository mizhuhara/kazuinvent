@extends('layouts.app')

@section('title', 'Dashboard Admin Inventaris')

@section('breadcrumb')
<li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="page-title">📋 Dashboard Admin Inventaris</h1>
            <p class="page-subtitle">Selamat datang, <strong>{{ auth()->user()->name }}</strong>! Kelola inventaris dan pantau aktivitas operasional.</p>
        </div>
        <div class="text-muted small">
            <i class="bi bi-calendar3 me-1"></i>{{ now()->translatedFormat('l, d F Y') }}
        </div>
    </div>
</div>

<!-- Stats Cards -->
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
                <div class="stat-label">Barang Masuk</div>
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
                <div class="stat-label">Barang Keluar</div>
            </div>
            <div class="stat-icon" style="background:rgba(255,255,255,.2)">
                <i class="bi bi-box-arrow-up"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card text-white position-relative" style="background: linear-gradient(135deg, #d97706, #f59e0b)">
            <div>
                <div class="stat-value">{{ $stats['pending_peminjaman'] }}</div>
                <div class="stat-label">Pending Peminjaman</div>
            </div>
            <div class="stat-icon" style="background:rgba(255,255,255,.2)">
                <i class="bi bi-hourglass-split"></i>
            </div>
            @if($stats['pending_peminjaman'] > 0)
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                {{ $stats['pending_peminjaman'] }}
            </span>
            @endif
        </div>
    </div>
</div>

<!-- Second Row: Quick Actions -->
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-lightning-fill me-2 text-warning"></i>Aksi Cepat
            </div>
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('barang.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i>Tambah Barang
                    </a>
                    <a href="{{ route('barang-masuk.index') }}" class="btn btn-success">
                        <i class="bi bi-box-arrow-in-down me-1"></i>Barang Masuk
                    </a>
                    <a href="{{ route('barang-keluar.index') }}" class="btn btn-danger">
                        <i class="bi bi-box-arrow-up me-1"></i>Barang Keluar
                    </a>
                    <a href="{{ route('peminjaman.index') }}" class="btn btn-info text-white">
                        <i class="bi bi-arrow-left-right me-1"></i>Kelola Peminjaman
                    </a>
                    <a href="{{ route('barang-rusak.index') }}" class="btn btn-warning">
                        <i class="bi bi-exclamation-triangle me-1"></i>Barang Rusak
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Pending Peminjaman + Stok Rendah -->
<div class="row g-3 mb-4">
    <div class="col-12 col-xl-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock-history me-2 text-primary"></i>Peminjaman Menunggu Persetujuan</span>
                <a href="{{ route('peminjaman.index') }}?status=menunggu" class="btn btn-sm btn-light">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="px-3">No Peminjaman</th>
                                <th>Peminjam</th>
                                <th>Item</th>
                                <th>Tanggal</th>
                                <th class="text-end pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendingPeminjaman as $p)
                            <tr>
                                <td class="px-3">
                                    <a href="{{ route('peminjaman.show', $p) }}" class="text-decoration-none fw-semibold small">
                                        {{ $p->no_peminjaman }}
                                    </a>
                                </td>
                                <td>
                                    <span class="small">{{ $p->peminjam?->name }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ $p->items->count() }} item</span>
                                </td>
                                <td class="small text-muted">{{ $p->created_at->diffForHumans() }}</td>
                                <td class="text-end pe-3">
                                    <a href="{{ route('peminjaman.show', $p) }}" class="btn btn-sm btn-primary">
                                        <i class="bi bi-check-circle"></i> Proses
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">
                                <i class="bi bi-check-circle-fill fs-3 text-success d-block mb-2"></i>
                                Tidak ada peminjaman yang menunggu
                            </td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-xl-5">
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
                        <div class="text-muted" style="font-size:.75rem">{{ $brg->kategori?->nama_kategori }} · {{ $brg->lokasi?->nama_lokasi ?? 'Tanpa Lokasi' }}</div>
                    </div>
                    <span class="badge bg-danger">{{ $brg->stok }}</span>
                </div>
                @empty
                <div class="text-center text-muted py-4">
                    <i class="bi bi-check-circle-fill fs-2 text-success mb-2 d-block"></i>
                    Semua stok dalam batas aman
                </div>
                @endforelse
                @if($barangStokRendah->count() > 0)
                <div class="p-2 text-center">
                    <a href="{{ route('barang.index') }}" class="btn btn-sm btn-outline-danger">Kelola Stok</a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="row g-3">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-activity me-2 text-info"></i>Aktivitas Terbaru</span>
                <a href="{{ route('laporan.audit-log') }}" class="btn btn-sm btn-light">Lihat Semua Log</a>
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
                                    <span class="text-muted" style="font-size:.72rem">{{ $log->user?->name ?? 'System' }}</span>
                                    <span class="text-muted" style="font-size:.7rem">·</span>
                                    <span class="text-muted" style="font-size:.72rem">{{ $log->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center text-muted py-3">Belum ada aktivitas</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
