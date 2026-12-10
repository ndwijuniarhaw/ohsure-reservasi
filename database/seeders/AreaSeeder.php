<?php

namespace Database\Seeders;

use App\Models\Area;
use Illuminate\Database\Seeder;

class AreaSeeder extends Seeder
{
    public function run(): void
    {
        $daftarArea = [
            'Indoor',
            'Outdoor (Smoking Area)',
            'Meeting Room',
        ];

        foreach ($daftarArea as $nama) {
            Area::create(['nama_area' => $nama]);
        }
    }
}