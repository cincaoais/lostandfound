<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('items', function (Blueprint $table) {
            $table->unsignedBigInteger('status_id')->nullable()->after('itemType');
            $table->index('status_id');
            
            // Add foreign key constraint if you want
            // $table->foreign('status_id')->references('id')->on('statuses')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn('status_id');
        });
    }
};
