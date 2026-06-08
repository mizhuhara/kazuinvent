@extends('layouts.app')
@section('title', 'Detail Peminjaman')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('peminjaman.index') }}">Peminjaman</a></li>
<li class="breadcrumb-item active">{{ $peminjaman->no_peminjaman }}</li>
@endsection
@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h1 class="page-title">Detail Peminjaman</h1>
        <div class="d-flex gap-2">
            @if($peminjaman->status === 'menunggu' && (auth()->user()->hasRole('super-admin') || auth()->user()->hasRole('admin-inventaris')))
            <form action="{{ route('peminjaman.approve', $peminjaman) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-success"><i class="bi bi-check-lg me-1"></i>Setujui</button>
            </form>
            <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalTolak">
                <i class="bi bi-x-lg me-1"></i>Tolak
            </button>
            @endif
            <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-info-circle me-2 text-primary"></i>Info Peminjaman</div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-6"><div class="text-muted small">No Peminjaman</div><div class="fw-bold"><code>{{ $peminjaman->no_peminjaman }}</code></div></div>
                    <div class="col-6"><div class="text-muted small">Status</div><span class="badge bg-{{ $peminjaman->status_badge }} fs-6">{{ $peminjaman->status_label }}</span></div>
                    <div class="col-6"><div class="text-muted small">Peminjam</div><div class="fw-semibold">{{ $peminjaman->peminjam?->name }}</div></div>
                    <div class="col-6"><div class="text-muted small">Tanggal Pengajuan</div><div>{{ $peminjaman->created_at->format('d F Y, H:i') }}</div></div>
                    @if($peminjaman->approved_by)
                    <div class="col-6"><div class="text-muted small">Disetujui Oleh</div><div>{{ $peminjaman->approvedBy?->name }}</div></div>
                    <div class="col-6"><div class="text-muted small">Tanggal Persetujuan</div><div>{{ $peminjaman->approved_at?->format('d F Y, H:i') }}</div></div>
                    @endif
                    @if($peminjaman->keperluan)
                    <div class="col-12"><div class="text-muted small">Keperluan</div><div>{{ $peminjaman->keperluan }}</div></div>
                    @endif
                    @if($peminjaman->catatan_admin)
                    <div class="col-12">
                        <div class="text-muted small">Catatan Admin</div>
                        <div class="alert alert-warning py-2 mt-1 mb-0">{{ $peminjaman->catatan_admin }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Items -->
        <div class="card">
            <div class="card-header"><i class="bi bi-list-ul me-2"></i>Daftar Barang Dipinjam</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead><tr><th class="px-3">Barang</th><th>Jumlah</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th></tr></thead>
                        <tbody>
                            @foreach($peminjaman->items as $item)
                            <tr>
                                <td class="px-3">
                                    <div class="fw-semibold small">{{ $item->barang?->nama_barang }}</div>
                                    <code class="text-muted" style="font-size:.7rem">{{ $item->barang?->kode_barang }}</code>
                                </td>
                                <td><span class="badge bg-primary">{{ $item->jumlah }}</span></td>
                                <td class="small">{{ $item->tanggal_pinjam->format('d/m/Y') }}</td>
                                <td class="small">
                                    <span class="{{ $item->isTerlambat() ? 'text-danger fw-bold' : '' }}">
                                        {{ $item->tanggal_kembali->format('d/m/Y') }}
                                        @if($item->isTerlambat()) <i class="bi bi-exclamation-triangle-fill ms-1"></i>@endif
                                    </span>
                                </td>
                                <td>
                                    @if($item->tanggal_kembali_aktual)
                                        <span class="badge bg-success">Dikembalikan</span>
                                    @elseif($item->isTerlambat())
                                        <span class="badge bg-danger">Terlambat</span>
                                    @else
                                        <span class="badge bg-info">Dipinjam</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Peminjam Info -->
        <div class="card mb-4">
            <div class="card-body text-center">
                <img src="{{ $peminjaman->peminjam?->avatar_url }}" class="rounded-circle mb-3" width="72" height="72" style="object-fit:cover">
                <h5 class="mb-1">{{ $peminjaman->peminjam?->name }}</h5>
                <p class="text-muted small mb-2">{{ $peminjaman->peminjam?->email }}</p>
                <span class="badge bg-{{ $peminjaman->peminjam?->role_badge }}">{{ $peminjaman->peminjam?->role_display }}</span>
            </div>
        </div>

        @if($peminjaman->pengembalian)
        <div class="card">
            <div class="card-header fw-bold text-success"><i class="bi bi-check-circle me-2"></i>Sudah Dikembalikan</div>
            <div class="card-body">
                <div class="small">
                    <div><strong>No Pengembalian:</strong> <code>{{ $peminjaman->pengembalian->no_pengembalian }}</code></div>
                    <div><strong>Tanggal:</strong> {{ $peminjaman->pengembalian->tanggal_pengembalian->format('d/m/Y') }}</div>
                    <div><strong>Kondisi:</strong> {{ $peminjaman->pengembalian->kondisi_label }}</div>
                </div>
            </div>
        </div>
        @elseif(in_array($peminjaman->status, ['dipinjam', 'terlambat']))
        <div class="card border-warning">
            <div class="card-body text-center">
                <i class="bi bi-arrow-return-left fs-2 text-warning mb-2 d-block"></i>
                <p class="text-muted small">Barang belum dikembalikan</p>
                <a href="{{ route('pengembalian.index') }}" class="btn btn-warning btn-sm w-100">
                    Proses Pengembalian
                </a>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Modal Tolak -->
<div class="modal fade" id="modalTolak" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('peminjaman.reject', $peminjaman) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title text-danger">Tolak Peminjaman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label fw-semibold">Alasan Penolakan *</label>
                    <textarea name="catatan_admin" class="form-control" rows="3" required placeholder="Jelaskan alasan penolakan..."></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak Peminjaman</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
