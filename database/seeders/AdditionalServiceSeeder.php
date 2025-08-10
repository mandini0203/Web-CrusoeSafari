<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AdditionalService;

class AdditionalServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            // Transport
            ['name' => 'Hotel Pickup & Drop-off', 'description' => 'Convenient transportation from your hotel', 'price' => 2500, 'category' => 'transport'],
            ['name' => 'Airport Transfer', 'description' => 'Direct transfer from/to airport', 'price' => 4000, 'category' => 'transport'],
            
            // Food & Beverage
            ['name' => 'Traditional Sri Lankan Lunch', 'description' => 'Authentic local cuisine experience', 'price' => 1500, 'category' => 'food'],
            ['name' => 'Refreshment Package', 'description' => 'Water, snacks, and energy drinks', 'price' => 800, 'category' => 'food'],
            
            // Equipment
            ['name' => 'Professional Photography', 'description' => 'Professional photographer for your safari', 'price' => 5000, 'category' => 'equipment'],
            ['name' => 'Binoculars Rental', 'description' => 'High-quality binoculars for wildlife viewing', 'price' => 1000, 'category' => 'equipment'],
            
            // Experience
            ['name' => 'Bird Watching Guide', 'description' => 'Specialized guide for bird enthusiasts', 'price' => 3000, 'category' => 'experience'],
            ['name' => 'Night Safari Add-on', 'description' => 'Extended safari for nocturnal wildlife', 'price' => 6000, 'category' => 'experience'],
        ];

        foreach ($services as $service) {
            AdditionalService::create($service);
        }
    }
}