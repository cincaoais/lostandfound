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
         Schema::create('chatbots', function (Blueprint $table) {
            $table->id('chatID'); // Auto-incrementing BIGINT primary key
            $table->unsignedBigInteger('userID'); // Foreign key to users table
            $table->string('message', 100); // Chat message content
            $table->date('timestamp'); // Date of message
            $table->string('sessionId', 100); // Group messages by session
            $table->timestamps(); // created_at and updated_at

            // Foreign key constraint
            $table->foreign('userID')->references('userID')->on('users')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chatbots');
    }
};