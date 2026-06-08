@extends('layouts.app')
@section('title', 'Laporan Stock Opname')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('laporan.index') }}" class="text-decoration-none">Laporan</a></li>
<li class="breadcrumb-item active">Stock Opname</li>
@endsection

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="page-title"><i class="bi bi-clipboard-check me-2 text-primary"></i>Laporan Stock Opname</h1>
            <p class="page-subtitle">Hasil pemeriksaan dan pencocokan stok fisik barang</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('laporan.stock-opname', array_merge(request()->all(), ['format' => 'excel'])) }}" class="btn btn-success">
                <i class="bi bi-file-earmark-excel me-1"></i>Export Excel
            </a>
            <a href="{{ route('laporan.stock-opname', array_merge(request()->all(), ['format' => 'pdf'])) }}" class="btn btn-danger">
                <i class="bi bi-file-pdf me-1"></i>Export PDF
            </a>
        </div>
    </div>
</div>

<!-- Summary Stats -->
<div class="row g-3 mb-3">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-primary-subtle rounded p-3 me-3">
                        <i class="bi bi-clipboard-check fs-4 text-primary"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Total Opname</div>
                        <div class="fs-4 fw-bold">{{ $data->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-success-subtle rounded p-3 me-3">
                        <i class="bi bi-check-circle fs-4 text-success"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Selesai</div>
                        <div class="fs-4 fw-bold">{{ $data->where('status', 'selesai')->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-warning-subtle rounded p-3 me-3">
                        <i class="bi bi-hourglass-split fs-4 text-warning"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Proses</div>
                        <div class="fs-4 fw-bold">{{ $data->where('status', 'proses')->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-info-subtle rounded p-3 me-3">
                        <i class="bi bi-boxes fs-4 text-info"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Total Items</div>
                        <div class="fs-4 fw-bold">{{ $data->sum(fn($so) => $so->items->count()) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter -->
<div class="card mb-3">
    <div class="card-body py-3">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Dari Tanggal</label>
                <input type="date" name="tanggal_dari" class="form-control" value="{{ request('tanggal_dari') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Sampai Tanggal</label>
                <input type="date" name="tanggal_sampai" class="form-control" value="{{ request('tanggal_sampai') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Periode</label>
                <select name="periode" class="form-select">
                    <option value="">-- Pilih --</option>
                    <option value="hari_ini" {{ request('periode') === 'hari_ini' ? 'selected' : '' }}>Hari Ini</option>
                    <option value="minggu_ini" {{ request('periode') === 'minggu_ini' ? 'selected' : '' }}>Minggu Ini</option>
                    <option value="bulan_ini" {{ request('periode') === 'bulan_ini' ? 'selected' : '' }}>Bulan Ini</option>
                    <option value="tahun_ini" {{ request('periode') === 'tahun_ini' ? 'selected' : '' }}>Tahun Ini</option>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-funnel me-1"></i>Filter</button>
                <a href="{{ route('laporan.stock-opname') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="tableStockOpname">
                <thead>
                    <tr>
                        <th class="px-3">No</th>
                        <th>No Opname</th>
                        <th>Tanggal</th>
                        <th>Barang</th>
                        <th class="text-center">Stok Sistem</th>
                        <th class="text-center">Stok Fisik</th>
                        <th class="text-center">Selisih</th>
                        <th>Keterangan</th>
                        <th>Petugas</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @php $rowNo = 1; @endphp
                    @forelse($data as $so)
                        @foreach($so->items as $item)
                        <tr>
                            <td class="px-3">{{ $rowNo++ }}</td>
                            <td><code>{{ $so->no_opname }}</code></td>
                            <td class="small">{{ $so->tanggal_opname->format('d/m/Y') }}</td>
                            <td>
                                <div class="fw-semibold small">{{ $item->barang?->nama_barang }}</div>
                                <code class="text-muted" style="font-size:.7rem">{{ $item->barang?->kode_barang }}</code>
                            </td>
                            <td class="text-center">{{ $item->stok_sistem }}</td>
                            <td class="text-center fw-bold">{{ $item->stok_fisik }}</td>
                            <td class="text-center">
                                <span class="badge {{ $item->selisih == 0 ? 'bg-success' : ($item->selisih > 0 ? 'bg-info' : 'bg-danger') }}">
                                    {{ $item->selisih > 0 ? '+' . $item->selisih : $item->selisih }}
                                </span>
                            </td>
                            <td class="small text-muted">{{ $item->keterangan ?? '-' }}</td>
                            <td class="small">{{ $so->petugas?->name }}</td>
                            <td>
                                <span class="badge {{ $so->status === 'selesai' ? 'bg-success' : 'bg-warning' }}">
                                    {{ ucfirst($so->status) }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    @empty
                    <tr>
                        <td colspan="10" class="text-center py-5 text-muted">
                            <i class="bi bi-clipboard fs-1 d-block mb-2"></i>
                            Belum ada data stock opname
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#tableStockOpname').DataTable({
            paging: true,
            pageLength: 25,
            ordering: true,
            order: [[2, 'desc']],
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
            }
        });
    });
</script>
@endpush
