@extends('layouts.app')
@section('title', 'Detail Pengembalian')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('pengembalian.index') }}">Pengembalian</a></li>
<li class="breadcrumb-item active">{{ $pengembalian->no_pengembalian }}</li>
@endsection
@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="page-title">Detail Pengembalian</h1>
        <a href="{{ route('pengembalian.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    </div>
</div>
<div class="row g-4">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header fw-bold">Informasi Pengembalian</div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr><th width="35%">No Pengembalian</th><td><code>{{ $pengembalian->no_pengembalian }}</code></td></tr>
                    <tr><th>No Peminjaman</th><td><a href="{{ route('peminjaman.show', $pengembalian->peminjaman) }}"><code>{{ $pengembalian->peminjaman?->no_peminjaman }}</code></a></td></tr>
                    <tr><th>Peminjam</th><td>{{ $pengembalian->peminjaman?->peminjam?->name }}</td></tr>
                    <tr><th>Tanggal Pengembalian</th><td>{{ $pengembalian->tanggal_pengembalian->format('d F Y') }}</td></tr>
                    <tr><th>Kondisi Barang</th><td>
                        @php $badge = match($pengembalian->kondisi_barang) { 'baik' => 'success', 'rusak_ringan' => 'warning', 'rusak_berat' => 'danger', 'hilang' => 'dark', default => 'secondary' }; @endphp
                        <span class="badge bg-{{ $badge }}">{{ $pengembalian->kondisi_label }}</span>
                    </td></tr>
                    <tr><th>Petugas</th><td>{{ $pengembalian->petugas?->name }}</td></tr>
                    <tr><th>Catatan</th><td>{{ $pengembalian->catatan ?? '-' }}</td></tr>
                </table>
            </div>
        </div>
        <div class="card">
            <div class="card-header fw-bold">Daftar Barang Dikembalikan</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead><tr><th class="px-3">Barang</th><th>Jumlah</th><th>Tgl Pinjam</th><th>Tgl Kembali</th></tr></thead>
                        <tbody>
                            @foreach($pengembalian->peminjaman->items as $item)
                            <tr>
                                <td class="px-3"><div class="fw-semibold small">{{ $item->barang?->nama_barang }}</div></td>
                                <td><span class="badge bg-primary">{{ $item->jumlah }}</span></td>
                                <td class="small">{{ $item->tanggal_pinjam->format('d/m/Y') }}</td>
                                <td class="small">{{ $item->tanggal_kembali->format('d/m/Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center p-4">
                @if($pengembalian->kondisi_barang === 'baik')
                <div class="display-1 text-success mb-2">✅</div>
                <h5 class="text-success">Kondisi Baik</h5>
                <p class="text-muted small">Barang dikembalikan dalam kondisi baik</p>
                @elseif($pengembalian->kondisi_barang === 'hilang')
                <div class="display-1 text-dark mb-2">❌</div>
                <h5 class="text-danger">Barang Hilang</h5>
                <p class="text-muted small">Stok tidak dikembalikan</p>
                @else
                <div class="display-1 text-warning mb-2">⚠️</div>
                <h5 class="text-warning">{{ $pengembalian->kondisi_label }}</h5>
                <p class="text-muted small">Perlu tindak lanjut perbaikan</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
