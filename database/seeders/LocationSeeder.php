<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $rows = [
            'A',
            'B',
            'C',
            'D',
            'E',
            'F',
            'G',
            'H',
        ];

        foreach ($rows as $row) {
            for ($column = 1; $column <= 11; $column++) {
                $formattedColumn = str_pad(
                    (string) $column,
                    2,
                    '0',
                    STR_PAD_LEFT
                );

                $code = $row . '-' . $formattedColumn;

                Location::updateOrCreate(
                    [
                        'code' => $code,
                    ],
                    [
                        'name' => 'Shelf ' . $code,
                        'row' => $row,
                        'column' => $column,
                        'description' => null,
                        'is_active' => true,
                    ]
                );
            }
        }


    }
}
