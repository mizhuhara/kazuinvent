@extends('layouts.app')
@section('title', 'Laporan Barang Masuk')
@section('breadcrumb')<li class="breadcrumb-item active">Laporan Barang Masuk</li>@endsection

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="page-title"><i class="bi bi-box-arrow-in-down me-2 text-success"></i>Laporan Barang Masuk</h1>
            <p class="page-subtitle">Riwayat penerimaan barang masuk berdasarkan periode</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('laporan.barang-masuk', array_merge(request()->all(), ['format' => 'pdf'])) }}" class="btn btn-danger">
                <i class="bi bi-file-pdf me-1"></i>Export PDF
            </a>
            <a href="{{ route('laporan.barang-masuk', array_merge(request()->all(), ['format' => 'excel'])) }}" class="btn btn-success">
                <i class="bi bi-file-excel me-1"></i>Export Excel
            </a>
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-success-subtle rounded p-3 me-3">
                        <i class="bi bi-receipt fs-3 text-success"></i>
                    </div>
                    <div>
                        <h6 class="text-muted text-uppercase small mb-1">Total Transaksi</h6>
                        <h3 class="fw-bold mb-0">{{ $data->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-primary-subtle rounded p-3 me-3">
                        <i class="bi bi-boxes fs-3 text-primary"></i>
                    </div>
                    <div>
                        <h6 class="text-muted text-uppercase small mb-1">Total Qty Masuk</h6>
                        <h3 class="fw-bold mb-0">{{ $data->sum('jumlah') }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-warning-subtle rounded p-3 me-3">
                        <i class="bi bi-cash-coin fs-3 text-warning"></i>
                    </div>
                    <div>
                        <h6 class="text-muted text-uppercase small mb-1">Total Pengeluaran</h6>
                        <h3 class="fw-bold mb-0">Rp {{ number_format($data->sum('total_harga'), 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body py-3">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Periode</label>
                <select name="periode" class="form-select">
                    <option value="">-- Semua Periode --</option>
                    <option value="hari_ini" {{ request('periode') === 'hari_ini' ? 'selected' : '' }}>Hari Ini</option>
                    <option value="minggu_ini" {{ request('periode') === 'minggu_ini' ? 'selected' : '' }}>Minggu Ini</option>
                    <option value="bulan_ini" {{ request('periode') === 'bulan_ini' ? 'selected' : '' }}>Bulan Ini</option>
                    <option value="tahun_ini" {{ request('periode') === 'tahun_ini' ? 'selected' : '' }}>Tahun Ini</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Dari Tanggal</label>
                <input type="date" name="tanggal_dari" class="form-control" value="{{ request('tanggal_dari') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Sampai Tanggal</label>
                <input type="date" name="tanggal_sampai" class="form-control" value="{{ request('tanggal_sampai') }}">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-funnel me-1"></i>Filter</button>
                <a href="{{ route('laporan.barang-masuk') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table id="tabelBarangMasuk" class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="px-3">No</th>
                        <th>No Transaksi</th>
                        <th>Tanggal</th>
                        <th>Barang</th>
                        <th>Supplier</th>
                        <th>Jumlah</th>
                        <th>Harga Satuan</th>
                        <th>Total Harga</th>
                        <th>Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $i => $bm)
                    <tr>
                        <td class="px-3">{{ $i + 1 }}</td>
                        <td><code>{{ $bm->no_transaksi }}</code></td>
                        <td>{{ $bm->tanggal_masuk->format('d/m/Y') }}</td>
                        <td>{{ $bm->barang?->nama_barang }}</td>
                        <td>{{ $bm->supplier?->nama_supplier ?? '-' }}</td>
                        <td class="text-center"><span class="badge bg-success">+{{ $bm->jumlah }}</span></td>
                        <td>Rp {{ number_format($bm->harga_satuan, 0, ',', '.') }}</td>
                        <td class="fw-semibold">Rp {{ number_format($bm->total_harga, 0, ',', '.') }}</td>
                        <td class="small">{{ $bm->user?->name }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            Tidak ada data barang masuk untuk filter ini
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
        $('#tabelBarangMasuk').DataTable();
    });
</script>
@endpush
