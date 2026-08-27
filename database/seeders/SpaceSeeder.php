<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Space;

class SpaceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Space::create([
            'name' => 'Premium Meeting Room A',
            'type' => 'meeting_room',
            'price_per_hour' => 25.00,
            'capacity' => 10,
            'is_available' => true,
        ]);

        Space::create([
            'name' => 'Quiet Private Desk 4',
            'type' => 'private_desk',
            'price_per_hour' => 12.50,
            'capacity' => 1,
            'is_available' => true,
        ]);

        Space::create([
            'name' => 'Open Space Hot Desk',
            'type' => 'hot_desk',
            'price_per_hour' => 5.00,
            'capacity' => 30,
            'is_available' => true,
        ]);
    }
}
