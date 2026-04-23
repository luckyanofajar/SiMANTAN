<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alat;

class AlatController extends Controller
{
    /**
     * Tampilkan semua alat (yang belum dihapus/soft delete)
     */
    public function index()
    {
        $alats = Alat::all(); // Otomatis exclude yang sudah soft delete
        return view('alat.index', compact('alats'));
    }

    /**
     * Form tambah alat baru
     */
    public function create()
    {
        return view('alat.create');
    }

    /**
     * Simpan alat baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_alat' => 'required|unique:alats,kode_alat',
            'nama_alat' => 'required',
            'merk' => 'required',
            'kategori' => 'required',
            'harga_sewa_per_hari' => 'required|numeric',
        ]);

        Alat::create([
            'kode_alat' => $request->kode_alat,
            'nama_alat' => $request->nama_alat,
            'merk' => $request->merk,
            'kategori' => $request->kategori,
            'spesifikasi' => $request->spesifikasi,
            'status' => 'tersedia',
            'harga_sewa_per_hari' => $request->harga_sewa_per_hari,
        ]);

        return redirect()->route('alat.index')
            ->with('success', 'Alat berhasil ditambahkan!');
    }

    /**
     * Form edit alat
     */
    public function edit($id)
    {
        $alat = Alat::findOrFail($id);
        return view('alat.edit', compact('alat'));
    }

    /**
     * Update alat
     */
    public function update(Request $request, $id)
    {
        $alat = Alat::findOrFail($id);

        $request->validate([
            'kode_alat' => 'required|unique:alats,kode_alat,' . $id,
            'nama_alat' => 'required',
            'merk' => 'required',
            'kategori' => 'required',
            'harga_sewa_per_hari' => 'required|numeric',
        ]);

        $alat->update([
            'kode_alat' => $request->kode_alat,
            'nama_alat' => $request->nama_alat,
            'merk' => $request->merk,
            'kategori' => $request->kategori,
            'spesifikasi' => $request->spesifikasi,
            'harga_sewa_per_hari' => $request->harga_sewa_per_hari,
        ]);

        return redirect()->route('alat.index')
            ->with('success', 'Alat berhasil diupdate!');
    }

    /**
     * Hapus alat (SOFT DELETE)
     */
    public function destroy($id)
    {
        $alat = Alat::findOrFail($id);
        $alat->delete(); // Soft delete, cuma ngisi deleted_at

        return redirect()->route('alat.index')
            ->with('success', 'Alat berhasil dihapus!');
    }

    /**
     * Tampilkan alat yang sudah dihapus (trash)
     */
    public function trash()
    {
        $alats = Alat::onlyTrashed()->get();
        return view('alat.trash', compact('alats'));
    }

    /**
     * Restore alat dari trash
     */
    public function restore($id)
    {
        $alat = Alat::onlyTrashed()->findOrFail($id);
        $alat->restore();

        return redirect()->route('alat.index')
            ->with('success', 'Alat berhasil dikembalikan!');
    }

    /**
     * Hapus permanen dari trash
     */
    public function forceDelete($id)
    {
        $alat = Alat::onlyTrashed()->findOrFail($id);
        $alat->forceDelete(); // Delete permanen dari database

        return redirect()->route('alat.trash')
            ->with('success', 'Alat berhasil dihapus permanen!');
    }
}