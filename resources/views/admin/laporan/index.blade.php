@extends('layouts.app')
@section('title', 'Laporan')
@section('breadcrumb')<li class="breadcrumb-item active">Laporan</li>@endsection
@section('content')
<div class="page-header">
    <h1 class="page-title"><i class="bi bi-file-earmark-bar-graph me-2 text-primary"></i>Pusat Laporan</h1>
    <p class="page-subtitle">Buat dan unduh laporan inventaris dalam berbagai format</p>
</div>

<div class="row g-3">
    @php
    $reports = [
        ['title' => 'Laporan Barang', 'desc' => 'Data lengkap seluruh barang inventaris', 'icon' => 'bi-box-seam', 'color' => 'primary', 'route' => 'laporan.barang'],
        ['title' => 'Laporan Barang Masuk', 'desc' => 'Riwayat penerimaan barang berdasarkan periode', 'icon' => 'bi-box-arrow-in-down', 'color' => 'success', 'route' => 'laporan.barang-masuk'],
        ['title' => 'Laporan Barang Keluar', 'desc' => 'Riwayat pengeluaran barang berdasarkan periode', 'icon' => 'bi-box-arrow-up', 'color' => 'danger', 'route' => 'laporan.barang-keluar'],
        ['title' => 'Laporan Peminjaman', 'desc' => 'Riwayat peminjaman dan status pengembalian', 'icon' => 'bi-arrow-left-right', 'color' => 'info', 'route' => 'laporan.peminjaman'],
        ['title' => 'Laporan Barang Rusak', 'desc' => 'Laporan kerusakan dan penanganannya', 'icon' => 'bi-exclamation-triangle', 'color' => 'warning', 'route' => 'laporan.barang-rusak'],
        ['title' => 'Laporan Stock Opname', 'desc' => 'Hasil pencocokan stok fisik vs sistem', 'icon' => 'bi-clipboard-check', 'color' => 'purple', 'route' => 'laporan.stock-opname'],
        ['title' => 'Audit Log', 'desc' => 'Riwayat seluruh aktivitas pengguna', 'icon' => 'bi-shield-check', 'color' => 'dark', 'route' => 'laporan.audit-log'],
    ];
    @endphp

    @foreach($reports as $report)
    <div class="col-md-6 col-xl-4">
        <div class="card h-100 border-0" style="box-shadow: var(--card-shadow)">
            <div class="card-body d-flex gap-3 align-items-start">
                <div class="rounded-3 p-3" style="background:var(--bs-{{ $report['color'] === 'purple' ? 'indigo' : $report['color'] }}-bg, #e0e7ff); min-width:50px; text-align:center">
                    <i class="bi {{ $report['icon'] }} fs-4" style="color:var(--bs-{{ $report['color'] === 'purple' ? 'indigo' : $report['color'] }})"></i>
                </div>
                <div class="flex-grow-1">
                    <h6 class="fw-bold mb-1">{{ $report['title'] }}</h6>
                    <p class="text-muted small mb-3">{{ $report['desc'] }}</p>
                    <div class="d-flex gap-2">
                        <a href="{{ route($report['route']) }}" class="btn btn-sm btn-outline-primary flex-grow-1">
                            <i class="bi bi-eye me-1"></i>Lihat
                        </a>
                        <a href="{{ route($report['route'], ['format' => 'pdf']) }}" class="btn btn-sm btn-outline-danger" title="PDF">
                            <i class="bi bi-file-pdf"></i>
                        </a>
                        <a href="{{ route($report['route'], ['format' => 'excel']) }}" class="btn btn-sm btn-outline-success" title="Excel">
                            <i class="bi bi-file-excel"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
