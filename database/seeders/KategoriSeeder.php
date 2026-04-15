<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama' => 'Fasilitas'],
            ['nama' => 'Kebersihan'],
            ['nama' => 'Akademik'],
            ['nama' => 'Keamanan'],
            ['nama' => 'Lainnya'],
        ];

        foreach ($data as $item) {
            Kategori::create($item);
        }
    }
}