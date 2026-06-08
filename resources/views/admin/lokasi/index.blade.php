@extends('layouts.app')
@section('title', 'Lokasi')
@section('breadcrumb')<li class="breadcrumb-item active">Lokasi</li>@endsection
@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title"><i class="bi bi-geo-alt me-2 text-primary"></i>Data Lokasi</h1>
            <p class="page-subtitle">Kelola lokasi penyimpanan barang</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg me-1"></i>Tambah Lokasi
        </button>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th class="px-3">No</th><th>Kode</th><th>Nama Lokasi</th><th>Keterangan</th><th>Jumlah Barang</th><th class="text-center">Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse($lokasis as $i => $lok)
                    <tr>
                        <td class="px-3">{{ $lokasis->firstItem() + $i }}</td>
                        <td><code>{{ $lok->kode_lokasi }}</code></td>
                        <td class="fw-semibold">{{ $lok->nama_lokasi }}</td>
                        <td class="text-muted small">{{ Str::limit($lok->keterangan, 50) ?? '-' }}</td>
                        <td><span class="badge bg-primary rounded-pill">{{ $lok->barangs_count }}</span></td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <button class="btn btn-sm btn-outline-warning" onclick="editLokasi({{ $lok->id }}, '{{ $lok->kode_lokasi }}', '{{ addslashes($lok->nama_lokasi) }}', '{{ addslashes($lok->keterangan ?? '') }}')">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form action="{{ route('lokasi.destroy', $lok) }}" method="POST" id="del-lok-{{ $lok->id }}">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete('del-lok-{{ $lok->id }}')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-5 text-muted"><i class="bi bi-inbox fs-1 d-block mb-2"></i>Belum ada data lokasi</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($lokasis->hasPages())<div class="card-footer">{{ $lokasis->links('pagination::bootstrap-5') }}</div>@endif
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('lokasi.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Lokasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kode Lokasi *</label>
                        <input type="text" name="kode_lokasi" class="form-control" required placeholder="LOK-006" maxlength="20">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lokasi *</label>
                        <input type="text" name="nama_lokasi" class="form-control" required placeholder="Gudang B">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="" method="POST" id="formEdit">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Lokasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kode Lokasi</label>
                        <input type="text" name="kode_lokasi" id="eKode" class="form-control" required maxlength="20">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lokasi</label>
                        <input type="text" name="nama_lokasi" id="eNama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <textarea name="keterangan" id="eKet" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
function editLokasi(id, kode, nama, ket) {
    document.getElementById('formEdit').action = '/lokasi/' + id;
    document.getElementById('eKode').value = kode;
    document.getElementById('eNama').value = nama;
    document.getElementById('eKet').value = ket;
    new bootstrap.Modal(document.getElementById('modalEdit')).show();
}
</script>
@endpush
