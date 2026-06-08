<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\PeminjamanItem;
use App\Models\Barang;
use App\Models\AuditLog;
use App\Services\BarangService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    public function __construct(private BarangService $barangService) {}

    public function create()
    {
        return redirect()->route('peminjaman.index')->with('showModal', true);
    }

    public function index(Request $request)
    {
        $query = Peminjaman::with(['peminjam', 'items.barang', 'approvedBy']);

        // Regular user hanya melihat peminjaman sendiri
        if (auth()->user()->hasRole('user')) {
            $query->where('user_id', auth()->id());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where('no_peminjaman', 'like', '%' . $request->search . '%');
        }

        $peminjamans = $query->latest()->paginate(15)->withQueryString();
        $barangs = Barang::aktif()->where('stok', '>', 0)->get();
        $noPeminjaman = $this->barangService->generateNoPeminjaman();

        return view('admin.peminjaman.index', compact('peminjamans', 'barangs', 'noPeminjaman'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'keperluan'              => 'nullable|max:500',
            'items'                  => 'required|array|min:1',
            'items.*.barang_id'      => 'required|exists:barangs,id',
            'items.*.jumlah'         => 'required|integer|min:1',
            'items.*.tanggal_pinjam' => 'required|date',
            'items.*.tanggal_kembali'=> 'required|date|after_or_equal:items.*.tanggal_pinjam',
        ]);

        DB::transaction(function () use ($request) {
            $peminjaman = Peminjaman::create([
                'no_peminjaman' => $this->barangService->generateNoPeminjaman(),
                'user_id'       => auth()->id(),
                'keperluan'     => $request->keperluan,
                'status'        => 'menunggu',
            ]);

            foreach ($request->items as $item) {
                PeminjamanItem::create([
                    'peminjaman_id'  => $peminjaman->id,
                    'barang_id'      => $item['barang_id'],
                    'jumlah'         => $item['jumlah'],
                    'tanggal_pinjam' => $item['tanggal_pinjam'],
                    'tanggal_kembali'=> $item['tanggal_kembali'],
                ]);
            }

            AuditLog::record('create', "Peminjaman diajukan: {$peminjaman->no_peminjaman}", $peminjaman);
        });

        return redirect()->route('peminjaman.index')->with('success', "Peminjaman berhasil diajukan.");
    }

    public function show(Peminjaman $peminjaman)
    {
        // Regular user hanya bisa lihat peminjaman sendiri
        if (auth()->user()->hasRole('user') && $peminjaman->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki izin untuk melihat peminjaman ini.');
        }

        $peminjaman->load(['peminjam', 'items.barang', 'approvedBy', 'pengembalian']);
        return view('admin.peminjaman.show', compact('peminjaman'));
    }

    public function approve(Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'menunggu') {
            return redirect()->back()->with('error', 'Peminjaman sudah diproses.');
        }

        DB::transaction(function () use ($peminjaman) {
            // Check stok for all items
            foreach ($peminjaman->items as $item) {
                if ($item->barang->stok < $item->jumlah) {
                    throw new \Exception("Stok {$item->barang->nama_barang} tidak mencukupi.");
                }
            }

            $peminjaman->update([
                'status'      => 'dipinjam',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);

            // Kurangi stok
            foreach ($peminjaman->items as $item) {
                $item->barang->decrement('stok', $item->jumlah);
            }

            AuditLog::record('approve', "Peminjaman disetujui: {$peminjaman->no_peminjaman}", $peminjaman);
        });

        return redirect()->route('peminjaman.show', $peminjaman)->with('success', "Peminjaman telah disetujui.");
    }

    public function reject(Request $request, Peminjaman $peminjaman)
    {
        $request->validate(['catatan_admin' => 'required|max:500']);

        $peminjaman->update([
            'status'        => 'ditolak',
            'catatan_admin' => $request->catatan_admin,
            'approved_by'   => auth()->id(),
            'approved_at'   => now(),
        ]);

        AuditLog::record('reject', "Peminjaman ditolak: {$peminjaman->no_peminjaman}", $peminjaman);

        return redirect()->route('peminjaman.show', $peminjaman)->with('success', "Peminjaman telah ditolak.");
    }

    public function destroy(Peminjaman $peminjaman)
    {
        if (in_array($peminjaman->status, ['dipinjam', 'selesai'])) {
            return redirect()->back()->with('error', 'Peminjaman yang sudah berjalan tidak dapat dihapus.');
        }
        AuditLog::record('delete', "Peminjaman dihapus: {$peminjaman->no_peminjaman}", $peminjaman);
        $peminjaman->delete();
        return redirect()->route('peminjaman.index')->with('success', "Peminjaman berhasil dihapus.");
    }
}
