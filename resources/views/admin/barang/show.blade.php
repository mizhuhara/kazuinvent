@extends('layouts.app')
@section('title', 'Detail Barang')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('barang.index') }}">Data Barang</a></li>
<li class="breadcrumb-item active">{{ $barang->nama_barang }}</li>
@endsection

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h1 class="page-title"><i class="bi bi-box-seam me-2 text-primary"></i>{{ $barang->nama_barang }}</h1>
        <div class="d-flex gap-2">
            <a href="{{ route('barang.edit', $barang) }}" class="btn btn-warning"><i class="bi bi-pencil me-1"></i>Edit</a>
            <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-xl-4">
        <!-- Foto & QR -->
        <div class="card mb-4">
            <div class="card-body text-center p-4">
                <img src="{{ $barang->foto_url }}" class="img-fluid rounded-3 mb-3" style="max-height:250px;object-fit:cover;width:100%">
                <div class="d-flex gap-2">
                    @if($barang->qr_code)
                    <a href="{{ asset('storage/' . $barang->qr_code) }}" download class="btn btn-outline-primary btn-sm flex-grow-1">
                        <i class="bi bi-qr-code me-1"></i>QR Code
                    </a>
                    @endif
                    @if($barang->barcode)
                    <a href="{{ asset('storage/' . $barang->barcode) }}" download class="btn btn-outline-secondary btn-sm flex-grow-1">
                        <i class="bi bi-upc-scan me-1"></i>Barcode
                    </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Stok Card -->
        <div class="card">
            <div class="card-body">
                <div class="text-center mb-3">
                    <div class="display-4 fw-bold {{ $barang->isStokRendah() ? 'text-danger' : 'text-success' }}">
                        {{ $barang->stok }}
                    </div>
                    <div class="text-muted">{{ strtoupper($barang->satuan) }}</div>
                </div>
                <div class="progress mb-2" style="height:8px">
                    @php $pct = $barang->stok_minimum > 0 ? min(100, ($barang->stok / max($barang->stok_minimum * 2, 1)) * 100) : 100; @endphp
                    <div class="progress-bar bg-{{ $barang->isStokRendah() ? 'danger' : 'success' }}" style="width:{{ $pct }}%"></div>
                </div>
                <div class="d-flex justify-content-between text-muted small">
                    <span>Stok Minimum: {{ $barang->stok_minimum }}</span>
                    <span class="badge bg-{{ $barang->kondisi_badge }}">{{ $barang->kondisi_label }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-8">
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-info-circle me-2 text-primary"></i>Informasi Barang</div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr><th width="35%">Kode Barang</th><td><code>{{ $barang->kode_barang }}</code></td></tr>
                    <tr><th>Nama Barang</th><td class="fw-semibold">{{ $barang->nama_barang }}</td></tr>
                    <tr><th>Kategori</th><td><span class="badge bg-primary">{{ $barang->kategori?->nama_kategori }}</span></td></tr>
                    <tr><th>Supplier</th><td>{{ $barang->supplier?->nama_supplier ?? '-' }}</td></tr>
                    <tr><th>Lokasi</th><td>{{ $barang->lokasi?->nama_lokasi ?? '-' }}</td></tr>
                    <tr><th>Merk</th><td>{{ $barang->merk ?? '-' }}</td></tr>
                    <tr><th>Harga Beli</th><td>Rp {{ number_format($barang->harga_beli, 0, ',', '.') }}</td></tr>
                    <tr><th>Harga Jual</th><td>Rp {{ number_format($barang->harga_jual, 0, ',', '.') }}</td></tr>
                    <tr><th>Status</th><td><span class="badge bg-{{ $barang->is_active ? 'success' : 'secondary' }}">{{ $barang->is_active ? 'Aktif' : 'Nonaktif' }}</span></td></tr>
                    @if($barang->spesifikasi)
                    <tr><th>Spesifikasi</th><td>{{ $barang->spesifikasi }}</td></tr>
                    @endif
                    @if($barang->deskripsi)
                    <tr><th>Deskripsi</th><td>{{ $barang->deskripsi }}</td></tr>
                    @endif
                </table>
            </div>
        </div>

        <!-- Riwayat Masuk -->
        <div class="card">
            <div class="card-header">
                <ul class="nav nav-tabs card-header-tabs" id="historyTabs">
                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-masuk">Riwayat Masuk ({{ $barang->barangMasuks->count() }})</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-keluar">Riwayat Keluar ({{ $barang->barangKeluars->count() }})</button>
                    </li>
                </ul>
            </div>
            <div class="card-body p-0 tab-content">
                <div class="tab-pane fade show active" id="tab-masuk">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0">
                            <thead><tr><th class="px-3">No Transaksi</th><th>Tanggal</th><th>Jumlah</th><th>Supplier</th></tr></thead>
                            <tbody>
                                @forelse($barang->barangMasuks as $bm)
                                <tr>
                                    <td class="px-3 small"><code>{{ $bm->no_transaksi }}</code></td>
                                    <td class="small">{{ $bm->tanggal_masuk->format('d/m/Y') }}</td>
                                    <td><span class="badge bg-success">+{{ $bm->jumlah }}</span></td>
                                    <td class="small">{{ $bm->supplier?->nama_supplier ?? '-' }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center py-3 text-muted">Belum ada riwayat masuk</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade" id="tab-keluar">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0">
                            <thead><tr><th class="px-3">No Transaksi</th><th>Tanggal</th><th>Jumlah</th><th>Tujuan</th></tr></thead>
                            <tbody>
                                @forelse($barang->barangKeluars as $bk)
                                <tr>
                                    <td class="px-3 small"><code>{{ $bk->no_transaksi }}</code></td>
                                    <td class="small">{{ $bk->tanggal_keluar->format('d/m/Y') }}</td>
                                    <td><span class="badge bg-danger">-{{ $bk->jumlah }}</span></td>
                                    <td class="small">{{ $bk->tujuan }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center py-3 text-muted">Belum ada riwayat keluar</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
