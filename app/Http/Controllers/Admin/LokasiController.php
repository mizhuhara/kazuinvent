<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lokasi;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class LokasiController extends Controller
{
    public function index(Request $request)
    {
        $query = Lokasi::withCount('barangs');
        if ($request->filled('search')) {
            $query->where('nama_lokasi', 'like', '%' . $request->search . '%');
        }
        $lokasis = $query->latest()->paginate(15)->withQueryString();
        return view('admin.lokasi.index', compact('lokasis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_lokasi' => 'required|unique:lokasis,kode_lokasi|max:20',
            'nama_lokasi' => 'required|max:150',
            'keterangan'  => 'nullable',
        ]);
        $lokasi = Lokasi::create($validated);
        AuditLog::record('create', "Lokasi baru: {$lokasi->nama_lokasi}", $lokasi);
        return redirect()->route('lokasi.index')->with('success', "Lokasi berhasil ditambahkan.");
    }

    public function update(Request $request, Lokasi $lokasi)
    {
        $validated = $request->validate([
            'kode_lokasi' => "required|unique:lokasis,kode_lokasi,{$lokasi->id}|max:20",
            'nama_lokasi' => 'required|max:150',
            'keterangan'  => 'nullable',
            'is_active'   => 'boolean',
        ]);
        $lokasi->update($validated);
        AuditLog::record('update', "Lokasi diupdate: {$lokasi->nama_lokasi}", $lokasi);
        return redirect()->route('lokasi.index')->with('success', "Lokasi berhasil diupdate.");
    }

    public function destroy(Lokasi $lokasi)
    {
        if ($lokasi->barangs()->count() > 0) {
            return redirect()->route('lokasi.index')
                ->with('error', 'Lokasi tidak dapat dihapus karena masih ada barang.');
        }
        AuditLog::record('delete', "Lokasi dihapus: {$lokasi->nama_lokasi}", $lokasi);
        $lokasi->delete();
        return redirect()->route('lokasi.index')->with('success', "Lokasi berhasil dihapus.");
    }
}
