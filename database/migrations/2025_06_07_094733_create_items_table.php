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
        Schema::create('items', function (Blueprint $table) {
            $table->id('itemID'); // Auto-increment primary key
            $table->unsignedBigInteger('userID'); // FK to users table
            $table->string('category', 20); // Item category
            $table->string('color', 30)->nullable(); // Color of the item
            $table->string('size', 30)->nullable(); // Size of the item
            $table->string('description', 100); // Item description
            $table->string('location', 50); // Where item was found or lost
            $table->longText('imageUrl')->nullable();
            $table->date('date'); // Submission date
            $table->enum('itemType', ['lost', 'found','claimed']); // Defines item type
            $table->timestamps(); // created_at, updated_at

            // Foreign key constraints
            $table->foreign('userID')->references('userID')->on('users')->onDelete('cascade');
            
            // Indexes for better query performance
            $table->index(['itemType']);
            $table->index(['category']);
            $table->index(['location']);
            $table->index(['date']);
            $table->index(['userID']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};