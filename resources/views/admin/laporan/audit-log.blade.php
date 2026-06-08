@extends('layouts.app')
@section('title', 'Audit Log Sistem')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('laporan.index') }}" class="text-decoration-none">Laporan</a></li>
<li class="breadcrumb-item active">Audit Log</li>
@endsection

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="page-title"><i class="bi bi-journal-text me-2 text-dark"></i>Audit Log Sistem</h1>
            <p class="page-subtitle">Catatan seluruh aktivitas pengguna dalam sistem</p>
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
                        <i class="bi bi-journal-text fs-4 text-primary"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Total Aktivitas</div>
                        <div class="fs-4 fw-bold">{{ $stats->sum() }}</div>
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
                        <i class="bi bi-plus-circle fs-4 text-success"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Create</div>
                        <div class="fs-4 fw-bold">{{ $stats->get('create', 0) }}</div>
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
                        <i class="bi bi-pencil-square fs-4 text-warning"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Update</div>
                        <div class="fs-4 fw-bold">{{ $stats->get('update', 0) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-danger-subtle rounded p-3 me-3">
                        <i class="bi bi-x-circle fs-4 text-danger"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Delete / Login</div>
                        <div class="fs-4 fw-bold">{{ $stats->get('delete', 0) + $stats->get('login', 0) }}</div>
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
                <label class="form-label small fw-semibold">Event</label>
                <select name="event" class="form-select">
                    <option value="">-- Semua Event --</option>
                    <option value="create" {{ request('event') === 'create' ? 'selected' : '' }}>Create</option>
                    <option value="update" {{ request('event') === 'update' ? 'selected' : '' }}>Update</option>
                    <option value="delete" {{ request('event') === 'delete' ? 'selected' : '' }}>Delete</option>
                    <option value="login"  {{ request('event') === 'login'  ? 'selected' : '' }}>Login</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Dari Tanggal</label>
                <input type="date" name="tanggal_dari" class="form-control" value="{{ request('tanggal_dari') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Sampai Tanggal</label>
                <input type="date" name="tanggal_sampai" class="form-control" value="{{ request('tanggal_sampai') }}">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-funnel me-1"></i>Filter</button>
                <a href="{{ route('laporan.audit-log') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="tableAuditLog">
                <thead>
                    <tr>
                        <th class="px-3">No</th>
                        <th>Waktu</th>
                        <th>Pengguna</th>
                        <th>Aksi</th>
                        <th>Deskripsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $i => $entry)
                    <tr>
                        <td class="px-3">{{ ($data->currentPage() - 1) * $data->perPage() + $i + 1 }}</td>
                        <td class="small">{{ $entry->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle d-flex align-items-center justify-content-center"
                                    style="width:28px;height:28px;background:var(--primary-light);font-size:.7rem;font-weight:700;color:var(--primary)">
                                    {{ strtoupper(substr($entry->user?->name ?? 'S', 0, 1)) }}
                                </div>
                                <span class="small">{{ $entry->user?->name ?? 'System' }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-{{ $entry->event_badge }}">
                                <i class="{{ $entry->event_icon }} me-1"></i>{{ ucfirst($entry->event) }}
                            </span>
                        </td>
                        <td class="small text-muted">{{ Str::limit($entry->description, 100) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-journal-x fs-1 d-block mb-2"></i>
                            Tidak ada audit log untuk filter ini
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($data->hasPages())
    <div class="card-footer d-flex justify-content-between align-items-center">
        <small class="text-muted">{{ $data->total() }} total aktivitas</small>
        {{ $data->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#tableAuditLog').DataTable({
            paging: false,
            ordering: true,
            order: [[1, 'desc']],
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
            }
        });
    });
</script>
@endpush
