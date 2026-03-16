<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Claim;
use Carbon\Carbon;

class ClaimSeeder extends Seeder {

    public function run(): void {

        Claim::create([
            'item_id' => 1,
            'claimer_id' => 2,
            'claim_message' => 'I believe this item belongs to me. It was lost near the campus.',
            'evidence_description' => 'Photo of similar item for evidence.',
            'evidence_images' => ['evidence1.jpg', 'evidence2.jpg'], // ARRAY - works with casts
            'status' => 'pending',
            'expires_at' => Carbon::now()->addDays(7),
        ]);
    }
}
