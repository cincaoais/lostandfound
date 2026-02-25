<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Item;
use App\Models\User;
use Faker\Factory as Faker;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();
        
        // Get all user IDs (assuming you have users in your database)
        $userIds = User::pluck('userID')->toArray();
        
        // If no users exist, create some sample users first
        if (empty($userIds)) {
            $userIds = [1]; // Assume user ID 1 exists
        }

        $categories = ['Water Bottle', 'Phone', 'Keys', 'Wallet', 'Bag', 'Book', 'Laptop', 'Headphones', 'Watch', 'Glasses'];
        $colors = ['Blue', 'Red', 'Black', 'White', 'Green', 'Pink', 'Purple', 'Yellow', 'Orange', 'Gray'];
        $sizes = ['Small', 'Medium', 'Large', '1 Liter', '500ml', 'A4', 'Pocket Size'];
        $locations = ['Block A', 'Block B', 'Block C', 'Block D', 'Block E', 'Block F', 'Block G', 'Block H', 'Block I', 'Block J', 'Block K', 'Library', 'Cafeteria', 'Parking Lot', 'Gymnasium'];
        
        $items = [
            [
                'category' => 'Water Bottle',
                'color' => 'Blue',
                'size' => '1 Liter',
                'description' => 'Blue water bottle with TAR UMT logo',
                'location' => 'Block K',
                'itemType' => 'found'
            ],
            [
                'category' => 'Phone',
                'color' => 'Black',
                'size' => 'Medium',
                'description' => 'Black iPhone with cracked screen',
                'location' => 'Library',
                'itemType' => 'lost'
            ],
            [
                'category' => 'Keys',
                'color' => 'Silver',
                'size' => 'Small',
                'description' => 'Car keys with Honda keychain',
                'location' => 'Parking Lot',
                'itemType' => 'found'
            ],
            [
                'category' => 'Wallet',
                'color' => 'Brown',
                'size' => 'Small',
                'description' => 'Brown leather wallet',
                'location' => 'Cafeteria',
                'itemType' => 'lost'
            ],
            [
                'category' => 'Bag',
                'color' => 'Black',
                'size' => 'Large',
                'description' => 'Black backpack with laptop compartment',
                'location' => 'Block A',
                'itemType' => 'found'
            ]
        ];
        
        // Create specific items first
        foreach ($items as $item) {
            Item::create([
                'userID' => $faker->randomElement($userIds),
                'category' => $item['category'],
                'color' => $item['color'],
                'size' => $item['size'],
                'description' => $item['description'],
                'location' => $item['location'],
                'date' => $faker->dateTimeBetween('-30 days', 'now')->format('Y-m-d'),
                'itemType' => $item['itemType'],
                'imageUrl' => null, // You can add sample image URLs if needed
            ]);
        }

        // Create additional random items
        for ($i = 0; $i < 45; $i++) {
            $category = $faker->randomElement($categories);
            $color = $faker->randomElement($colors);
            $size = $faker->randomElement($sizes);
            
            Item::create([
                'userID' => $faker->randomElement($userIds),
                'category' => $category,
                'color' => $color,
                'size' => $size,
                'description' => $faker->sentence(4) . ' ' . strtolower($category),
                'location' => $faker->randomElement($locations),
                'date' => $faker->dateTimeBetween('-60 days', 'now')->format('Y-m-d'),
                'itemType' => $faker->randomElement(['lost', 'found']),
                'imageUrl' => null,
            ]);
        }
    }
}