<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;

class KategoriController extends Controller
{
    public function index()
    {
        return view('kategori.index');
    }

    public function create()
    {
        return view('kategori.form');
    }

    public function store(Request $request)
    {
        // Validasi data
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255|unique:kategoris,nama',
            'deskripsi' => 'nullable|string',
        ]);

        // Simpan kategori baru ke database
        Kategori::create($validatedData);

        // Redirect ke halaman kategori dengan pesan sukses
        return redirect()->route('admin.dashboard')->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function edit(Kategori $kategori)
    {
        return view('kategori.form', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori)
    {
        // Validasi data
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255|unique:kategoris,nama',
            'deskripsi' => 'nullable|string',
        ]);

        // Update kategori di database
        $kategori->update($validatedData);

        // Redirect ke halaman kategori dengan pesan sukses
        return redirect()->route('admin.dashboard')->with('success', 'Kategori berhasil diperbarui!');
    }

    public function destroy(Kategori $kategori)
    {
        // Hapus kategori dari database
        $kategori->delete();

        // Redirect ke halaman kategori dengan pesan sukses
        return redirect()->route('admin.dashboard')->with('success', 'Kategori berhasil dihapus!');
    }


}
