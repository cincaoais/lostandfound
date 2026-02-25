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
        Schema::create('complaints', function (Blueprint $table) {
            $table->id('complaintID'); // Auto-incrementing primary key
            $table->unsignedBigInteger('userID'); // Foreign key to users table
            $table->string('subject', 100); // Subject of the complaint
            $table->text('description'); // Changed from string(100) to text for 500 chars
            $table->string('reason')->nullable(); // Add reason field
            $table->datetime('dateSubmit'); // Remove ->change(), this is for new table
            $table->enum('status', ['pending', 'in_progress', 'resolved', 'closed'])->default('pending');
            $table->text('admin_response')->nullable();
            $table->datetime('resolved_at')->nullable();
            $table->unsignedBigInteger('resolved_by')->nullable();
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
        Schema::dropIfExists('complaints');
    }
};