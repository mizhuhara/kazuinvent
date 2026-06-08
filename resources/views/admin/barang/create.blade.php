@extends('layouts.app')
@section('title', 'Tambah Barang')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('barang.index') }}">Data Barang</a></li>
<li class="breadcrumb-item active">Tambah Barang</li>
@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title"><i class="bi bi-plus-circle me-2 text-primary"></i>Tambah Barang Baru</h1>
</div>

<form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row g-4">
        <div class="col-12 col-xl-8">
            <!-- Info Dasar -->
            <div class="card mb-4">
                <div class="card-header"><i class="bi bi-info-circle me-2 text-primary"></i>Informasi Dasar</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kode Barang <span class="text-danger">*</span></label>
                            <input type="text" name="kode_barang" class="form-control @error('kode_barang') is-invalid @enderror"
                                value="{{ old('kode_barang', $kode) }}" required>
                            @error('kode_barang')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Barang <span class="text-danger">*</span></label>
                            <input type="text" name="nama_barang" class="form-control @error('nama_barang') is-invalid @enderror"
                                value="{{ old('nama_barang') }}" required placeholder="Contoh: Laptop Dell Latitude">
                            @error('nama_barang')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                            <select name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategoris as $kat)
                                <option value="{{ $kat->id }}" {{ old('kategori_id') == $kat->id ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                                @endforeach
                            </select>
                            @error('kategori_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Supplier</label>
                            <select name="supplier_id" class="form-select">
                                <option value="">-- Pilih Supplier --</option>
                                @foreach($suppliers as $sup)
                                <option value="{{ $sup->id }}" {{ old('supplier_id') == $sup->id ? 'selected' : '' }}>{{ $sup->nama_supplier }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Lokasi</label>
                            <select name="lokasi_id" class="form-select">
                                <option value="">-- Pilih Lokasi --</option>
                                @foreach($lokasis as $lok)
                                <option value="{{ $lok->id }}" {{ old('lokasi_id') == $lok->id ? 'selected' : '' }}>{{ $lok->nama_lokasi }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Merk</label>
                            <input type="text" name="merk" class="form-control" value="{{ old('merk') }}" placeholder="Contoh: Dell, HP, Samsung">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Satuan <span class="text-danger">*</span></label>
                            <select name="satuan" class="form-select" required>
                                <option value="unit" selected>Unit</option>
                                <option value="pcs">PCS</option>
                                <option value="set">Set</option>
                                <option value="buah">Buah</option>
                                <option value="lusin">Lusin</option>
                                <option value="box">Box</option>
                                <option value="rim">Rim</option>
                                <option value="kg">Kilogram</option>
                                <option value="liter">Liter</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kondisi <span class="text-danger">*</span></label>
                            <select name="kondisi" class="form-select" required>
                                <option value="baik">Baik</option>
                                <option value="rusak_ringan">Rusak Ringan</option>
                                <option value="rusak_berat">Rusak Berat</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Spesifikasi</label>
                            <textarea name="spesifikasi" class="form-control" rows="2" placeholder="Contoh: Intel Core i5, RAM 8GB, SSD 256GB...">{{ old('spesifikasi') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="2" placeholder="Deskripsi tambahan barang...">{{ old('deskripsi') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Harga & Stok -->
            <div class="card">
                <div class="card-header"><i class="bi bi-currency-dollar me-2 text-success"></i>Harga & Stok</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Stok Awal <span class="text-danger">*</span></label>
                            <input type="number" name="stok" class="form-control" value="{{ old('stok', 0) }}" min="0" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Stok Minimum</label>
                            <input type="number" name="stok_minimum" class="form-control" value="{{ old('stok_minimum', 0) }}" min="0">
                            <small class="text-muted">Batas peringatan stok rendah</small>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Harga Beli (Rp)</label>
                            <input type="number" name="harga_beli" class="form-control" value="{{ old('harga_beli', 0) }}" min="0">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Harga Jual (Rp)</label>
                            <input type="number" name="harga_jual" class="form-control" value="{{ old('harga_jual', 0) }}" min="0">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar: Foto -->
        <div class="col-12 col-xl-4">
            <div class="card mb-4">
                <div class="card-header"><i class="bi bi-image me-2 text-info"></i>Foto Barang</div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <img id="fotoPreview" src="{{ asset('images/no-image.png') }}"
                            class="img-fluid rounded-3" style="max-height:200px; width:100%; object-fit:cover; border:2px dashed #e2e8f0">
                    </div>
                    <label for="foto" class="btn btn-outline-primary w-100">
                        <i class="bi bi-upload me-2"></i>Upload Foto
                    </label>
                    <input type="file" id="foto" name="foto" class="d-none" accept="image/*" onchange="previewImage(this)">
                    <small class="text-muted d-block text-center mt-2">JPG, PNG, WEBP. Maks 2MB</small>
                </div>
            </div>

            <!-- Submit -->
            <div class="card">
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-check-lg me-2"></i>Simpan Barang
                        </button>
                        <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x me-2"></i>Batal
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('fotoPreview').src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
