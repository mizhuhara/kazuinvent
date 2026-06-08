@extends('layouts.app')
@section('title', 'Barang Masuk')
@section('breadcrumb')<li class="breadcrumb-item active">Barang Masuk</li>@endsection

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="page-title"><i class="bi bi-box-arrow-in-down me-2 text-success"></i>Barang Masuk</h1>
            <p class="page-subtitle">Catat transaksi penerimaan barang dan stok akan otomatis bertambah</p>
        </div>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg me-1"></i>Tambah Barang Masuk
        </button>
    </div>
</div>

<!-- Filter -->
<div class="card mb-3">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control" placeholder="🔍 Cari no transaksi..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <input type="date" name="tanggal_dari" class="form-control" value="{{ request('tanggal_dari') }}" placeholder="Dari Tanggal">
            </div>
            <div class="col-md-3">
                <input type="date" name="tanggal_sampai" class="form-control" value="{{ request('tanggal_sampai') }}" placeholder="Sampai Tanggal">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-funnel me-1"></i>Filter</button>
                <a href="{{ route('barang-masuk.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="px-3">No Transaksi</th><th>Barang</th><th>Supplier</th>
                        <th>Tanggal</th><th>Jumlah</th><th>Total Harga</th><th>Petugas</th><th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barangMasuks as $bm)
                    <tr>
                        <td class="px-3"><code class="small">{{ $bm->no_transaksi }}</code></td>
                        <td>
                            <div class="fw-semibold small">{{ $bm->barang?->nama_barang }}</div>
                            <code class="text-muted" style="font-size:.7rem">{{ $bm->barang?->kode_barang }}</code>
                        </td>
                        <td class="small">{{ $bm->supplier?->nama_supplier ?? '-' }}</td>
                        <td class="small">{{ $bm->tanggal_masuk->format('d/m/Y') }}</td>
                        <td><span class="badge bg-success fs-6">+{{ $bm->jumlah }}</span></td>
                        <td class="small fw-semibold">Rp {{ number_format($bm->total_harga, 0, ',', '.') }}</td>
                        <td class="small">{{ $bm->user?->name }}</td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="{{ route('barang-masuk.show', $bm) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                                <form action="{{ route('barang-masuk.destroy', $bm) }}" method="POST" id="del-bm-{{ $bm->id }}">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete('del-bm-{{ $bm->id }}')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center py-5 text-muted"><i class="bi bi-inbox fs-1 d-block mb-2"></i>Belum ada data barang masuk</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($barangMasuks->hasPages())
    <div class="card-footer d-flex justify-content-between align-items-center">
        <small class="text-muted">{{ $barangMasuks->total() }} total transaksi</small>
        {{ $barangMasuks->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

<!-- Modal Tambah Barang Masuk -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('barang-masuk.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-box-arrow-in-down me-2 text-success"></i>Tambah Barang Masuk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info py-2 small">
                        <i class="bi bi-info-circle me-2"></i>Stok barang akan otomatis <strong>bertambah</strong> setelah transaksi disimpan.
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">No Transaksi *</label>
                            <input type="text" name="no_transaksi" class="form-control" value="{{ $noTransaksi }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tanggal Masuk *</label>
                            <input type="date" name="tanggal_masuk" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Barang *</label>
                            <select name="barang_id" class="form-select" required id="selectBarang">
                                <option value="">-- Pilih Barang --</option>
                                @foreach($barangs as $brg)
                                <option value="{{ $brg->id }}" data-stok="{{ $brg->stok }}">{{ $brg->kode_barang }} - {{ $brg->nama_barang }} (Stok: {{ $brg->stok }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Supplier</label>
                            <select name="supplier_id" class="form-select">
                                <option value="">-- Pilih Supplier --</option>
                                @foreach($suppliers as $sup)
                                <option value="{{ $sup->id }}">{{ $sup->nama_supplier }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Jumlah *</label>
                            <input type="number" name="jumlah" id="jumlah" class="form-control" min="1" required onchange="hitungTotal()">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Harga Satuan (Rp)</label>
                            <input type="number" name="harga_satuan" id="hargaSatuan" class="form-control" min="0" onchange="hitungTotal()">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Total Harga</label>
                            <input type="text" id="totalHarga" class="form-control bg-light" readonly placeholder="0">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success"><i class="bi bi-check me-1"></i>Simpan & Update Stok</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function hitungTotal() {
    const jumlah = parseInt(document.getElementById('jumlah').value) || 0;
    const harga = parseInt(document.getElementById('hargaSatuan').value) || 0;
    const total = jumlah * harga;
    document.getElementById('totalHarga').value = 'Rp ' + total.toLocaleString('id-ID');
}
</script>
@endpush
