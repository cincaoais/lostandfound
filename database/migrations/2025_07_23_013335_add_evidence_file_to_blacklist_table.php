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
            if (!Schema::hasColumn('blacklist', 'evidence_file_path')) {
                $table->string('evidence_file_path')->nullable()->after('evidence_url');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('blacklist', function (Blueprint $table) {
            if (Schema::hasColumn('blacklist', 'evidence_file_path')) {
                $table->dropColumn('evidence_file_path');
            }
        });
    }
};