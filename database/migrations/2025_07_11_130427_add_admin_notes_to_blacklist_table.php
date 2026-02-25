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
        Schema::table('blacklist', function (Blueprint $table) {
            if (!Schema::hasColumn('blacklist', 'admin_notes')) {
                $table->text('admin_notes')->nullable()->after('appeal_reason');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('blacklist', function (Blueprint $table) {
            if (Schema::hasColumn('blacklist', 'admin_notes')) {
                $table->dropColumn('admin_notes');
            }
        });
    }
};