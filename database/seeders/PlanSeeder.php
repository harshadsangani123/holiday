<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $amenities = \App\Models\Amenity::all();

        $plans = [
            [
                'title' => 'Sunset Beach Paradise',
                'description' => 'Enjoy a relaxing stay at our beautiful beachfront property with stunning sunset views.',
                'price' => 299.99,
                'duration' => '3 days',
                'max_people' => 4,
                'location' => 'Miami Beach, FL',
                'amenities' => [0, 1, 2, 3, 5, 9], // Wi-Fi, Parking, Pool, AC, Breakfast, Beach Access
            ],
            [
                'title' => 'Mountain Retreat Cabin',
                'description' => 'Escape to the mountains in this cozy cabin with breathtaking mountain views.',
                'price' => 199.99,
                'duration' => '2 days',
                'max_people' => 6,
                'location' => 'Aspen, CO',
                'amenities' => [0, 1, 3, 4, 10], // Wi-Fi, Parking, AC, Kitchen, Mountain View
            ],
            [
                'title' => 'Urban City Loft',
                'description' => 'Modern loft in the heart of the city with amazing city views.',
                'price' => 349.99,
                'duration' => '4 days',
                'max_people' => 2,
                'location' => 'New York, NY',
                'amenities' => [0, 3, 4, 7, 11], // Wi-Fi, AC, Kitchen, Gym, City View
            ],
        ];

        foreach ($plans as $planData) {
            $amenityIds = $planData['amenities'];
            unset($planData['amenities']);

            $plan = \App\Models\Plan::create($planData);
            $plan->amenities()->attach($amenityIds);
        }
    }
}
