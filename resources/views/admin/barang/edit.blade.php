@extends('layouts.app')
@section('title', 'Edit Barang')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('barang.index') }}">Data Barang</a></li>
<li class="breadcrumb-item active">Edit: {{ $barang->nama_barang }}</li>
@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title"><i class="bi bi-pencil me-2 text-warning"></i>Edit Barang</h1>
</div>

<form action="{{ route('barang.update', $barang) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="row g-4">
        <div class="col-12 col-xl-8">
            <div class="card mb-4">
                <div class="card-header"><i class="bi bi-info-circle me-2 text-primary"></i>Informasi Dasar</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kode Barang <span class="text-danger">*</span></label>
                            <input type="text" name="kode_barang" class="form-control" value="{{ old('kode_barang', $barang->kode_barang) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Barang <span class="text-danger">*</span></label>
                            <input type="text" name="nama_barang" class="form-control" value="{{ old('nama_barang', $barang->nama_barang) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                            <select name="kategori_id" class="form-select" required>
                                @foreach($kategoris as $kat)
                                <option value="{{ $kat->id }}" {{ $barang->kategori_id == $kat->id ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Supplier</label>
                            <select name="supplier_id" class="form-select">
                                <option value="">-- Pilih Supplier --</option>
                                @foreach($suppliers as $sup)
                                <option value="{{ $sup->id }}" {{ $barang->supplier_id == $sup->id ? 'selected' : '' }}>{{ $sup->nama_supplier }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Lokasi</label>
                            <select name="lokasi_id" class="form-select">
                                <option value="">-- Pilih Lokasi --</option>
                                @foreach($lokasis as $lok)
                                <option value="{{ $lok->id }}" {{ $barang->lokasi_id == $lok->id ? 'selected' : '' }}>{{ $lok->nama_lokasi }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Merk</label>
                            <input type="text" name="merk" class="form-control" value="{{ old('merk', $barang->merk) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Satuan</label>
                            <select name="satuan" class="form-select" required>
                                @foreach(['unit','pcs','set','buah','lusin','box','rim','kg','liter'] as $sat)
                                <option value="{{ $sat }}" {{ $barang->satuan == $sat ? 'selected' : '' }}>{{ strtoupper($sat) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kondisi</label>
                            <select name="kondisi" class="form-select">
                                <option value="baik" {{ $barang->kondisi == 'baik' ? 'selected' : '' }}>Baik</option>
                                <option value="rusak_ringan" {{ $barang->kondisi == 'rusak_ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                                <option value="rusak_berat" {{ $barang->kondisi == 'rusak_berat' ? 'selected' : '' }}>Rusak Berat</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Spesifikasi</label>
                            <textarea name="spesifikasi" class="form-control" rows="2">{{ old('spesifikasi', $barang->spesifikasi) }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="2">{{ old('deskripsi', $barang->deskripsi) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><i class="bi bi-currency-dollar me-2 text-success"></i>Harga & Stok</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Stok Minimum</label>
                            <input type="number" name="stok_minimum" class="form-control" value="{{ old('stok_minimum', $barang->stok_minimum) }}" min="0">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Harga Beli (Rp)</label>
                            <input type="number" name="harga_beli" class="form-control" value="{{ old('harga_beli', $barang->harga_beli) }}" min="0">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Harga Jual (Rp)</label>
                            <input type="number" name="harga_jual" class="form-control" value="{{ old('harga_jual', $barang->harga_jual) }}" min="0">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="is_active" class="form-select">
                                <option value="1" {{ $barang->is_active ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ !$barang->is_active ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-4">
            <div class="card mb-4">
                <div class="card-header"><i class="bi bi-image me-2 text-info"></i>Foto Barang</div>
                <div class="card-body">
                    <img id="fotoPreview" src="{{ $barang->foto_url }}"
                        class="img-fluid rounded-3 mb-3" style="max-height:200px;width:100%;object-fit:cover;border:2px dashed #e2e8f0">
                    <label for="foto" class="btn btn-outline-primary w-100">
                        <i class="bi bi-upload me-2"></i>Ganti Foto
                    </label>
                    <input type="file" id="foto" name="foto" class="d-none" accept="image/*" onchange="previewImage(this)">
                </div>
            </div>

            @if($barang->qr_code)
            <div class="card mb-4">
                <div class="card-header"><i class="bi bi-qr-code me-2"></i>QR Code</div>
                <div class="card-body text-center">
                    <img src="{{ asset('storage/' . $barang->qr_code) }}" style="max-width:150px" class="img-fluid">
                    <div class="mt-2 small text-muted">{{ $barang->kode_barang }}</div>
                </div>
            </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-warning btn-lg">
                            <i class="bi bi-check-lg me-2"></i>Update Barang
                        </button>
                        <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary">Batal</a>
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
        reader.onload = e => document.getElementById('fotoPreview').src = e.target.result;
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
