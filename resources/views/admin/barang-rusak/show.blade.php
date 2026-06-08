@extends('layouts.app')
@section('title', 'Detail Barang Rusak')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('barang-rusak.index') }}">Barang Rusak</a></li>
<li class="breadcrumb-item active">{{ $barangRusak->no_laporan }}</li>
@endsection
@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="page-title">Detail Laporan Kerusakan</h1>
        <a href="{{ route('barang-rusak.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    </div>
</div>
<div class="row g-4">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header fw-bold">Informasi Kerusakan</div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr><th width="35%">No Laporan</th><td><code>{{ $barangRusak->no_laporan }}</code></td></tr>
                    <tr><th>Barang</th><td class="fw-semibold">{{ $barangRusak->barang?->nama_barang }}</td></tr>
                    <tr><th>Kode Barang</th><td><code>{{ $barangRusak->barang?->kode_barang }}</code></td></tr>
                    <tr><th>Tanggal Laporan</th><td>{{ $barangRusak->tanggal_laporan->format('d F Y') }}</td></tr>
                    <tr><th>Jenis Kerusakan</th><td>{{ ucfirst($barangRusak->jenis_kerusakan) }}</td></tr>
                    <tr><th>Status Penanganan</th><td><span class="badge bg-{{ $barangRusak->status_badge }}">{{ ucfirst(str_replace('_', ' ', $barangRusak->status_penanganan)) }}</span></td></tr>
                    <tr><th>Pelapor</th><td>{{ $barangRusak->pelapor?->name }}</td></tr>
                    <tr><th>Deskripsi</th><td>{{ $barangRusak->deskripsi_kerusakan }}</td></tr>
                    @if($barangRusak->catatan_penanganan)
                    <tr><th>Catatan Penanganan</th><td>{{ $barangRusak->catatan_penanganan }}</td></tr>
                    @endif
                </table>
            </div>
        </div>

        @if($barangRusak->foto_kerusakan)
        <div class="card mb-4">
            <div class="card-header fw-bold">Foto Kerusakan</div>
            <div class="card-body text-center">
                <img src="{{ asset('storage/' . $barangRusak->foto_kerusakan) }}" class="img-fluid rounded-3" style="max-height:300px">
            </div>
        </div>
        @endif
    </div>
    <div class="col-md-4">
        <!-- Update Status -->
        @if(!in_array($barangRusak->status_penanganan, ['diperbaiki', 'disposal']))
        <div class="card mb-4">
            <div class="card-header fw-bold">Update Status Penanganan</div>
            <div class="card-body">
                <form action="{{ route('barang-rusak.update-status', $barangRusak) }}" method="POST">
                    @csrf @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Status Baru *</label>
                        <select name="status_penanganan" class="form-select" required>
                            <option value="dilaporkan" {{ $barangRusak->status_penanganan === 'dilaporkan' ? 'selected' : '' }}>Dilaporkan</option>
                            <option value="diproses" {{ $barangRusak->status_penanganan === 'diproses' ? 'selected' : '' }}>Diproses</option>
                            <option value="diperbaiki" {{ $barangRusak->status_penanganan === 'diperbaiki' ? 'selected' : '' }}>Diperbaiki</option>
                            <option value="disposal" {{ $barangRusak->status_penanganan === 'disposal' ? 'selected' : '' }}>Disposal</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Catatan</label>
                        <textarea name="catatan_penanganan" class="form-control" rows="2" placeholder="Catatan tindakan...">{{ $barangRusak->catatan_penanganan }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-warning w-100"><i class="bi bi-arrow-repeat me-1"></i>Update Status</button>
                </form>
            </div>
        </div>
        @endif

        <div class="card">
            <div class="card-body text-center p-4">
                <img src="{{ $barangRusak->barang?->foto_url }}" class="img-fluid rounded-3 mb-3" style="max-height:120px">
                <h6>{{ $barangRusak->barang?->nama_barang }}</h6>
                <div class="badge bg-{{ $barangRusak->barang?->kondisi_badge }}">{{ $barangRusak->barang?->kondisi_label }}</div>
                <hr>
                <div class="fw-bold fs-4">{{ $barangRusak->barang?->stok }}</div>
                <div class="text-muted small">Stok Saat Ini</div>
            </div>
        </div>
    </div>
</div>
@endsection
