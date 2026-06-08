@extends('layouts.app')
@section('title', 'Mulai Stock Opname')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('stock-opname.index') }}">Stock Opname</a></li>
<li class="breadcrumb-item active">Baru</li>
@endsection
@section('content')
<div class="page-header">
    <h1 class="page-title"><i class="bi bi-clipboard-plus me-2 text-primary"></i>Mulai Stock Opname</h1>
    <p class="page-subtitle">Masukkan jumlah stok fisik untuk setiap barang</p>
</div>

<form action="{{ route('stock-opname.store') }}" method="POST">
    @csrf
    <div class="card mb-4">
        <div class="card-header"><i class="bi bi-info-circle me-2 text-primary"></i>Informasi Opname</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">No Opname</label>
                    <input type="text" class="form-control bg-light" value="{{ $noOpname }}" readonly>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tanggal Opname *</label>
                    <input type="date" name="tanggal_opname" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Catatan</label>
                    <input type="text" name="catatan" class="form-control" placeholder="Catatan tambahan...">
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-list-check me-2 text-success"></i>Daftar Barang ({{ $barangs->count() }} item)</span>
            <div class="input-group" style="max-width:250px">
                <input type="text" id="searchBarang" class="form-control form-control-sm" placeholder="Cari barang...">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="opnameTable">
                    <thead>
                        <tr>
                            <th class="px-3" width="50">No</th>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th class="text-center">Stok Sistem</th>
                            <th class="text-center">Stok Fisik</th>
                            <th class="text-center">Selisih</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($barangs as $i => $brg)
                        <tr>
                            <td class="px-3">{{ $i + 1 }}</td>
                            <input type="hidden" name="items[{{ $i }}][barang_id]" value="{{ $brg->id }}">
                            <td><code class="small">{{ $brg->kode_barang }}</code></td>
                            <td class="fw-semibold small">{{ $brg->nama_barang }}</td>
                            <td class="small">{{ $brg->kategori?->nama_kategori }}</td>
                            <td class="text-center">
                                <span class="badge bg-secondary fs-6">{{ $brg->stok }}</span>
                            </td>
                            <td class="text-center" style="min-width:100px">
                                <input type="number" name="items[{{ $i }}][stok_fisik]" class="form-control form-control-sm text-center stok-fisik"
                                    min="0" required value="{{ $brg->stok }}" data-sistem="{{ $brg->stok }}"
                                    onchange="hitungSelisih(this)">
                            </td>
                            <td class="text-center" id="selisih-{{ $i }}">
                                <span class="badge bg-secondary">0</span>
                            </td>
                            <td>
                                <input type="text" name="items[{{ $i }}][keterangan]" class="form-control form-control-sm" placeholder="Keterangan...">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-between align-items-center">
            <a href="{{ route('stock-opname.index') }}" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="bi bi-check-lg me-2"></i>Selesaikan Stock Opname
            </button>
        </div>
    </div>
</form>
@endsection
@push('scripts')
<script>
function hitungSelisih(input) {
    const row = input.closest('tr');
    const sistem = parseInt(input.dataset.sistem) || 0;
    const fisik = parseInt(input.value) || 0;
    const selisih = fisik - sistem;
    const idx = Array.from(document.querySelectorAll('.stok-fisik')).indexOf(input);
    const el = document.getElementById('selisih-' + idx);
    if (el) {
        const cls = selisih > 0 ? 'success' : selisih < 0 ? 'danger' : 'secondary';
        el.innerHTML = `<span class="badge bg-${cls}">${selisih > 0 ? '+' : ''}${selisih}</span>`;
    }
}

// Search filter
document.getElementById('searchBarang').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('#opnameTable tbody tr').forEach(tr => {
        tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
});
</script>
@endpush
