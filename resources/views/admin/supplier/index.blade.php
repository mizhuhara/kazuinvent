@extends('layouts.app')
@section('title', 'Supplier')
@section('breadcrumb')<li class="breadcrumb-item active">Supplier</li>@endsection

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title"><i class="bi bi-truck me-2 text-primary"></i>Data Supplier</h1>
            <p class="page-subtitle">Kelola data supplier/vendor barang</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg me-1"></i>Tambah Supplier
        </button>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <form method="GET">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Cari supplier..." value="{{ request('search') }}">
                <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    @foreach($suppliers->take(3) as $sup)
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="rounded-3 p-2" style="background:#e0e7ff; width:44px; height:44px; display:flex; align-items:center; justify-content:center">
                        <i class="bi bi-truck text-primary fs-5"></i>
                    </div>
                    <div>
                        <div class="fw-bold">{{ $sup->nama_supplier }}</div>
                        <code class="small">{{ $sup->kode_supplier }}</code>
                    </div>
                </div>
                <div class="small text-muted">
                    @if($sup->telepon)<div><i class="bi bi-telephone me-2"></i>{{ $sup->telepon }}</div>@endif
                    @if($sup->email)<div><i class="bi bi-envelope me-2"></i>{{ $sup->email }}</div>@endif
                </div>
                <div class="d-flex gap-1 mt-3">
                    <button class="btn btn-sm btn-outline-warning flex-grow-1"
                        onclick="editSupplier({{ $sup->id }}, '{{ $sup->kode_supplier }}', '{{ addslashes($sup->nama_supplier) }}', '{{ addslashes($sup->alamat ?? '') }}', '{{ $sup->telepon ?? '' }}', '{{ $sup->email ?? '' }}', '{{ addslashes($sup->pic ?? '') }}')">
                        <i class="bi bi-pencil me-1"></i>Edit
                    </button>
                    <form action="{{ route('supplier.destroy', $sup) }}" method="POST" id="del-sup-{{ $sup->id }}">
                        @csrf @method('DELETE')
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete('del-sup-{{ $sup->id }}')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="px-3">No</th><th>Kode</th><th>Nama Supplier</th><th>PIC</th>
                        <th>Telepon</th><th>Email</th><th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($suppliers as $i => $sup)
                    <tr>
                        <td class="px-3">{{ $suppliers->firstItem() + $i }}</td>
                        <td><code>{{ $sup->kode_supplier }}</code></td>
                        <td class="fw-semibold">{{ $sup->nama_supplier }}</td>
                        <td>{{ $sup->pic ?? '-' }}</td>
                        <td>{{ $sup->telepon ?? '-' }}</td>
                        <td>{{ $sup->email ?? '-' }}</td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <button class="btn btn-sm btn-outline-warning"
                                    onclick="editSupplier({{ $sup->id }}, '{{ $sup->kode_supplier }}', '{{ addslashes($sup->nama_supplier) }}', '{{ addslashes($sup->alamat ?? '') }}', '{{ $sup->telepon ?? '' }}', '{{ $sup->email ?? '' }}', '{{ addslashes($sup->pic ?? '') }}')">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form action="{{ route('supplier.destroy', $sup) }}" method="POST" id="del-sup2-{{ $sup->id }}">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete('del-sup2-{{ $sup->id }}')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-5 text-muted">Belum ada data supplier</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($suppliers->hasPages())
    <div class="card-footer">{{ $suppliers->links('pagination::bootstrap-5') }}</div>
    @endif
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('supplier.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle me-2 text-primary"></i>Tambah Supplier</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kode Supplier *</label>
                            <input type="text" name="kode_supplier" class="form-control" required maxlength="20" placeholder="SUP-004">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Nama Supplier *</label>
                            <input type="text" name="nama_supplier" class="form-control" required placeholder="PT Contoh Supplier">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Telepon</label>
                            <input type="text" name="telepon" class="form-control" placeholder="021-1234567">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="supplier@email.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">PIC (Person In Charge)</label>
                            <input type="text" name="pic" class="form-control" placeholder="Nama kontak">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat lengkap supplier..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check me-1"></i>Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="" method="POST" id="formEdit">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-pencil me-2 text-warning"></i>Edit Supplier</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kode Supplier</label>
                            <input type="text" name="kode_supplier" id="eKode" class="form-control" required maxlength="20">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Nama Supplier</label>
                            <input type="text" name="nama_supplier" id="eNama" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Telepon</label>
                            <input type="text" name="telepon" id="eTelepon" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" id="eEmail" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">PIC</label>
                            <input type="text" name="pic" id="ePic" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Alamat</label>
                            <textarea name="alamat" id="eAlamat" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning"><i class="bi bi-check me-1"></i>Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function editSupplier(id, kode, nama, alamat, telepon, email, pic) {
    document.getElementById('formEdit').action = '/supplier/' + id;
    document.getElementById('eKode').value = kode;
    document.getElementById('eNama').value = nama;
    document.getElementById('eAlamat').value = alamat;
    document.getElementById('eTelepon').value = telepon;
    document.getElementById('eEmail').value = email;
    document.getElementById('ePic').value = pic;
    new bootstrap.Modal(document.getElementById('modalEdit')).show();
}
</script>
@endpush
