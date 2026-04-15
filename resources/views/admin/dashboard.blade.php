@extends('layout.layouts')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')
<div class="space-y-6">

    <!-- Welcome Card -->
    <div class="bg-white p-6 rounded-2xl shadow-md">
        <h2 class="text-2xl font-semibold mb-2">Welcome {{ Auth::user()->username }}👋</h2>
        <p class="text-gray-600">Ini halaman dashboard admin.</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="bg-white p-4 rounded-xl shadow flex flex-col items-center">
            <h3 class="font-semibold text-lg mb-2">Total Aspirasi</h3>
            <p class="text-3xl font-bold">{{ $aspirasis->count() }}</p>
        </div>

        <div class="bg-white p-4 rounded-xl shadow flex flex-col items-center">
            <h3 class="font-semibold text-lg mb-2">Total Siswa</h3>
            <p class="text-3xl font-bold">{{ $users->where('role', 'user')->count() }}</p>
        </div>

        <div class="bg-white p-4 rounded-xl shadow flex flex-col items-center">
            <h3 class="font-semibold text-lg mb-2">Total Kategori</h3>
            <p class="text-3xl font-bold">{{ $kategoris->count() }}</p>
        </div>
    </div>

    <!-- Filter Aspirasi Berdasarkan tanggal -->
    <div class="bg-white p-4 rounded-xl shadow mb-4">
        <form method="GET" class="flex flex-col sm:flex-row gap-3 items-center">

            <input 
                type="date" 
                name="start_date" 
                value="{{ request('start_date') }}"
                class="px-4 py-2 border rounded-lg"
            >

            <span>-</span>

            <input 
                type="date" 
                name="end_date" 
                value="{{ request('end_date') }}"
                class="px-4 py-2 border rounded-lg"
            >

            <button 
                type="submit"
                class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-500"
            >
                Filter
            </button>

            <a href="{{ route('admin.dashboard') }}" 
            class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500">
                Reset
            </a>

        </form>
    </div>

    <!-- Daftar Aspirasi -->
    <div class="bg-white p-6 rounded-2xl shadow">
        <h3 class="text-xl font-semibold mb-4">Daftar Aspirasi</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left border border-gray-200 rounded-lg">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-3 border-b">#</th>
                        <th class="p-3 border-b">Judul</th>
                        <th class="p-3 border-b">Kategori</th>
                        <th class="p-3 border-b">User</th>
                        <th class="p-3 border-b">Feedback</th>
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
                        <td class="p-3">{{ $aspirasi->user->username ?? '-' }}</td>
                        <td class="p-3">{{ $aspirasi->feedback ?? 'tidak ada data' }}</td>
                        <td class="p-3">{{ ucfirst($aspirasi->status) }}</td>
                        <td class="p-3 flex gap-2">
                            <!-- Feedback -->
                            @if(auth()->user()->role === 'admin')
                            <a href="{{ route('aspirasi.feedback', $aspirasi->id) }}" class="flex items-center gap-1 bg-green-100 text-green-600 px-3 py-1 rounded hover:bg-green-200 transition">
                                <i class="ri-chat-1-line text-lg"></i>
                                <span>Feedback</span>
                            </a>
                            @endif  
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Daftar Kategori -->
    <div class="bg-white p-6 rounded-2xl shadow mt-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-semibold">Daftar Kategori</h3>
            <a href="{{ route('kategori.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition">+ Tambah Kategori</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border border-gray-200 rounded-lg">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-3 border-b">#</th>
                        <th class="p-3 border-b">Nama Kategori</th>
                        <th class="p-3 border-b">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($kategoris as $kategori)
                    <tr>
                        <td class="p-3">{{ $loop->iteration }}</td>
                        <td class="p-3">{{ $kategori->nama }}</td>
                        <td class="p-3 flex gap-2">
                           <!-- Edit -->
                        <a href="{{ route('kategori.edit', $kategori->id) }}" class="flex items-center gap-1 bg-yellow-100 text-yellow-600 px-3 py-1 rounded hover:bg-yellow-200 transition">
                            <i class="ri-edit-line text-lg"></i>
                            <span>Edit</span>
                        </a>

                        <!-- Delete -->
                        <form action="{{ route('kategori.destroy', $kategori->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus?')">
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

</div>
@endsection