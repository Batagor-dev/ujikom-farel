@extends('layout.layouts')
@section('content')
<div class="bg-white p-6 rounded-2xl shadow mb-6">
    <h2 class="text-2xl font-semibold mb-2">Detail Aspirasi</h2>
    <p class="text-gray-600">Informasi lengkap aspirasi Anda.</p>
</div>

<div class="bg-white p-6 rounded-2xl shadow">
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-xl font-semibold">{{ $aspirasi->judul }}</h3>
        <a href="{{ route('aspirasi.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded transition">
            Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Detail Text -->
        <div class="space-y-4">
            <p><strong>Kategori:</strong> {{ $aspirasi->kategori->nama ?? '-' }}</p>
            <p><strong>Status:</strong> {{ ucfirst($aspirasi->status) }}</p>
            <p><strong>Dibuat oleh:</strong> {{ $aspirasi->user->username ?? '-' }}</p>
            <p><strong>Deskripsi:</strong></p>
            <p class="text-gray-700">{{ $aspirasi->deskripsi }}</p>
            <p class="text-sm text-gray-500 mb-1">Preview gambar:</p>
            @if($aspirasi->gambar)
                <img 
                    src="{{ asset('storage/gambar_aspirasi/' . $aspirasi->gambar) }}" 
                    alt="Preview Gambar" 
                    class="w-48 h-auto border rounded"
                >
            @else
                <p class="text-gray-400">Belum ada gambar</p>
            @endif
        </div>

    </div>
</div>

<div class="bg-white p-6 rounded-2xl shadow mt-6">
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-xl font-semibold">Feedback</h3>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Detail Text -->
        <div class="space-y-4">
            <p><{{ $aspirasi->feedback ?? 'Admin Belum Memberikan FeedBack' }}</p>
        </div>
    </div>
</div>
@endsection