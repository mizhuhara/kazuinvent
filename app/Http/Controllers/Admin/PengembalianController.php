<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengembalian;
use App\Models\Peminjaman;
use App\Models\AuditLog;
use App\Services\BarangService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengembalianController extends Controller
{
    public function __construct(private BarangService $barangService) {}

    public function index(Request $request)
    {
        $query = Pengembalian::with(['peminjaman.peminjam', 'petugas']);

        if ($request->filled('search')) {
            $query->where('no_pengembalian', 'like', '%' . $request->search . '%');
        }

        $pengembalians = $query->latest()->paginate(15)->withQueryString();

        // Peminjaman yang masih dipinjam (belum dikembalikan)
        $peminjamanBelumKembali = Peminjaman::whereIn('status', ['dipinjam', 'terlambat'])
            ->with(['peminjam', 'items.barang'])
            ->get();

        $noPengembalian = $this->barangService->generateNoPengembalian();

        return view('admin.pengembalian.index', compact('pengembalians', 'peminjamanBelumKembali', 'noPengembalian'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'peminjaman_id'       => 'required|exists:peminjamans,id',
            'tanggal_pengembalian'=> 'required|date',
            'kondisi_barang'      => 'required|in:baik,rusak_ringan,rusak_berat,hilang',
            'catatan'             => 'nullable|max:500',
        ]);

        $peminjaman = Peminjaman::with('items.barang')->findOrFail($validated['peminjaman_id']);

        if (!in_array($peminjaman->status, ['dipinjam', 'terlambat'])) {
            return redirect()->back()->with('error', 'Peminjaman tidak dalam status dipinjam.');
        }

        DB::transaction(function () use ($validated, $peminjaman) {
            $pengembalian = Pengembalian::create([
                'no_pengembalian'      => $this->barangService->generateNoPengembalian(),
                'peminjaman_id'        => $peminjaman->id,
                'user_id'              => auth()->id(),
                'tanggal_pengembalian' => $validated['tanggal_pengembalian'],
                'kondisi_barang'       => $validated['kondisi_barang'],
                'catatan'              => $validated['catatan'] ?? null,
            ]);

            // Kembalikan stok (hanya jika kondisi bukan hilang)
            if ($validated['kondisi_barang'] !== 'hilang') {
                foreach ($peminjaman->items as $item) {
                    $item->barang->increment('stok', $item->jumlah);
                    $item->update(['tanggal_kembali_aktual' => $validated['tanggal_pengembalian']]);
                }
            }

            // Update status peminjaman
            $peminjaman->update(['status' => 'selesai']);

            AuditLog::record('return', "Pengembalian barang: {$pengembalian->no_pengembalian} - Peminjaman {$peminjaman->no_peminjaman}", $pengembalian);
        });

        return redirect()->route('pengembalian.index')->with('success', "Pengembalian berhasil dicatat dan stok telah diperbarui.");
    }

    public function show(Pengembalian $pengembalian)
    {
        $pengembalian->load(['peminjaman.peminjam', 'peminjaman.items.barang', 'petugas']);
        return view('admin.pengembalian.show', compact('pengembalian'));
    }
}
