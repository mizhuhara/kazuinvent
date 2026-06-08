@extends('layouts.app')

@section('title', 'Dashboard Saya')

@section('breadcrumb')
<li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="page-title">👤 Dashboard Saya</h1>
            <p class="page-subtitle">Halo, <strong>{{ auth()->user()->name }}</strong>! Pantau status peminjaman dan barang yang tersedia.</p>
        </div>
        <div class="text-muted small">
            <i class="bi bi-calendar3 me-1"></i>{{ now()->translatedFormat('l, d F Y') }}
        </div>
    </div>
</div>

<!-- My Stats -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="stat-card text-white" style="background: linear-gradient(135deg, #4f46e5, #7c3aed)">
            <div>
                <div class="stat-value">{{ $stats['total_peminjaman'] }}</div>
                <div class="stat-label">Total Peminjaman</div>
            </div>
            <div class="stat-icon" style="background:rgba(255,255,255,.2)">
                <i class="bi bi-arrow-left-right"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card text-white" style="background: linear-gradient(135deg, #059669, #10b981)">
            <div>
                <div class="stat-value">{{ $stats['sedang_dipinjam'] }}</div>
                <div class="stat-label">Sedang Dipinjam</div>
            </div>
            <div class="stat-icon" style="background:rgba(255,255,255,.2)">
                <i class="bi bi-box-seam"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card text-white" style="background: linear-gradient(135deg, #d97706, #f59e0b)">
            <div>
                <div class="stat-value">{{ $stats['menunggu_approval'] }}</div>
                <div class="stat-label">Menunggu Approval</div>
            </div>
            <div class="stat-icon" style="background:rgba(255,255,255,.2)">
                <i class="bi bi-hourglass-split"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card text-white" style="background: linear-gradient(135deg, #0284c7, #0891b2)">
            <div>
                <div class="stat-value">{{ $stats['sudah_dikembalikan'] }}</div>
                <div class="stat-label">Sudah Dikembalikan</div>
            </div>
            <div class="stat-icon" style="background:rgba(255,255,255,.2)">
                <i class="bi bi-check-circle"></i>
            </div>
        </div>
    </div>
</div>

<!-- Quick Action: Ajukan Peminjaman -->
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card border-primary">
            <div class="card-body d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <h5 class="mb-1"><i class="bi bi-plus-circle text-primary me-2"></i>Butuh Barang?</h5>
                    <p class="text-muted mb-0 small">Ajukan peminjaman barang untuk keperluan kerja atau kegiatan.</p>
                </div>
                <a href="{{ route('peminjaman.create') }}" class="btn btn-primary px-4">
                    <i class="bi bi-plus-lg me-1"></i>Ajukan Peminjaman Baru
                </a>
            </div>
        </div>
    </div>
</div>

<!-- My Recent Peminjaman + Available Items -->
<div class="row g-3 mb-4">
    <div class="col-12 col-xl-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock-history me-2 text-primary"></i>Riwayat Peminjaman Saya</span>
                <a href="{{ route('peminjaman.index') }}" class="btn btn-sm btn-light">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="px-3">No Peminjaman</th>
                                <th>Keperluan</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($myPeminjaman as $p)
                            <tr>
                                <td class="px-3">
                                    <a href="{{ route('peminjaman.show', $p) }}" class="text-decoration-none fw-semibold small">
                                        {{ $p->no_peminjaman }}
                                    </a>
                                </td>
                                <td class="small text-muted">{{ Str::limit($p->keperluan, 30) }}</td>
                                <td><span class="badge bg-{{ $p->status_badge }}">{{ $p->status_label }}</span></td>
                                <td class="small text-muted">{{ $p->created_at->diffForHumans() }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                Kamu belum pernah melakukan peminjaman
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
            <div class="card-header">
                <i class="bi bi-box-seam me-2 text-success"></i>Barang Tersedia
            </div>
            <div class="card-body p-0">
                @forelse($barangTersedia as $brg)
                <div class="d-flex align-items-center px-3 py-2 border-bottom gap-2">
                    <div class="rounded-2 p-1" style="background:#dcfce7; width:36px; height:36px; display:flex; align-items:center; justify-content:center">
                        <i class="bi bi-box text-success"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold small">{{ $brg->nama_barang }}</div>
                        <div class="text-muted" style="font-size:.75rem">
                            {{ $brg->kategori?->nama_kategori }} · Stok: {{ $brg->stok }}
                        </div>
                    </div>
                    <a href="{{ route('peminjaman.create') }}" class="btn btn-sm btn-outline-success">
                        Pinjam
                    </a>
                </div>
                @empty
                <div class="text-center text-muted py-4">
                    <i class="bi bi-archive fs-2 mb-2 d-block"></i>
                    Tidak ada barang tersedia saat ini
                </div>
                @endforelse
                @if($barangTersedia->count() > 0)
                <div class="p-2 text-center">
                    <a href="{{ route('peminjaman.create') }}" class="btn btn-sm btn-primary">Ajukan Peminjaman</a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
