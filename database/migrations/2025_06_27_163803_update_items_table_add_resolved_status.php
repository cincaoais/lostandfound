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

        // Change enum to string
        $table->string('itemType')->change();

        $table->unsignedBigInteger('linked_item_id')->nullable();
        $table->timestamp('resolved_at')->nullable();
        $table->text('resolution_notes')->nullable();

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