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
        Schema::create('item_links', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('lost_item_id');
            $table->unsignedBigInteger('found_item_id');
            $table->unsignedBigInteger('linked_by')->nullable(); // Admin who linked them
            $table->text('linking_reason')->nullable();
            $table->enum('status', ['pending', 'confirmed', 'rejected'])->default('confirmed');
            $table->timestamps();
            
            // Foreign keys
            $table->foreign('lost_item_id')->references('itemID')->on('items')->onDelete('cascade');
            $table->foreign('found_item_id')->references('itemID')->on('items')->onDelete('cascade');
            $table->foreign('linked_by')->references('adminID')->on('admins')->onDelete('set null');
            
            // Unique constraint to prevent duplicate links
            $table->unique(['lost_item_id', 'found_item_id']);
            
            // Indexes
            $table->index(['lost_item_id', 'status']);
            $table->index(['found_item_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_links');
    }
};