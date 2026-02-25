<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('userID')->nullable();
            $table->text('comment')->nullable();
            $table->datetime('timestamp')->nullable();
            $table->unsignedBigInteger('adminID')->nullable();
            $table->string('action', 100)->nullable();
            $table->unsignedBigInteger('statusID')->nullable();
            $table->unsignedBigInteger('clientID')->nullable();
            $table->timestamps();
            $table->unsignedBigInteger('itemID')->nullable();
            $table->foreign('itemID')->references('itemID')->on('items')->onDelete('set null');
            $table->foreign('userID')->references('userID')->on('users')->onDelete('set null');
            $table->foreign('adminID')->references('adminID')->on('admins')->onDelete('set null');
            $table->foreign('statusID')->references('id')->on('statuses')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('audit_logs');
        
        Schema::table('audit_logs', function (Blueprint $table) {
            $table->dropForeign(['itemID']);
            $table->dropColumn('itemID');
        });
    }
};
