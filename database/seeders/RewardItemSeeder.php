<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RewardItem;

class RewardItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rewardItems = [
            [
                'name' => 'Coffee Shop Voucher',
                'description' => '$5 voucher for any coffee shop on campus. Perfect for your morning caffeine fix!',
                'pointcost' => 50,
                'imageUrl' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=400&h=300&fit=crop'
            ],
            [
                'name' => 'University Bookstore Gift Card',
                'description' => '$10 gift card for the university bookstore. Great for textbooks and supplies!',
                'pointcost' => 100,
                'imageUrl' => 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=400&h=300&fit=crop'
            ],
            [
                'name' => 'Campus Parking Pass',
                'description' => 'One-day premium parking pass for the main campus lot.',
                'pointcost' => 75,
                'imageUrl' => 'https://images.unsplash.com/photo-1506521781263-d8422e82f27a?w=400&h=300&fit=crop'
            ],
            [
                'name' => 'Student Cafeteria Meal',
                'description' => 'Free lunch voucher for any meal at the student cafeteria.',
                'pointcost' => 80,
                'imageUrl' => 'https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?w=400&h=300&fit=crop'
            ],
            [
                'name' => 'Library Print Credits',
                'description' => '$15 worth of printing credits for the university library.',
                'pointcost' => 60,
                'imageUrl' => 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=400&h=300&fit=crop'
            ],
            [
                'name' => 'Campus Gym Day Pass',
                'description' => 'One-day access pass to the campus fitness center and gym facilities.',
                'pointcost' => 40,
                'imageUrl' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=400&h=300&fit=crop'
            ],
            [
                'name' => 'University Merchandise Bundle',
                'description' => 'University branded t-shirt, water bottle, and stickers pack.',
                'pointcost' => 150,
                'imageUrl' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=400&h=300&fit=crop'
            ],
            [
                'name' => 'Campus Event Ticket',
                'description' => 'Free admission ticket to select campus events and activities.',
                'pointcost' => 90,
                'imageUrl' => 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=400&h=300&fit=crop'
            ],
            [
                'name' => 'Study Room Reservation',
                'description' => 'Priority booking for a private study room in the library for 4 hours.',
                'pointcost' => 35,
                'imageUrl' => 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=400&h=300&fit=crop'
            ],
            [
                'name' => 'Campus Tour Guide Experience',
                'description' => 'Behind-the-scenes campus tour including restricted areas, perfect for photography!',
                'pointcost' => 200,
                'imageUrl' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=400&h=300&fit=crop'
            ]
        ];

        foreach ($rewardItems as $item) {
            RewardItem::create($item);
        }
    }
}