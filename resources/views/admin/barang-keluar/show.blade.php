@extends('layouts.app')
@section('title', 'Detail Barang Keluar')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('barang-keluar.index') }}">Barang Keluar</a></li>
<li class="breadcrumb-item active">{{ $barangKeluar->no_transaksi }}</li>
@endsection
@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="page-title">Detail Barang Keluar</h1>
        <a href="{{ route('barang-keluar.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    </div>
</div>
<div class="row g-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header fw-bold">Informasi Transaksi</div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr><th width="35%">No Transaksi</th><td><code>{{ $barangKeluar->no_transaksi }}</code></td></tr>
                    <tr><th>Tanggal Keluar</th><td>{{ $barangKeluar->tanggal_keluar->format('d F Y') }}</td></tr>
                    <tr><th>Barang</th><td>{{ $barangKeluar->barang?->nama_barang }}</td></tr>
                    <tr><th>Jumlah</th><td><span class="badge bg-danger fs-6">-{{ $barangKeluar->jumlah }}</span></td></tr>
                    <tr><th>Tujuan</th><td>{{ $barangKeluar->tujuan }}</td></tr>
                    <tr><th>Jenis Keluar</th><td><span class="badge bg-secondary">{{ ucfirst($barangKeluar->jenis_keluar) }}</span></td></tr>
                    <tr><th>Petugas</th><td>{{ $barangKeluar->user?->name }}</td></tr>
                    <tr><th>Keterangan</th><td>{{ $barangKeluar->keterangan ?? '-' }}</td></tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <img src="{{ $barangKeluar->barang?->foto_url }}" class="img-fluid rounded-3 mb-3" style="max-height:150px">
                <h6>{{ $barangKeluar->barang?->nama_barang }}</h6>
                <div class="display-4 fw-bold text-danger">{{ $barangKeluar->jumlah }}</div>
                <div class="text-muted small">Unit Dikeluarkan</div>
                <hr>
                <div class="fw-bold fs-5">{{ $barangKeluar->barang?->stok }}</div>
                <div class="text-muted small">Stok Saat Ini</div>
            </div>
        </div>
    </div>
</div>
@endsection
