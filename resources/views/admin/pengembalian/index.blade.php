@extends('layouts.app')
@section('title', 'Pengembalian')
@section('breadcrumb')<li class="breadcrumb-item active">Pengembalian</li>@endsection
@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="page-title"><i class="bi bi-arrow-return-left me-2 text-info"></i>Pengembalian Barang</h1>
            <p class="page-subtitle">Proses pengembalian barang pinjaman, stok akan otomatis bertambah</p>
        </div>
        <button class="btn btn-info text-white" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg me-1"></i>Proses Pengembalian
        </button>
    </div>
</div>

@if($peminjamanBelumKembali->count() > 0)
<div class="alert alert-warning d-flex align-items-center gap-2 mb-3">
    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
    <span>Ada <strong>{{ $peminjamanBelumKembali->count() }}</strong> peminjaman yang belum dikembalikan.</span>
</div>
@endif

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th class="px-3">No Pengembalian</th><th>No Peminjaman</th><th>Peminjam</th><th>Tgl Kembali</th><th>Kondisi</th><th>Petugas</th><th class="text-center">Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse($pengembalians as $pg)
                    <tr>
                        <td class="px-3"><code class="small">{{ $pg->no_pengembalian }}</code></td>
                        <td><code class="small">{{ $pg->peminjaman?->no_peminjaman }}</code></td>
                        <td class="small fw-semibold">{{ $pg->peminjaman?->peminjam?->name }}</td>
                        <td class="small">{{ $pg->tanggal_pengembalian->format('d/m/Y') }}</td>
                        <td>
                            @php $kondisiBadge = match($pg->kondisi_barang) { 'baik' => 'success', 'rusak_ringan' => 'warning', 'rusak_berat' => 'danger', 'hilang' => 'dark', default => 'secondary' }; @endphp
                            <span class="badge bg-{{ $kondisiBadge }}">{{ $pg->kondisi_label }}</span>
                        </td>
                        <td class="small">{{ $pg->petugas?->name }}</td>
                        <td class="text-center">
                            <a href="{{ route('pengembalian.show', $pg) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-5 text-muted"><i class="bi bi-inbox fs-1 d-block mb-2"></i>Belum ada data pengembalian</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($pengembalians->hasPages())<div class="card-footer">{{ $pengembalians->links('pagination::bootstrap-5') }}</div>@endif
</div>

<!-- Modal Proses Pengembalian -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('pengembalian.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-arrow-return-left me-2 text-info"></i>Proses Pengembalian Barang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info py-2 small">
                        <i class="bi bi-info-circle me-2"></i>Stok barang akan otomatis <strong>bertambah</strong> setelah pengembalian dicatat.
                    </div>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold">Pilih Peminjaman yang Belum Dikembalikan *</label>
                            <select name="peminjaman_id" class="form-select" required id="selectPeminjaman">
                                <option value="">-- Pilih No Peminjaman --</option>
                                @foreach($peminjamanBelumKembali as $p)
                                <option value="{{ $p->id }}">{{ $p->no_peminjaman }} - {{ $p->peminjam?->name }} ({{ $p->items->count() }} item)</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tanggal Pengembalian *</label>
                            <input type="date" name="tanggal_pengembalian" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kondisi Barang *</label>
                            <select name="kondisi_barang" class="form-select" required>
                                <option value="baik">Baik</option>
                                <option value="rusak_ringan">Rusak Ringan</option>
                                <option value="rusak_berat">Rusak Berat</option>
                                <option value="hilang">Hilang</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Catatan</label>
                            <textarea name="catatan" class="form-control" rows="2" placeholder="Catatan kondisi barang..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info text-white"><i class="bi bi-check me-1"></i>Simpan Pengembalian</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
