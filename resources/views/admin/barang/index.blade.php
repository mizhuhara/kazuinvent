@extends('layouts.app')
@section('title', 'Data Barang')
@section('breadcrumb')
<li class="breadcrumb-item active">Data Barang</li>
@endsection

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="page-title"><i class="bi bi-box-seam me-2 text-primary"></i>Data Barang</h1>
            <p class="page-subtitle">Kelola seluruh data barang inventaris</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('barang.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Tambah Barang
            </a>
        </div>
    </div>
</div>

<!-- Filter -->
<div class="card mb-3">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-4">
                <input type="text" name="search" class="form-control" placeholder="🔍 Cari kode/nama/merk..." value="{{ request('search') }}">
            </div>
            <div class="col-6 col-md-2">
                <select name="kategori_id" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoris as $kat)
                    <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="kondisi" class="form-select">
                    <option value="">Semua Kondisi</option>
                    <option value="baik" {{ request('kondisi') == 'baik' ? 'selected' : '' }}>Baik</option>
                    <option value="rusak_ringan" {{ request('kondisi') == 'rusak_ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                    <option value="rusak_berat" {{ request('kondisi') == 'rusak_berat' ? 'selected' : '' }}>Rusak Berat</option>
                </select>
            </div>
            <div class="col-12 col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
                <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Table -->
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="px-3" style="width:50px">No</th>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Kondisi</th>
                        <th>Harga Beli</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barangs as $i => $barang)
                    <tr>
                        <td class="px-3">{{ $barangs->firstItem() + $i }}</td>
                        <td><code class="small">{{ $barang->kode_barang }}</code></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-2 overflow-hidden flex-shrink-0" style="width:36px;height:36px">
                                    <img src="{{ $barang->foto_url }}" style="width:36px;height:36px;object-fit:cover">
                                </div>
                                <div>
                                    <div class="fw-semibold small">{{ $barang->nama_barang }}</div>
                                    <div class="text-muted" style="font-size:.75rem">{{ $barang->merk }}</div>
                                </div>
                            </div>
                        </td>
                        <td><span class="badge bg-primary-subtle text-primary rounded-pill">{{ $barang->kategori?->nama_kategori }}</span></td>
                        <td>
                            <div class="fw-semibold {{ $barang->isStokRendah() ? 'text-danger' : '' }}">
                                {{ $barang->stok }} {{ $barang->satuan }}
                            </div>
                            @if($barang->isStokRendah())
                            <small class="text-danger"><i class="bi bi-exclamation-triangle-fill"></i> Stok rendah</small>
                            @endif
                        </td>
                        <td><span class="badge bg-{{ $barang->kondisi_badge }}">{{ $barang->kondisi_label }}</span></td>
                        <td class="small">Rp {{ number_format($barang->harga_beli, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="{{ route('barang.show', $barang) }}" class="btn btn-sm btn-outline-info" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('barang.edit', $barang) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('barang.destroy', $barang) }}" method="POST" id="del-brg-{{ $barang->id }}">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete('del-brg-{{ $barang->id }}')" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            Belum ada data barang
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($barangs->hasPages())
    <div class="card-footer">
        <div class="d-flex justify-content-between align-items-center">
            <small class="text-muted">Menampilkan {{ $barangs->firstItem() }}-{{ $barangs->lastItem() }} dari {{ $barangs->total() }} data</small>
            {{ $barangs->links('pagination::bootstrap-5') }}
        </div>
    </div>
    @endif
</div>
@endsection
