@extends('layouts.app')
@section('title', 'Laporan Barang Rusak')
@section('breadcrumb')<li class="breadcrumb-item active">Laporan Barang Rusak</li>@endsection

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="page-title"><i class="bi bi-tools me-2 text-warning"></i>Laporan Barang Rusak</h1>
            <p class="page-subtitle">Rekapitulasi barang yang mengalami kerusakan</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('laporan.barang-rusak', array_merge(request()->all(), ['format' => 'excel'])) }}" class="btn btn-success">
                <i class="bi bi-file-earmark-excel me-1"></i>Export Excel
            </a>
            <a href="{{ route('laporan.barang-rusak', array_merge(request()->all(), ['format' => 'pdf'])) }}" class="btn btn-danger">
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
                    <div class="flex-shrink-0 bg-warning-subtle rounded p-3 me-3">
                        <i class="bi bi-receipt fs-3 text-warning"></i>
                    </div>
                    <div>
                        <h6 class="text-muted text-uppercase small mb-1">Total Rusak</h6>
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
                    <div class="flex-shrink-0 bg-danger-subtle rounded p-3 me-3">
                        <i class="bi bi-box fs-3 text-danger"></i>
                    </div>
                    <div>
                        <h6 class="text-muted text-uppercase small mb-1">Total Qty Rusak</h6>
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
                    <div class="flex-shrink-0 bg-secondary-subtle rounded p-3 me-3">
                        <i class="bi bi-clipboard-x fs-3 text-secondary"></i>
                    </div>
                    <div>
                        <h6 class="text-muted text-uppercase small mb-1">Rusak Ringan</h6>
                        <h3 class="fw-bold mb-0">{{ $data->where('kondisi', 'ringan')->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-dark-subtle rounded p-3 me-3">
                        <i class="bi bi-exclamation-triangle fs-3 text-dark"></i>
                    </div>
                    <div>
                        <h6 class="text-muted text-uppercase small mb-1">Rusak Berat</h6>
                        <h3 class="fw-bold mb-0">{{ $data->where('kondisi', 'berat')->count() }}</h3>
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
                <a href="{{ route('laporan.barang-rusak') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table id="tabelBarangRusak" class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="px-3">No</th>
                        <th>No Transaksi</th>
                        <th>Tanggal</th>
                        <th>Barang</th>
                        <th>Jumlah</th>
                        <th>Keterangan</th>
                        <th>Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $i => $br)
                    <tr>
                        <td class="px-3">{{ $i + 1 }}</td>
                        <td><code>{{ $br->no_transaksi }}</code></td>
                        <td>{{ $br->tanggal_rusak->format('d/m/Y') }}</td>
                        <td>{{ $br->barang?->nama_barang }}</td>
                        <td class="text-center"><span class="badge bg-danger">-{{ $br->jumlah }}</span></td>
                        <td>{{ $br->keterangan }}</td>
                        <td class="small">{{ $br->user?->name }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            Tidak ada data barang rusak untuk filter ini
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
        $('#tabelBarangRusak').DataTable();
    });
</script>
@endpush
