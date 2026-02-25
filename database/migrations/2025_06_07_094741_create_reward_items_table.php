<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
    {
        Schema::create('reward_items', function (Blueprint $table) {
            $table->id('rewarditemID'); // rewardItemId (auto-increment PK)
            $table->string('name', 100); // reward item name
            $table->string('description', 100); // reward item description
            $table->integer('pointcost'); // point cost of reward item
            $table->string('imageUrl', 500); // link URL of reward item's image
            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reward_items');
    }
};