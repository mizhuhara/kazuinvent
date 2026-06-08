@extends('layouts.app')
@section('title', 'Stock Opname')
@section('breadcrumb')<li class="breadcrumb-item active">Stock Opname</li>@endsection
@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="page-title"><i class="bi bi-clipboard-check me-2 text-primary"></i>Stock Opname</h1>
            <p class="page-subtitle">Cocokkan stok fisik dengan stok sistem</p>
        </div>
        <a href="{{ route('stock-opname.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Mulai Stock Opname
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th class="px-3">No Opname</th><th>Tanggal</th><th>Petugas</th><th>Jumlah Item</th><th>Status</th><th class="text-center">Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse($stockOpnames as $so)
                    <tr>
                        <td class="px-3"><code class="small">{{ $so->no_opname }}</code></td>
                        <td>{{ $so->tanggal_opname->format('d F Y') }}</td>
                        <td>{{ $so->petugas?->name }}</td>
                        <td><span class="badge bg-primary rounded-pill">{{ $so->items_count }}</span></td>
                        <td><span class="badge bg-{{ $so->status === 'selesai' ? 'success' : 'warning' }}">{{ ucfirst($so->status) }}</span></td>
                        <td class="text-center">
                            <a href="{{ route('stock-opname.show', $so) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-5 text-muted"><i class="bi bi-inbox fs-1 d-block mb-2"></i>Belum ada stock opname</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($stockOpnames->hasPages())<div class="card-footer">{{ $stockOpnames->links('pagination::bootstrap-5') }}</div>@endif
</div>
@endsection
