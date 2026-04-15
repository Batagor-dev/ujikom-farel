@extends('layout.layouts')

@section('title', isset($kategori) ? 'Edit Kategori' : 'Tambah Kategori')
@section('header', isset($kategori) ? 'Edit Kategori' : 'Tambah Kategori')

@section('content')
<div class="bg-white p-6 rounded-2xl shadow">
    <h3 class="text-2xl font-semibold mb-6">{{ isset($kategori) ? 'Edit Kategori' : 'Tambah Kategori' }}</h3>

    <form action="{{ isset($kategori) ? route('kategori.update', $kategori->id) : route('kategori.store') }}" method="POST">
        @csrf
        @if(isset($kategori))
            @method('PUT')
        @endif

        <!-- Nama Kategori -->
        <div class="mb-5">
            <label for="nama" class="block text-gray-700 font-medium mb-2">Nama Kategori</label>
            <input 
                type="text" 
                name="nama" 
                id="nama" 
                value="{{ old('nama', $kategori->nama ?? '') }}" 
                required
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition"
            >
            @error('nama')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Deskripsi -->
        <div class="mb-5">
            <label for="deskripsi" class="block text-gray-700 font-medium mb-2">Deskripsi</label>
            <textarea 
                name="deskripsi" 
                id="deskripsi" 
                rows="4" 
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition"
            >{{ old('deskripsi', $kategori->deskripsi ?? '') }}</textarea>
            @error('deskripsi')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Action Buttons -->
        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.dashboard') }}" class="px-5 py-2 rounded-lg bg-gray-300 hover:bg-gray-400 text-gray-800 transition">Batal</a>
            <button type="submit" class="px-5 py-2 rounded-lg bg-blue-500 hover:bg-blue-600 text-white transition">
                {{ isset($kategori) ? 'Update' : 'Simpan' }}
            </button>
        </div>
    </form>
</div>
@endsection