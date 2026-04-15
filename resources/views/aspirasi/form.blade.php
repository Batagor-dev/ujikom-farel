@extends('layout.layouts')

@section('title', isset($aspirasi) ? 'Edit Aspirasi' : 'Tambah Aspirasi')
@section('header', isset($aspirasi) ? 'Edit Aspirasi' : 'Tambah Aspirasi')

@section('content')
<div class="bg-white p-6 rounded-2xl shadow">
    <h3 class="text-2xl font-semibold mb-6">{{ isset($aspirasi) ? 'Edit Aspirasi' : 'Tambah Aspirasi' }}</h3>

    <form action="{{ isset($aspirasi) ? route('aspirasi.update', $aspirasi->id) : route('aspirasi.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($aspirasi))
            @method('PUT')
        @endif

        <!-- Judul -->
        <div class="mb-5">
            <label for="judul" class="block text-gray-700 font-medium mb-2">Judul</label>
            <input 
                type="text" 
                name="judul" 
                id="judul" 
                value="{{ old('judul', $aspirasi->judul ?? '') }}" 
                required
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition"
            >
        </div>

        <!-- Kategori -->
        <div class="mb-5">
            <label for="kategori" class="block text-gray-700 font-medium mb-2">Kategori</label>
            <select 
                name="kategori_id" 
                id="kategori" 
                required
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition"
            >
                <option value="">-- Pilih Kategori --</option>
                @foreach($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" {{ (old('kategori_id', $aspirasi->kategori_id ?? '') == $kategori->id) ? 'selected' : '' }}>
                        {{ $kategori->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Deskripsi -->
        <div class="mb-5">
            <label for="deskripsi" class="block text-gray-700 font-medium mb-2">Deskripsi</label>
            <textarea 
                name="deskripsi" 
                id="deskripsi" 
                rows="4" 
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition"
            >{{ old('deskripsi', $aspirasi->deskripsi ?? '') }}</textarea>
        </div>

        <!-- Gambar -->
        <div class="mb-5">
            <label for="gambar" class="block text-gray-700 font-medium mb-2">Gambar (Opsional)</label>
            <input 
                type="file" 
                name="gambar" 
                id="gambar"
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition"
            >

            <!-- Preview gambar saat ini / old -->
            @if(old('gambar') || (isset($aspirasi) && $aspirasi->gambar))
                <div class="mt-2">
                    <p class="text-sm text-gray-500 mb-1">Preview gambar:</p>
                    <img 
                        src="{{ old('gambar') ? asset('storage/gambar_aspirasi/' . old('gambar')) : (isset($aspirasi) ? asset('storage/gambar_aspirasi/' . $aspirasi->gambar) : '') }}" 
                        alt="Preview Gambar" 
                        class="w-48 h-auto border rounded"
                    >
                </div>
            @endif
        </div>

        <!-- Action Buttons -->
        <div class="flex justify-end gap-3">
            <a href="{{ route('aspirasi.index') }}" class="px-5 py-2 rounded-lg bg-gray-300 hover:bg-gray-400 text-gray-800 transition">Batal</a>
            <button type="submit" class="px-5 py-2 rounded-lg bg-blue-500 hover:bg-blue-600 text-white transition">
                {{ isset($aspirasi) ? 'Update' : 'Simpan' }}
            </button>
        </div>
    </form>
</div>
@endsection