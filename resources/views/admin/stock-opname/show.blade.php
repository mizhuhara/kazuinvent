@extends('layouts.app')
@section('title', 'Detail Stock Opname')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('stock-opname.index') }}">Stock Opname</a></li>
<li class="breadcrumb-item active">{{ $stockOpname->no_opname }}</li>
@endsection
@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="page-title">Hasil Stock Opname</h1>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-outline-secondary"><i class="bi bi-printer me-1"></i>Cetak</button>
            <a href="{{ route('stock-opname.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card p-3 text-center">
            <div class="fw-bold fs-4">{{ $stockOpname->no_opname }}</div>
            <div class="text-muted small">No Opname</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 text-center">
            <div class="fw-bold fs-4">{{ $stockOpname->tanggal_opname->format('d/m/Y') }}</div>
            <div class="text-muted small">Tanggal</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 text-center">
            <div class="fw-bold fs-4">{{ $stockOpname->items->count() }}</div>
            <div class="text-muted small">Total Item</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 text-center">
            <div class="fw-bold fs-4 text-{{ $stockOpname->items->where('stok_fisik', '!=', 'stok_sistem')->count() > 0 ? 'warning' : 'success' }}">
                {{ $stockOpname->items->filter(fn($i) => $i->stok_fisik != $i->stok_sistem)->count() }}
            </div>
            <div class="text-muted small">Selisih</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><i class="bi bi-table me-2"></i>Hasil Pencocokan Stok</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0">
                <thead>
                    <tr><th class="px-3">Barang</th><th>Kategori</th><th class="text-center">Stok Sistem</th><th class="text-center">Stok Fisik</th><th class="text-center">Selisih</th><th>Keterangan</th></tr>
                </thead>
                <tbody>
                    @foreach($stockOpname->items as $item)
                    <tr class="{{ $item->stok_fisik != $item->stok_sistem ? 'table-warning' : '' }}">
                        <td class="px-3">
                            <div class="fw-semibold small">{{ $item->barang?->nama_barang }}</div>
                            <code class="text-muted" style="font-size:.7rem">{{ $item->barang?->kode_barang }}</code>
                        </td>
                        <td class="small">{{ $item->barang?->kategori?->nama_kategori }}</td>
                        <td class="text-center"><span class="badge bg-secondary">{{ $item->stok_sistem }}</span></td>
                        <td class="text-center"><span class="badge bg-primary">{{ $item->stok_fisik }}</span></td>
                        <td class="text-center">
                            @php $sel = $item->stok_fisik - $item->stok_sistem; @endphp
                            <span class="badge bg-{{ $sel > 0 ? 'success' : ($sel < 0 ? 'danger' : 'secondary') }}">
                                {{ $sel > 0 ? '+' : '' }}{{ $sel }}
                            </span>
                        </td>
                        <td class="small text-muted">{{ $item->keterangan ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
