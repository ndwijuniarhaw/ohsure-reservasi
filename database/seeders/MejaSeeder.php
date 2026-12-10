<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\Meja;
use Illuminate\Database\Seeder;

class MejaSeeder extends Seeder
{
    public function run(): void
    {
        $indoor  = Area::where('nama_area', 'Indoor')->first();
        $smoking = Area::where('nama_area', 'Outdoor (Smoking Area)')->first();
        $meeting = Area::where('nama_area', 'Meeting Room')->first();

        $mejaUtama = [
            // Indoor (Free)
            ['area_id' => $indoor->id, 'nama_meja' => 'Indoor - 2 Orang',           'kapasitas' => 2,  'harga_booking' => 0,      'minimal_order' => 0,      'stok' => 5],
            ['area_id' => $indoor->id, 'nama_meja' => 'Indoor - 4 Orang (Reguler)', 'kapasitas' => 4,  'harga_booking' => 0,      'minimal_order' => 0,      'stok' => 4],
            ['area_id' => $indoor->id, 'nama_meja' => 'Indoor - 4 Orang (Sofa)',    'kapasitas' => 4,  'harga_booking' => 0,      'minimal_order' => 0,      'stok' => 3],
            ['area_id' => $indoor->id, 'nama_meja' => 'Indoor - 6 Orang',           'kapasitas' => 6,  'harga_booking' => 0,      'minimal_order' => 0,      'stok' => 2],

            // Outdoor / Smoking Area (Free)
            ['area_id' => $smoking->id, 'nama_meja' => 'Smoking Room - 2 Orang',    'kapasitas' => 2,  'harga_booking' => 0,      'minimal_order' => 0,      'stok' => 4],
            ['area_id' => $smoking->id, 'nama_meja' => 'Smoking Room - 4 Orang',    'kapasitas' => 4,  'harga_booking' => 0,      'minimal_order' => 0,      'stok' => 4],
            ['area_id' => $smoking->id, 'nama_meja' => 'Smoking Room - 6 Orang',    'kapasitas' => 6,  'harga_booking' => 0,      'minimal_order' => 0,      'stok' => 2],

            // Meeting Room (Rp 100.000 + Min. Order Rp 300.000)
            ['area_id' => $meeting->id, 'nama_meja' => 'Meeting Room (15 Orang)',   'kapasitas' => 15, 'harga_booking' => 100000, 'minimal_order' => 300000, 'stok' => 1],
        ];

        foreach ($mejaUtama as $data) {
            Meja::create($data);
        }

        // Tambah 7 data acak dari Factory agar total 15 data meja
        Meja::factory()->count(7)->create();
    }
}