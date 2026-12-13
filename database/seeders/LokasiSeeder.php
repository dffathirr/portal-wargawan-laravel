<?php

namespace Database\Seeders;

use App\Models\Lokasi;
use Illuminate\Database\Seeder;

class LokasiSeeder extends Seeder
{
    public function run(): void
    {
        $daftarLokasi = [
            ['rt' => '01', 'rw' => '05', 'dusun' => 'Dusun Mawar'],
            ['rt' => '02', 'rw' => '05', 'dusun' => 'Dusun Mawar'],
            ['rt' => '03', 'rw' => '05', 'dusun' => 'Dusun Melati'],
            ['rt' => '04', 'rw' => '05', 'dusun' => 'Dusun Melati'],
        ];

        foreach ($daftarLokasi as $item) {
            Lokasi::firstOrCreate($item);
        }
    }
}
