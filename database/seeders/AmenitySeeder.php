<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AmenitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $amenities = [
            'Wi-Fi',
            'Parking',
            'Swimming Pool',
            'Air Conditioning',
            'Kitchen',
            'Breakfast',
            'Pet Friendly',
            'Gym',
            'Spa',
            'Beach Access',
            'Mountain View',
            'City View',
        ];

        foreach ($amenities as $amenity) {
            \App\Models\Amenity::create([
                'name' => $amenity,
            ]);
        }
    }
}
