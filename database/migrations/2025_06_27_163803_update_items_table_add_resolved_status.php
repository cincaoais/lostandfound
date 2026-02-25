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
        Schema::table('items', function (Blueprint $table) {
            // Modify the enum to include 'resolved'
            $table->enum('itemType', ['lost', 'found', 'claimed', 'resolved'])->change();
            
            // Add fields to track resolution
            $table->unsignedBigInteger('linked_item_id')->nullable()->after('itemType');
            $table->timestamp('resolved_at')->nullable()->after('linked_item_id');
            $table->text('resolution_notes')->nullable()->after('resolved_at');
            
            // Add index
            $table->index('linked_item_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            // Revert the enum back
            $table->enum('itemType', ['lost', 'found', 'claimed'])->change();
            $table->dropColumn(['linked_item_id', 'resolved_at', 'resolution_notes']);
        });
    }
};