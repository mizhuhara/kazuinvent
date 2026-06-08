<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BarangRusak;
use App\Models\Barang;
use App\Models\AuditLog;
use App\Services\BarangService;
use Illuminate\Http\Request;

class BarangRusakController extends Controller
{
    public function __construct(private BarangService $barangService) {}

    public function index(Request $request)
    {
        $query = BarangRusak::with(['barang', 'pelapor']);

        if ($request->filled('status')) {
            $query->where('status_penanganan', $request->status);
        }

        if ($request->filled('search')) {
            $query->where('no_laporan', 'like', '%' . $request->search . '%');
        }

        $barangRusaks = $query->latest()->paginate(15)->withQueryString();
        $barangs = Barang::aktif()->get();
        $noLaporan = $this->barangService->generateNoLaporan();

        return view('admin.barang-rusak.index', compact('barangRusaks', 'barangs', 'noLaporan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'barang_id'           => 'required|exists:barangs,id',
            'tanggal_laporan'     => 'required|date',
            'jenis_kerusakan'     => 'required|in:fisik,fungsional,keduanya',
            'deskripsi_kerusakan' => 'required',
            'foto_kerusakan'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto_kerusakan')) {
            $validated['foto_kerusakan'] = $request->file('foto_kerusakan')->store('barang-rusak', 'public');
        }

        $validated['no_laporan'] = $this->barangService->generateNoLaporan();
        $validated['user_id'] = auth()->id();
        $validated['status_penanganan'] = 'dilaporkan';

        $barangRusak = BarangRusak::create($validated);
        AuditLog::record('create', "Laporan kerusakan: {$barangRusak->no_laporan}", $barangRusak);

        return redirect()->route('barang-rusak.index')->with('success', "Laporan kerusakan berhasil dicatat.");
    }

    public function show(BarangRusak $barangRusak)
    {
        $barangRusak->load(['barang', 'pelapor']);
        return view('admin.barang-rusak.show', compact('barangRusak'));
    }

    public function updateStatus(Request $request, BarangRusak $barangRusak)
    {
        $request->validate([
            'status_penanganan'  => 'required|in:dilaporkan,diproses,diperbaiki,disposal',
            'catatan_penanganan' => 'nullable|max:500',
        ]);

        $barangRusak->update([
            'status_penanganan'  => $request->status_penanganan,
            'catatan_penanganan' => $request->catatan_penanganan,
        ]);

        AuditLog::record('update', "Status kerusakan diupdate: {$barangRusak->no_laporan} -> {$request->status_penanganan}", $barangRusak);

        return redirect()->route('barang-rusak.show', $barangRusak)->with('success', "Status kerusakan berhasil diupdate.");
    }
}
