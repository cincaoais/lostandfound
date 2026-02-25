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

        
        Schema::create('users', function (Blueprint $table) {
            $table->id('userID'); // Changes from uuid('userId') to auto-increment 'id'
            $table->string('username', 50);
            $table->string('userEmail', 50)->unique();
            $table->string('userPhoneNumber', 12)->unique();
            $table->string('userGender', 10);
            $table->date('userDateOfBirth');
            $table->string('userPassword', 100);
            $table->char('role', 10)->default('User');
            $table->string('userStatus')->default('Active');
            $table->rememberToken();
            $table->string('securityQuestion1', 255);
            $table->string('securityQuestion2', 255);
            $table->string('securityAnswer1', 255);
            $table->string('securityAnswer2', 255);
            $table->integer('points')->default(0);
            $table->timestamps();
        
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};