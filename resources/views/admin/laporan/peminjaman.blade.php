@extends('layouts.app')
@section('title', 'Laporan Peminjaman')
@section('breadcrumb')<li class="breadcrumb-item active">Laporan Peminjaman</li>@endsection

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="page-title"><i class="bi bi-arrow-left-right me-2 text-info"></i>Laporan Peminjaman Barang</h1>
            <p class="page-subtitle">Riwayat peminjaman dan pengembalian barang</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('laporan.peminjaman', array_merge(request()->all(), ['format' => 'pdf'])) }}" class="btn btn-danger">
                <i class="bi bi-file-pdf me-1"></i>Export PDF
            </a>
            <a href="{{ route('laporan.peminjaman', array_merge(request()->all(), ['format' => 'excel'])) }}" class="btn btn-success">
                <i class="bi bi-file-excel me-1"></i>Export Excel
            </a>
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-info-subtle rounded p-3 me-3">
                        <i class="bi bi-receipt fs-3 text-info"></i>
                    </div>
                    <div>
                        <h6 class="text-muted text-uppercase small mb-1">Total Pinjam</h6>
                        <h3 class="fw-bold mb-0">{{ $data->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-primary-subtle rounded p-3 me-3">
                        <i class="bi bi-boxes fs-3 text-primary"></i>
                    </div>
                    <div>
                        <h6 class="text-muted text-uppercase small mb-1">Total Barang</h6>
                        <h3 class="fw-bold mb-0">{{ $data->sum('jumlah') }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-success-subtle rounded p-3 me-3">
                        <i class="bi bi-check-circle fs-3 text-success"></i>
                    </div>
                    <div>
                        <h6 class="text-muted text-uppercase small mb-1">Sudah Dikembalikan</h6>
                        <h3 class="fw-bold mb-0">{{ $data->where('status', 'dikembalikan')->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-warning-subtle rounded p-3 me-3">
                        <i class="bi bi-clock fs-3 text-warning"></i>
                    </div>
                    <div>
                        <h6 class="text-muted text-uppercase small mb-1">Belum Dikembalikan</h6>
                        <h3 class="fw-bold mb-0">{{ $data->where('status', 'dipinjam')->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body py-3">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Periode</label>
                <select name="periode" class="form-select">
                    <option value="">-- Semua --</option>
                    <option value="hari_ini" {{ request('periode') === 'hari_ini' ? 'selected' : '' }}>Hari Ini</option>
                    <option value="minggu_ini" {{ request('periode') === 'minggu_ini' ? 'selected' : '' }}>Minggu Ini</option>
                    <option value="bulan_ini" {{ request('periode') === 'bulan_ini' ? 'selected' : '' }}>Bulan Ini</option>
                    <option value="tahun_ini" {{ request('periode') === 'tahun_ini' ? 'selected' : '' }}>Tahun Ini</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Dari Tanggal</label>
                <input type="date" name="tanggal_dari" class="form-control" value="{{ request('tanggal_dari') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Sampai Tanggal</label>
                <input type="date" name="tanggal_sampai" class="form-control" value="{{ request('tanggal_sampai') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Status</label>
                <select name="status" class="form-select">
                    <option value="">-- Semua Status --</option>
                    <option value="dipinjam" {{ request('status') === 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="dikembalikan" {{ request('status') === 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                    <option value="terlambat" {{ request('status') === 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                    <option value="hilang" {{ request('status') === 'hilang' ? 'selected' : '' }}>Hilang</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-funnel me-1"></i>Filter</button>
                <a href="{{ route('laporan.peminjaman') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table id="tabelPeminjaman" class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="px-3">No</th>
                        <th>No Transaksi</th>
                        <th>Tanggal Pinjam</th>
                        <th>Barang</th>
                        <th>Jumlah</th>
                        <th>Peminjam</th>
                        <th>Status</th>
                        <th>Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $i => $p)
                    <tr>
                        <td class="px-3">{{ $i + 1 }}</td>
                        <td><code>{{ $p->no_transaksi }}</code></td>
                        <td>{{ $p->tanggal_pinjam->format('d/m/Y') }}</td>
                        <td>{{ $p->barang?->nama_barang }}</td>
                        <td class="text-center"><span class="badge bg-primary">{{ $p->jumlah }}</span></td>
                        <td>{{ $p->peminjam }}</td>
                        <td><span class="badge bg-{{ $p->status_label_class }}">{{ $p->status_label }}</span></td>
                        <td class="small">{{ $p->user?->name }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            Tidak ada data peminjaman untuk filter ini
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('#tabelPeminjaman').DataTable();
    });
</script>
@endpush
