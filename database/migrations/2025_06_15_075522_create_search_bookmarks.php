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
        Schema::create('search_bookmarks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // Changed to match your userID
            $table->string('name'); // User-defined bookmark name
            $table->text('search_params'); // JSON of search parameters
            $table->integer('scroll_position')->default(0);
            $table->integer('page')->default(1);
            $table->timestamps();
            
            // Explicit foreign key reference to your custom userID column
            $table->foreign('user_id')->references('userID')->on('users')->onDelete('cascade');
            $table->index(['user_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('search_bookmarks');
    }
};