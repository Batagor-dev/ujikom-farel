@extends('layout.layouts')
@section('content')
<div class="bg-white p-6 rounded-2xl shadow mb-6">
    <h2 class="text-2xl font-semibold mb-2">Welcome {{Auth::user()->username}} 👋</h2>
    <p class="text-gray-600">Ini halaman dashboard user.</p>
</div>

<div class="bg-white p-6 rounded-2xl shadow">
    <!-- Header dengan tombol Tambah Aspirasi -->
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-xl font-semibold">Daftar Aspirasi Anda</h3>
        <div class="flex gap-2">
            <a href="{{ route('aspirasi.create') }}" class="flex items-center gap-2 bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition">
                <i class="ri-add-line text-lg"></i>
                <span>Tambah Aspirasi</span>
            </a>
        </div>
    </div>
    
    <!-- Tabel Aspirasi -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border border-gray-200 rounded-lg">
            <thead class="bg-gray-50">
                <tr>
                    <th class="p-3 border-b">#</th>
                    <th class="p-3 border-b">Judul</th>
                    <th class="p-3 border-b">Kategori</th>
                    <th class="p-3 border-b">Status</th>
                    <th class="p-3 border-b">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($aspirasis as $aspirasi)
                <tr>
                    <td class="p-3">{{ $loop->iteration }}</td>
                    <td class="p-3">{{ $aspirasi->judul }}</td>
                    <td class="p-3">{{ $aspirasi->kategori->nama ?? '-' }}</td>
                    <td class="p-3">{{ ucfirst($aspirasi->status) }}</td>
                    <td class="p-3 flex gap-2">
                       <!-- Show -->
                        <a href="{{ route('aspirasi.show', $aspirasi->id) }}" class="flex items-center gap-1 bg-blue-100 text-blue-600 px-3 py-1 rounded hover:bg-blue-200 transition">
                            <i class="ri-eye-line text-lg"></i>
                            <span>Show</span>
                        </a>

                        <!-- Edit -->
                        <a href="{{ route('aspirasi.edit', $aspirasi->id) }}" class="flex items-center gap-1 bg-yellow-100 text-yellow-600 px-3 py-1 rounded hover:bg-yellow-200 transition">
                            <i class="ri-edit-line text-lg"></i>
                            <span>Edit</span>
                        </a>

                        <!-- Delete -->
                        <form action="{{ route('aspirasi.destroy', $aspirasi->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="flex items-center gap-1 bg-red-100 text-red-600 px-3 py-1 rounded hover:bg-red-200 transition">
                                <i class="ri-delete-bin-line text-lg"></i>
                                <span>Delete</span>
                            </button>
                        </form> 
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection