@extends('layouts.app')
@section('title', 'Peminjaman')
@section('breadcrumb')<li class="breadcrumb-item active">Peminjaman</li>@endsection
@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="page-title"><i class="bi bi-arrow-left-right me-2 text-primary"></i>Peminjaman Barang</h1>
            <p class="page-subtitle">Kelola pengajuan dan persetujuan peminjaman barang</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAjukan">
            <i class="bi bi-plus-lg me-1"></i>Ajukan Peminjaman
        </button>
    </div>
</div>

<!-- Status filter tabs -->
<div class="d-flex gap-2 mb-3 flex-wrap">
    @foreach(['semua' => 'Semua', 'menunggu' => 'Menunggu', 'disetujui' => 'Disetujui', 'dipinjam' => 'Dipinjam', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak'] as $val => $label)
    <a href="{{ route('peminjaman.index', ['status' => $val === 'semua' ? '' : $val]) }}"
        class="btn btn-sm {{ request('status', '') === ($val === 'semua' ? '' : $val) ? 'btn-primary' : 'btn-outline-secondary' }}">
        {{ $label }}
    </a>
    @endforeach
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th class="px-3">No Peminjaman</th><th>Peminjam</th><th>Barang</th><th>Status</th><th>Keperluan</th><th>Tanggal</th><th class="text-center">Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse($peminjamans as $p)
                    <tr>
                        <td class="px-3"><code class="small">{{ $p->no_peminjaman }}</code></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $p->peminjam?->avatar_url }}" class="rounded-circle" width="28" height="28">
                                <span class="small fw-semibold">{{ $p->peminjam?->name }}</span>
                            </div>
                        </td>
                        <td class="small">{{ $p->items->count() }} item</td>
                        <td><span class="badge bg-{{ $p->status_badge }}">{{ $p->status_label }}</span></td>
                        <td class="small text-muted">{{ Str::limit($p->keperluan, 30) ?? '-' }}</td>
                        <td class="small text-muted">{{ $p->created_at->format('d/m/Y') }}</td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="{{ route('peminjaman.show', $p) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                                @if($p->status === 'menunggu' && (auth()->user()->hasRole('super-admin') || auth()->user()->hasRole('admin-inventaris')))
                                <form action="{{ route('peminjaman.approve', $p) }}" method="POST" id="app-{{ $p->id }}">@csrf
                                    <button type="button" class="btn btn-sm btn-success" onclick="document.getElementById('app-{{ $p->id }}').submit()" title="Setujui"><i class="bi bi-check"></i></button>
                                </form>
                                <button class="btn btn-sm btn-danger" onclick="rejectModal({{ $p->id }})" title="Tolak"><i class="bi bi-x"></i></button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-5 text-muted"><i class="bi bi-inbox fs-1 d-block mb-2"></i>Belum ada data peminjaman</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($peminjamans->hasPages())<div class="card-footer">{{ $peminjamans->links('pagination::bootstrap-5') }}</div>@endif
</div>

<!-- Modal Ajukan Peminjaman -->
<div class="modal fade" id="modalAjukan" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <form action="{{ route('peminjaman.store') }}" method="POST" id="formPeminjaman">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-arrow-left-right me-2 text-primary"></i>Ajukan Peminjaman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Keperluan Peminjaman</label>
                        <textarea name="keperluan" class="form-control" rows="2" placeholder="Jelaskan keperluan peminjaman..."></textarea>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="mb-0">Daftar Barang</h6>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="tambahItem()">
                            <i class="bi bi-plus me-1"></i>Tambah Item
                        </button>
                    </div>
                    <div id="itemContainer">
                        <div class="item-row border rounded-3 p-3 mb-2" id="item-0">
                            <div class="row g-2 align-items-end">
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">Barang *</label>
                                    <select name="items[0][barang_id]" class="form-select" required>
                                        <option value="">-- Pilih Barang --</option>
                                        @foreach($barangs as $brg)
                                        <option value="{{ $brg->id }}">{{ $brg->kode_barang }} - {{ $brg->nama_barang }} (Stok: {{ $brg->stok }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small fw-semibold">Jumlah *</label>
                                    <input type="number" name="items[0][jumlah]" class="form-control" min="1" required placeholder="1">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small fw-semibold">Tgl Pinjam *</label>
                                    <input type="date" name="items[0][tanggal_pinjam]" class="form-control" value="{{ date('Y-m-d') }}" required>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small fw-semibold">Tgl Kembali *</label>
                                    <input type="date" name="items[0][tanggal_kembali]" class="form-control" required>
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <span class="text-muted small">Item pertama</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-send me-1"></i>Kirim Pengajuan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tolak -->
<div class="modal fade" id="modalTolak" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="" method="POST" id="formTolak">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title text-danger"><i class="bi bi-x-circle me-2"></i>Tolak Peminjaman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alasan Penolakan *</label>
                        <textarea name="catatan_admin" class="form-control" rows="3" required placeholder="Jelaskan alasan penolakan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let itemCount = 1;
const barangsData = {!! json_encode($barangs->map(fn($b) => ['id' => $b->id, 'kode' => $b->kode_barang, 'nama' => $b->nama_barang, 'stok' => $b->stok])) !!};

function tambahItem() {
    const idx = itemCount++;
    const options = barangsData.map(b => `<option value="${b.id}">${b.kode} - ${b.nama} (Stok: ${b.stok})</option>`).join('');
    const html = `
        <div class="item-row border rounded-3 p-3 mb-2" id="item-${idx}">
            <div class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Barang *</label>
                    <select name="items[${idx}][barang_id]" class="form-select" required>
                        <option value="">-- Pilih Barang --</option>${options}
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Jumlah *</label>
                    <input type="number" name="items[${idx}][jumlah]" class="form-control" min="1" required placeholder="1">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Tgl Pinjam *</label>
                    <input type="date" name="items[${idx}][tanggal_pinjam]" class="form-control" value="${new Date().toISOString().split('T')[0]}" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Tgl Kembali *</label>
                    <input type="date" name="items[${idx}][tanggal_kembali]" class="form-control" required>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="hapusItem('item-${idx}')">
                        <i class="bi bi-trash me-1"></i>Hapus
                    </button>
                </div>
            </div>
        </div>`;
    document.getElementById('itemContainer').insertAdjacentHTML('beforeend', html);
}

function hapusItem(id) {
    document.getElementById(id).remove();
}

function rejectModal(id) {
    document.getElementById('formTolak').action = `/peminjaman/${id}/reject`;
    new bootstrap.Modal(document.getElementById('modalTolak')).show();
}

@if(session('showModal'))
document.addEventListener('DOMContentLoaded', function() {
    new bootstrap.Modal(document.getElementById('modalAjukan')).show();
});
@endif
</script>
@endpush
