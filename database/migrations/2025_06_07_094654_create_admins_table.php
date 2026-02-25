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
        Schema::create('admins', function (Blueprint $table) {
            $table->id('adminID');
            $table->string('adminName', 100);
            $table->string('adminEmail', 50)->unique();
            $table->string('adminPhoneNumber', 20)->nullable();
            $table->string('adminPassword');
            $table->string('role', 50)->default('admin');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};
