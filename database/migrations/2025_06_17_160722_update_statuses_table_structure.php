<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up()
    {
        // First, check if we need to modify the statuses table
        Schema::table('statuses', function (Blueprint $table) {
            // Add name column if it doesn't exist
            if (!Schema::hasColumn('statuses', 'name')) {
                $table->string('name', 50)->after('id');
            }
            
            // Add description column
            if (!Schema::hasColumn('statuses', 'description')) {
                $table->text('description')->nullable()->after('name');
            }
            
            // Add color for UI display
            if (!Schema::hasColumn('statuses', 'color')) {
                $table->string('color', 20)->default('gray')->after('description');
            }
            
            // Make the old status column nullable since we're changing structure
            $table->string('status', 50)->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('statuses', function (Blueprint $table) {
            $table->dropColumn(['name', 'description', 'color']);
        });
    }
};
