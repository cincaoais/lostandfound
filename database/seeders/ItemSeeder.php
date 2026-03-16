<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Item;
use App\Models\User;
use Carbon\Carbon;

class ItemSeeder extends Seeder
{
    /**
     * Seed sample lost & found items for testing claims.
     *
     * The items are designed so different users own lost vs found items,
     * making it easy to log in as one user and claim another user's item.
     *
     * Users (from UserSeeder):
     *   John  (john@example.com)  — posts lost items (he lost stuff)
     *   Jane  (jane@example.com)  — posts found items (she found stuff)
     *   Ahmad (ahmad@example.com) — posts both lost & found
     *   Siti  (siti@example.com)  — posts both lost & found
     */
    public function run(): void
    {
        $john  = User::where('userEmail', 'john@example.com')->first();
        $jane  = User::where('userEmail', 'jane@example.com')->first();
        $ahmad = User::where('userEmail', 'ahmad@example.com')->first();
        $siti  = User::where('userEmail', 'siti@example.com')->first();

        if (!$john || !$jane || !$ahmad || !$siti) {
            $this->command->warn('Users not found — run UserSeeder first.');
            return;
        }

        $now = Carbon::now();

        $items = [
            // ============================================================
            // JOHN's LOST items — Jane/Ahmad/Siti can claim these
            // ============================================================
            [
                'userID'      => $john->userID,
                'category'    => 'Wallet',
                'color'       => 'Brown',
                'size'        => 'Small',
                'description' => 'Brown leather wallet with IC and bank cards inside',
                'location'    => 'Library',
                'date'        => $now->copy()->subDays(2)->format('Y-m-d'),
                'itemType'    => 'lost',
            ],
            [
                'userID'      => $john->userID,
                'category'    => 'Phone',
                'color'       => 'Black',
                'size'        => 'Medium',
                'description' => 'Black iPhone 15 with blue silicone case',
                'location'    => 'Cafeteria',
                'date'        => $now->copy()->subDays(1)->format('Y-m-d'),
                'itemType'    => 'lost',
            ],
            [
                'userID'      => $john->userID,
                'category'    => 'Keys',
                'color'       => 'Silver',
                'size'        => 'Small',
                'description' => 'Honda car key with red keychain and dorm key',
                'location'    => 'Parking Lot',
                'date'        => $now->copy()->subDays(5)->format('Y-m-d'),
                'itemType'    => 'lost',
            ],

            // ============================================================
            // JANE's FOUND items — John/Ahmad/Siti can claim these
            // ============================================================
            [
                'userID'      => $jane->userID,
                'category'    => 'Wallet',
                'color'       => 'Black',
                'size'        => 'Small',
                'description' => 'Black wallet found near Block A entrance',
                'location'    => 'Block A',
                'date'        => $now->copy()->subDays(1)->format('Y-m-d'),
                'itemType'    => 'found',
            ],
            [
                'userID'      => $jane->userID,
                'category'    => 'Phone',
                'color'       => 'White',
                'size'        => 'Medium',
                'description' => 'White Samsung Galaxy found on cafeteria table',
                'location'    => 'Cafeteria',
                'date'        => $now->copy()->subDays(3)->format('Y-m-d'),
                'itemType'    => 'found',
            ],
            [
                'userID'      => $jane->userID,
                'category'    => 'Laptop',
                'color'       => 'Gray',
                'size'        => 'Large',
                'description' => 'Gray HP laptop left in lecture hall seat',
                'location'    => 'Block D',
                'date'        => $now->copy()->subDays(2)->format('Y-m-d'),
                'itemType'    => 'found',
            ],
            [
                'userID'      => $jane->userID,
                'category'    => 'Water Bottle',
                'color'       => 'Blue',
                'size'        => '1 Liter',
                'description' => 'Blue Hydro Flask with campus sticker',
                'location'    => 'Gymnasium',
                'date'        => $now->copy()->subDays(4)->format('Y-m-d'),
                'itemType'    => 'found',
            ],

            // ============================================================
            // AHMAD's items — mix of lost & found
            // ============================================================
            [
                'userID'      => $ahmad->userID,
                'category'    => 'Headphones',
                'color'       => 'Black',
                'size'        => 'Medium',
                'description' => 'Sony WH-1000XM5 wireless headphones in case',
                'location'    => 'Library',
                'date'        => $now->copy()->subDays(3)->format('Y-m-d'),
                'itemType'    => 'lost',
            ],
            [
                'userID'      => $ahmad->userID,
                'category'    => 'Bag',
                'color'       => 'Blue',
                'size'        => 'Large',
                'description' => 'Blue Adidas backpack with laptop inside',
                'location'    => 'Block B',
                'date'        => $now->copy()->subDays(6)->format('Y-m-d'),
                'itemType'    => 'lost',
            ],
            [
                'userID'      => $ahmad->userID,
                'category'    => 'Keys',
                'color'       => 'Gold',
                'size'        => 'Small',
                'description' => 'Set of 3 keys found on bench near parking',
                'location'    => 'Parking Lot',
                'date'        => $now->copy()->subDays(1)->format('Y-m-d'),
                'itemType'    => 'found',
            ],
            [
                'userID'      => $ahmad->userID,
                'category'    => 'Watch',
                'color'       => 'Silver',
                'size'        => 'Small',
                'description' => 'Casio silver watch found in washroom',
                'location'    => 'Block C',
                'date'        => $now->copy()->subDays(2)->format('Y-m-d'),
                'itemType'    => 'found',
            ],

            // ============================================================
            // SITI's items — mix of lost & found
            // ============================================================
            [
                'userID'      => $siti->userID,
                'category'    => 'Glasses',
                'color'       => 'Black',
                'size'        => 'Small',
                'description' => 'Black frame prescription glasses with case',
                'location'    => 'Block E',
                'date'        => $now->copy()->subDays(4)->format('Y-m-d'),
                'itemType'    => 'lost',
            ],
            [
                'userID'      => $siti->userID,
                'category'    => 'Book',
                'color'       => 'White',
                'size'        => 'A4',
                'description' => 'Data Structures textbook with name on cover',
                'location'    => 'Library',
                'date'        => $now->copy()->subDays(7)->format('Y-m-d'),
                'itemType'    => 'lost',
            ],
            [
                'userID'      => $siti->userID,
                'category'    => 'Phone',
                'color'       => 'Pink',
                'size'        => 'Medium',
                'description' => 'Pink iPhone 14 with butterfly case found on bench',
                'location'    => 'Block A',
                'date'        => $now->copy()->subDays(1)->format('Y-m-d'),
                'itemType'    => 'found',
            ],
            [
                'userID'      => $siti->userID,
                'category'    => 'Wallet',
                'color'       => 'Red',
                'size'        => 'Small',
                'description' => 'Red wallet with student ID card inside',
                'location'    => 'Cafeteria',
                'date'        => $now->copy()->subDays(2)->format('Y-m-d'),
                'itemType'    => 'found',
            ],
            [
                'userID'      => $siti->userID,
                'category'    => 'Bag',
                'color'       => 'Black',
                'size'        => 'Medium',
                'description' => 'Black sling bag left at gymnasium entrance',
                'location'    => 'Gymnasium',
                'date'        => $now->copy()->subDays(3)->format('Y-m-d'),
                'itemType'    => 'found',
            ],
        ];

        foreach ($items as $item) {
            Item::create(array_merge($item, [
                'imageUrl' => null,
            ]));
        }

        $this->command->info('Created ' . count($items) . ' sample items for claim testing.');
        $this->command->newLine();
        $this->command->info('Test scenarios:');
        $this->command->info('  Login as John  → claim Jane/Ahmad/Siti\'s FOUND items');
        $this->command->info('  Login as Jane  → claim John/Ahmad/Siti\'s LOST items');
        $this->command->info('  Login as Ahmad → claim any other user\'s items');
        $this->command->info('  Login as Siti  → claim any other user\'s items');
    }
}
