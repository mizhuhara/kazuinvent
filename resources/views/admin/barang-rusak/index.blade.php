@extends('layouts.app')
@section('title', 'Barang Rusak')
@section('breadcrumb')<li class="breadcrumb-item active">Barang Rusak</li>@endsection
@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="page-title"><i class="bi bi-exclamation-triangle me-2 text-warning"></i>Laporan Barang Rusak</h1>
            <p class="page-subtitle">Catat dan pantau kerusakan barang inventaris</p>
        </div>
        <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modalLapor">
            <i class="bi bi-plus-lg me-1"></i>Laporkan Kerusakan
        </button>
    </div>
</div>

<div class="d-flex gap-2 mb-3 flex-wrap">
    @foreach(['' => 'Semua', 'dilaporkan' => 'Dilaporkan', 'diproses' => 'Diproses', 'diperbaiki' => 'Diperbaiki', 'disposal' => 'Disposal'] as $val => $label)
    <a href="{{ route('barang-rusak.index', ['status' => $val]) }}"
        class="btn btn-sm {{ request('status', '') === $val ? 'btn-warning' : 'btn-outline-secondary' }}">
        {{ $label }}
    </a>
    @endforeach
</div>

<div class="row g-3">
    @forelse($barangRusaks as $br)
    <div class="col-md-6 col-xl-4">
        <div class="card h-100">
            @if($br->foto_kerusakan)
            <img src="{{ asset('storage/' . $br->foto_kerusakan) }}" class="card-img-top" style="height:150px; object-fit:cover">
            @else
            <div class="text-center p-3" style="background:#fef9c3"><i class="bi bi-exclamation-triangle-fill text-warning fs-1"></i></div>
            @endif
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <code class="small">{{ $br->no_laporan }}</code>
                    <span class="badge bg-{{ $br->status_badge }}">{{ ucfirst(str_replace('_', ' ', $br->status_penanganan)) }}</span>
                </div>
                <h6 class="fw-bold">{{ $br->barang?->nama_barang }}</h6>
                <p class="text-muted small mb-2">{{ Str::limit($br->deskripsi_kerusakan, 80) }}</p>
                <div class="d-flex justify-content-between align-items-center small text-muted">
                    <span><i class="bi bi-calendar me-1"></i>{{ $br->tanggal_laporan->format('d/m/Y') }}</span>
                    <span><i class="bi bi-person me-1"></i>{{ $br->pelapor?->name }}</span>
                </div>
            </div>
            <div class="card-footer bg-transparent">
                <a href="{{ route('barang-rusak.show', $br) }}" class="btn btn-sm btn-outline-primary w-100">
                    <i class="bi bi-eye me-1"></i>Detail & Update Status
                </a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card text-center py-5">
            <i class="bi bi-check-circle-fill fs-1 text-success d-block mb-3"></i>
            <h5>Tidak Ada Laporan Kerusakan</h5>
            <p class="text-muted">Semua barang dalam kondisi baik</p>
        </div>
    </div>
    @endforelse
</div>

@if($barangRusaks->hasPages())<div class="mt-3">{{ $barangRusaks->links('pagination::bootstrap-5') }}</div>@endif

<!-- Modal Lapor Kerusakan -->
<div class="modal fade" id="modalLapor" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('barang-rusak.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-exclamation-triangle me-2 text-warning"></i>Laporkan Kerusakan Barang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Barang *</label>
                            <select name="barang_id" class="form-select" required>
                                <option value="">-- Pilih Barang --</option>
                                @foreach($barangs as $brg)
                                <option value="{{ $brg->id }}">{{ $brg->kode_barang }} - {{ $brg->nama_barang }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Tanggal Laporan *</label>
                            <input type="date" name="tanggal_laporan" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Jenis Kerusakan *</label>
                            <select name="jenis_kerusakan" class="form-select" required>
                                <option value="fisik">Fisik</option>
                                <option value="fungsional">Fungsional</option>
                                <option value="keduanya">Fisik & Fungsional</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Foto Kerusakan</label>
                            <input type="file" name="foto_kerusakan" class="form-control" accept="image/*">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Deskripsi Kerusakan *</label>
                            <textarea name="deskripsi_kerusakan" class="form-control" rows="3" required placeholder="Jelaskan kerusakan secara detail..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning"><i class="bi bi-check me-1"></i>Kirim Laporan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
