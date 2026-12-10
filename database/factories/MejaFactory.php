<?php

namespace Database\Factories;

use App\Models\Area;
use Illuminate\Database\Eloquent\Factories\Factory;

class MejaFactory extends Factory
{
    public function definition(): array
    {
        $area = Area::whereIn('nama_area', ['Indoor', 'Outdoor (Smoking Area)'])
            ->inRandomOrder()
            ->first();

        $kapasitas = fake()->randomElement([2, 4, 6]);

        return [
            'area_id'       => $area->id,
            'nama_meja'     => $area->nama_area === 'Indoor'
                ? "Indoor - {$kapasitas} Orang (Spot " . fake()->unique()->bothify('?#') . ")"
                : "Smoking Area - {$kapasitas} Orang (Spot " . fake()->unique()->bothify('?#') . ")",
            'kapasitas'     => $kapasitas,
            'harga_booking' => 0,
            'minimal_order' => 0,
            'stok'          => fake()->numberBetween(1, 5),
            'foto'          => null,
        ];
    }
}