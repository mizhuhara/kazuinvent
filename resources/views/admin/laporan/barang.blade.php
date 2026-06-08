@extends('layouts.app')
@section('title', 'Laporan Barang')
@section('breadcrumb')<li class="breadcrumb-item active">Laporan Barang</li>@endsection

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="page-title"><i class="bi bi-box-seam me-2 text-primary"></i>Laporan Data Barang</h1>
            <p class="page-subtitle">Daftar seluruh aset barang inventaris dengan filter periode</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('laporan.barang', array_merge(request()->all(), ['format' => 'excel'])) }}" class="btn btn-success">
                <i class="bi bi-file-excel me-1"></i>Export Excel
            </a>
            <a href="{{ route('laporan.barang', array_merge(request()->all(), ['format' => 'pdf'])) }}" class="btn btn-danger">
                <i class="bi bi-file-pdf me-1"></i>Export PDF
            </a>
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-primary-subtle rounded p-3 me-3">
                        <i class="bi bi-box-seam fs-3 text-primary"></i>
                    </div>
                    <div>
                        <h6 class="text-muted text-uppercase small mb-1">Total Barang</h6>
                        <h3 class="fw-bold mb-0">{{ $barangs->count() }}</h3>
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
                        <i class="bi bi-box fs-3 text-success"></i>
                    </div>
                    <div>
                        <h6 class="text-muted text-uppercase small mb-1">Total Stok</h6>
                        <h3 class="fw-bold mb-0">{{ $barangs->sum('stok') }}</h3>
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
                        <i class="bi bi-tag fs-3 text-warning"></i>
                    </div>
                    <div>
                        <h6 class="text-muted text-uppercase small mb-1">Kategori</h6>
                        <h3 class="fw-bold mb-0">{{ $barangs->pluck('kategori.nama_kategori')->unique()->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-info-subtle rounded p-3 me-3">
                        <i class="bi bi-geo-alt fs-3 text-info"></i>
                    </div>
                    <div>
                        <h6 class="text-muted text-uppercase small mb-1">Lokasi</h6>
                        <h3 class="fw-bold mb-0">{{ $barangs->pluck('lokasi.nama_lokasi')->unique()->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter -->
<div class="card mb-3">
    <div class="card-body py-3">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Periode</label>
                <select name="periode" class="form-select">
                    <option value="">-- Semua Periode --</option>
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
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Kategori</label>
                <select name="kategori" class="form-select">
                    <option value="">-- Semua --</option>
                    @foreach(\App\Models\Kategori::all() as $kat)
                    <option value="{{ $kat->id }}" {{ request('kategori') == $kat->id ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Lokasi</label>
                <select name="lokasi" class="form-select">
                    <option value="">-- Semua --</option>
                    @foreach(\App\Models\Lokasi::all() as $lok)
                    <option value="{{ $lok->id }}" {{ request('lokasi') == $lok->id ? 'selected' : '' }}>{{ $lok->nama_lokasi }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-funnel me-1"></i>Filter</button>
                <a href="{{ route('laporan.barang') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table id="tabelBarang" class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="px-3">No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Stok</th>
                        <th>Satuan</th>
                        <th>Kondisi</th>
                        <th>Tanggal Input</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barangs as $i => $brg)
                    <tr>
                        <td class="px-3">{{ $i + 1 }}</td>
                        <td><code>{{ $brg->kode_barang }}</code></td>
                        <td class="fw-semibold">{{ $brg->nama_barang }}</td>
                        <td>{{ $brg->kategori?->nama_kategori ?? '-' }}</td>
                        <td>{{ $brg->lokasi?->nama_lokasi ?? '-' }}</td>
                        <td class="text-center"><span class="badge bg-secondary">{{ $brg->stok }}</span></td>
                        <td>{{ $brg->satuan }}</td>
                        <td>
                            <span class="badge bg-{{ $brg->kondisi_badge }}">{{ $brg->kondisi_label }}</span>
                        </td>
                        <td class="small">{{ $brg->created_at->format('d/m/Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            Tidak ada data barang yang ditemukan untuk filter ini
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
        $('#tabelBarang').DataTable();
    });
</script>
@endpush
