<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Status;
use App\Models\User;
use App\Models\Item;
use Faker\Factory as Faker;
use Illuminate\Support\Facades\DB;
class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = [
            [
                'name' => ' ',
                'description' => 'Item has been reported as lost by the owner',
                'color' => 'red',
                'status' => 'lost',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                 'name' => ' ',
                'description' => 'Item has been found and reported by a finder',
                'color' => 'blue',
                'status' => 'found',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                 'name' => ' ',
                'description' => 'Item has been successfully claimed and returned to owner',
                'color' => 'green',
                'status' => 'claimed',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Clear existing statuses
        DB::table('statuses')->delete();
        
        // Insert new statuses
        DB::table('statuses')->insert($statuses);
        
        $this->command->info('Status records created successfully!');
        $this->command->table(
            ['ID', 'Status', 'Description', 'Color'],
            collect($statuses)->map(function ($status, $index) {
                return [
                    $index + 1,
                    $status['status'],
                    $status['description'],
                    $status['color']
                ];
            })->toArray()
        );
    }
}