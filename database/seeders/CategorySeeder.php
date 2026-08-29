<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Cables',
            'Chips',
            'Consumables',
            'Connectors',
            'Relays',
            'Resistors',
            'Inductors',
            'Transistors',
            'Diodes',
            'DC-DC Inverters',
            'Capacitors',
            'Switches',
            'Optical Modules',
            'Fuses',
            'Metal Modules',
            'LCD',
            'Oscillators',
            'LED',
            'Media Converters',
        ];

        foreach ($categories as $categoryName) {
            Category::query()->updateOrCreate(
                [
                    'name' => $categoryName,
                ],
                [
                    'description' => null,
                    'is_active' => true,
                ]
            );
        }
    }
}
