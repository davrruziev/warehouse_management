<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $units = [
            [
                'name' => 'Dona',
                'symbol' => 'dona',
                'is_active' => true,
            ],
            [
                'name' => 'Metr',
                'symbol' => 'm',
                'is_active' => true,
            ],
            [
                'name' => 'Kilogramm',
                'symbol' => 'kg',
                'is_active' => true,
            ],
            [
                'name' => 'Litr',
                'symbol' => 'l',
                'is_active' => true,
            ],
            [
                'name' => 'Rulon',
                'symbol' => 'rulon',
                'is_active' => true,
            ],
            [
                'name' => 'Quti',
                'symbol' => 'quti',
                'is_active' => true,
            ],
        ];

        foreach ($units as $unit) {
            Unit::query()->updateOrCreate(
                ['name' => $unit['name']],
                $unit
            );
        }
    }
}
