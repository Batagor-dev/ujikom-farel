<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Aspirasi;
use App\Models\User;
use App\Models\Kategori;

class AspirasiSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $kategoris = Kategori::all();

        $data = [
            [
                'judul' => 'Perbaikan AC Kelas',
                'deskripsi' => 'AC di kelas sering mati dan panas',
                'status' => 'pending',
                'created_at' => '2026-04-01 08:00:00',
            ],
            [
                'judul' => 'Kebersihan Toilet',
                'deskripsi' => 'Toilet kurang bersih dan perlu perawatan',
                'status' => 'process',
                'created_at' => '2026-04-05 10:30:00',
            ],
            [
                'judul' => 'Penambahan WiFi',
                'deskripsi' => 'Sinyal WiFi kurang kuat di beberapa area',
                'status' => 'completed',
                'created_at' => '2026-04-10 14:15:00',
            ],
            [
                'judul' => 'Lampu Rusak',
                'deskripsi' => 'Lampu di lorong mati',
                'status' => 'pending',
                'created_at' => '2026-04-12 09:00:00',
            ],
            [
                'judul' => 'Kantin Mahal',
                'deskripsi' => 'Harga makanan terlalu mahal',
                'status' => 'process',
                'created_at' => '2026-04-15 12:00:00',
            ],
        ];

        foreach ($data as $item) {
            Aspirasi::create([
                'judul' => $item['judul'],
                'deskripsi' => $item['deskripsi'],
                'status' => $item['status'],
                'user_id' => $users->random()->id,
                'kategori_id' => $kategoris->random()->id,
                'feedback' => null,
                'created_at' => $item['created_at'],
                'updated_at' => $item['created_at'],
            ]);
        }
    }
}