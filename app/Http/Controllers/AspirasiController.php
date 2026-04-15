<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aspirasi;
use App\Models\Kategori;
use App\Models\User;

class AspirasiController extends Controller
{
    public function index(Request $request)
    {
        $query = Aspirasi::with(['user', 'kategori']);

        // Filter tanggal (tanpa Carbon)
        if ($request->start_date && $request->end_date) {
            $query->whereBetween('created_at', [
                $request->start_date,
                $request->end_date
            ]);
        }

        $aspirasis = $query->get();

        return view('aspirasi.index', compact('aspirasis'));
    }
    public function create()
    {
        $kategoris = Kategori::all(); 
        return view('aspirasi.form', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048', // optional, max 2MB
        ]);

        $validatedData['user_id'] = auth()->id();
        $validatedData['status'] = 'pending';

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('gambar_aspirasi', $filename, 'public');
            $validatedData['gambar'] = $filename;
        }

        Aspirasi::create($validatedData);

        return redirect()->route('aspirasi.index')->with('success', 'Aspirasi berhasil ditambahkan!');
    }

    public function show(Aspirasi $aspirasi)
    {
        return view('aspirasi.show', compact('aspirasi'));
    }

    public function edit(Aspirasi $aspirasi)
    {
        $kategoris = Kategori::all(); 
        return view('aspirasi.form', compact('aspirasi', 'kategoris'));
    }

    public function update(Request $request, Aspirasi $aspirasi)
    {
        $validatedData = $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048', // optional, max 2MB
        ]);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('gambar_aspirasi', $filename, 'public');
            $validatedData['gambar'] = $filename;
        }
        
        // dd($validatedData);
        $aspirasi->update($validatedData);

        return redirect()->route('aspirasi.index')->with('success', 'Aspirasi berhasil diperbarui!');
    }

    public function destroy(Aspirasi $aspirasi)
    {
        $aspirasi->delete();
        return redirect()->route('aspirasi.index')->with('success', 'Aspirasi berhasil dihapus!');
    }

    public function feedback($id)
    {
        $aspirasi = Aspirasi::findOrFail($id);
        if(auth()->user()->role !== 'admin'){
            abort(403);
        }
        return view('aspirasi.feedback', compact('aspirasi'));
    }

    public function updateFeedback(Request $request, $id)
    {
        $aspirasi = Aspirasi::findOrFail($id);

        $validatedData = $request->validate([
            'feedback' => 'required|string',
            'status' => 'nullable|in:pending,process,completed',
        ]);

        $validatedData['status'] = "completed";

        // dd($validatedData);

        $aspirasi->update($validatedData);

        return redirect()->route('admin.dashboard')->with('success', 'Feedback berhasil diperbarui!');
    }
}
