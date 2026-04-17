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
        Schema::table('software_inventories', function (Blueprint $table) {
            // Add location if it doesn't exist
            if (!Schema::hasColumn('software_inventories', 'location')) {
                $table->string('location')->nullable()->after('vendor');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('software_inventories', function (Blueprint $table) {
            $table->dropColumn('location');
        });
    }
};