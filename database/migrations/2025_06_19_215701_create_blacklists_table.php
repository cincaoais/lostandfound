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
        Schema::create('blacklist', function (Blueprint $table) {
            $table->id('blacklistID');
            $table->unsignedBigInteger('userID');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->enum('blacklist_type', ['complaint_abuse', 'false_claims', 'harassment', 'fraud', 'system_abuse'])->default('complaint_abuse');
            $table->text('reason');
            $table->string('evidence_url')->nullable();
            $table->unsignedBigInteger('created_by'); // Admin who added to blacklist
            $table->enum('status', ['active', 'inactive', 'appealed'])->default('active');
            $table->date('expiry_date')->nullable();
            $table->datetime('appeal_date')->nullable();
            $table->text('appeal_reason')->nullable();
            $table->timestamps();

            // Indexes for performance
            $table->index(['userID', 'status']);
            $table->index(['email', 'status']);
            $table->index(['phone', 'status']);
            $table->index('status');

            // Foreign keys
            $table->foreign('userID')->references('userID')->on('users')->onDelete('cascade');
            $table->foreign('created_by')->references('adminID')->on('admins')->onDelete('cascade');
        });

        // Add blacklist tracking to complaints table
        Schema::table('complaints', function (Blueprint $table) {
            $table->boolean('blacklist_checked')->default(false)->after('resolved_by');
            $table->enum('blacklist_status', ['clean', 'flagged', 'blocked'])->default('clean')->after('blacklist_checked');
            $table->unsignedBigInteger('blacklist_entry_id')->nullable()->after('blacklist_status');
            
            $table->foreign('blacklist_entry_id')->references('blacklistID')->on('blacklist')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            $table->dropForeign(['blacklist_entry_id']);
            $table->dropColumn(['blacklist_checked', 'blacklist_status', 'blacklist_entry_id']);
        });
        
        Schema::dropIfExists('blacklist');
    }
};