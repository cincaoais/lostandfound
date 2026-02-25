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
        Schema::create('feedback', function (Blueprint $table) {
             $table->id('feedbackID'); // Auto-incrementing primary key
            $table->unsignedBigInteger('userID'); // Foreign key to users table
            $table->string('comment', 100); // Feedback comment
            $table->date('timestamp'); // Date of feedback
            $table->timestamps(); // Laravel's created_at and updated_at

            // Foreign key constraint
            $table->foreign('userID')->references('userID')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feedback');
    }
};
