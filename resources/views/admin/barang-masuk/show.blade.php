@extends('layouts.app')
@section('title', 'Detail Barang Masuk')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('barang-masuk.index') }}">Barang Masuk</a></li>
<li class="breadcrumb-item active">{{ $barangMasuk->no_transaksi }}</li>
@endsection
@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="page-title">Detail Barang Masuk</h1>
        <a href="{{ route('barang-masuk.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    </div>
</div>
<div class="row g-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header fw-bold">Informasi Transaksi</div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr><th>No Transaksi</th><td><code>{{ $barangMasuk->no_transaksi }}</code></td></tr>
                    <tr><th>Tanggal</th><td>{{ $barangMasuk->tanggal_masuk->format('d F Y') }}</td></tr>
                    <tr><th>Barang</th><td>{{ $barangMasuk->barang?->nama_barang }}</td></tr>
                    <tr><th>Kode Barang</th><td><code>{{ $barangMasuk->barang?->kode_barang }}</code></td></tr>
                    <tr><th>Supplier</th><td>{{ $barangMasuk->supplier?->nama_supplier ?? '-' }}</td></tr>
                    <tr><th>Jumlah</th><td><span class="badge bg-success fs-6">+{{ $barangMasuk->jumlah }}</span></td></tr>
                    <tr><th>Harga Satuan</th><td>Rp {{ number_format($barangMasuk->harga_satuan, 0, ',', '.') }}</td></tr>
                    <tr><th>Total Harga</th><td class="fw-bold">Rp {{ number_format($barangMasuk->total_harga, 0, ',', '.') }}</td></tr>
                    <tr><th>Petugas</th><td>{{ $barangMasuk->user?->name }}</td></tr>
                    <tr><th>Keterangan</th><td>{{ $barangMasuk->keterangan ?? '-' }}</td></tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header fw-bold">Info Barang Saat Ini</div>
            <div class="card-body text-center">
                <img src="{{ $barangMasuk->barang?->foto_url }}" class="img-fluid rounded-3 mb-3" style="max-height:150px">
                <h5>{{ $barangMasuk->barang?->nama_barang }}</h5>
                <div class="display-4 fw-bold text-success">{{ $barangMasuk->barang?->stok }}</div>
                <div class="text-muted">Stok Saat Ini</div>
            </div>
        </div>
    </div>
</div>
@endsection
