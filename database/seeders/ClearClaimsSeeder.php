<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClearClaimsSeeder extends Seeder
{
    public function run(): void
    {
        
        //DB::table('admins')->delete();
        DB::table('claims')->truncate(); // This deletes all records and resets auto-increment
    }
}
