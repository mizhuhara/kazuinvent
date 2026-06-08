@extends('layouts.app')
@section('title', 'Barang Keluar')
@section('breadcrumb')<li class="breadcrumb-item active">Barang Keluar</li>@endsection
@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="page-title"><i class="bi bi-box-arrow-up me-2 text-danger"></i>Barang Keluar</h1>
            <p class="page-subtitle">Catat pengeluaran barang, stok akan otomatis berkurang</p>
        </div>
        <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg me-1"></i>Tambah Barang Keluar
        </button>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control" placeholder="🔍 Cari no transaksi..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <input type="date" name="tanggal_dari" class="form-control" value="{{ request('tanggal_dari') }}">
            </div>
            <div class="col-md-3">
                <input type="date" name="tanggal_sampai" class="form-control" value="{{ request('tanggal_sampai') }}">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-primary flex-grow-1">Filter</button>
                <a href="{{ route('barang-keluar.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th class="px-3">No Transaksi</th><th>Barang</th><th>Tanggal</th><th>Jumlah</th><th>Tujuan</th><th>Jenis</th><th>Petugas</th><th class="text-center">Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse($barangKeluars as $bk)
                    <tr>
                        <td class="px-3"><code class="small">{{ $bk->no_transaksi }}</code></td>
                        <td>
                            <div class="fw-semibold small">{{ $bk->barang?->nama_barang }}</div>
                            <code class="text-muted" style="font-size:.7rem">{{ $bk->barang?->kode_barang }}</code>
                        </td>
                        <td class="small">{{ $bk->tanggal_keluar->format('d/m/Y') }}</td>
                        <td><span class="badge bg-danger fs-6">-{{ $bk->jumlah }}</span></td>
                        <td class="small">{{ $bk->tujuan }}</td>
                        <td><span class="badge bg-secondary small">{{ ucfirst($bk->jenis_keluar) }}</span></td>
                        <td class="small">{{ $bk->user?->name }}</td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="{{ route('barang-keluar.show', $bk) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                                <form action="{{ route('barang-keluar.destroy', $bk) }}" method="POST" id="del-bk-{{ $bk->id }}">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete('del-bk-{{ $bk->id }}')"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center py-5 text-muted"><i class="bi bi-inbox fs-1 d-block mb-2"></i>Belum ada data barang keluar</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($barangKeluars->hasPages())<div class="card-footer">{{ $barangKeluars->links('pagination::bootstrap-5') }}</div>@endif
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('barang-keluar.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-box-arrow-up me-2 text-danger"></i>Tambah Barang Keluar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning py-2 small">
                        <i class="bi bi-exclamation-triangle me-2"></i>Stok barang akan otomatis <strong>berkurang</strong> setelah transaksi disimpan.
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">No Transaksi *</label>
                            <input type="text" name="no_transaksi" class="form-control" value="{{ $noTransaksi }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tanggal Keluar *</label>
                            <input type="date" name="tanggal_keluar" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Barang *</label>
                            <select name="barang_id" class="form-select" required>
                                <option value="">-- Pilih Barang (Stok > 0) --</option>
                                @foreach($barangs as $brg)
                                <option value="{{ $brg->id }}">{{ $brg->kode_barang }} - {{ $brg->nama_barang }} (Stok: {{ $brg->stok }} {{ $brg->satuan }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Jumlah *</label>
                            <input type="number" name="jumlah" class="form-control" min="1" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Jenis Keluar *</label>
                            <select name="jenis_keluar" class="form-select" required>
                                <option value="pemakaian">Pemakaian</option>
                                <option value="distribusi">Distribusi</option>
                                <option value="hibah">Hibah</option>
                                <option value="disposal">Disposal</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Tujuan *</label>
                            <input type="text" name="tujuan" class="form-control" required placeholder="Departemen/penerima">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger"><i class="bi bi-check me-1"></i>Simpan & Update Stok</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
