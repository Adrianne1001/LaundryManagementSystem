<?php

namespace Database\Seeders;

use App\Models\Equipment;
use Illuminate\Database\Seeder;

class EquipmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $equipment = [
            [
                'name' => 'Washing Machine 1',
                'description' => 'Industrial washing machine capacity 50kg',
                'img_url' => null,
            ],
            [
                'name' => 'Washing Machine 2',
                'description' => 'Industrial washing machine capacity 50kg',
                'img_url' => null,
            ],
            [
                'name' => 'Washing Machine 3',
                'description' => 'Industrial washing machine capacity 50kg',
                'img_url' => null,
            ],
            [
                'name' => 'Dryer 1',
                'description' => 'Industrial dryer capacity 80kg',
                'img_url' => null,
            ],
            [
                'name' => 'Dryer 2',
                'description' => 'Industrial dryer capacity 80kg',
                'img_url' => null,
            ],
            [
                'name' => 'Iron Press',
                'description' => 'Commercial iron press for shirts',
                'img_url' => null,
            ],
            [
                'name' => 'Steamer',
                'description' => 'Industrial garment steamer',
                'img_url' => null,
            ],
            [
                'name' => 'Folding Table',
                'description' => 'Large folding table for clothing',
                'img_url' => null,
            ],
        ];

        foreach ($equipment as $item) {
            Equipment::create($item);
        }
    }
}
