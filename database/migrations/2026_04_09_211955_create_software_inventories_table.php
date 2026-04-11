<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('software_inventories', function (Blueprint $table) {
            $table->id();
            
            // Foreign keys - these tables MUST exist first
            $table->foreignId('software_id')
                ->constrained('software')
                ->onDelete('cascade');
            
            $table->foreignId('vendor_id')
                ->constrained('vendors')
                ->onDelete('cascade');
            
            $table->foreignId('location_id')
                ->constrained('locations')
                ->onDelete('cascade');
            
            // Software details
            $table->integer('quantity')->default(1);
            $table->decimal('unit_cost', 15, 2)->nullable();
            $table->decimal('total_cost', 15, 2)->nullable();
            $table->string('currency')->default('NGN');
            
            // Dates and keys
            $table->date('renewal_date');
            $table->date('purchase_date')->nullable();
            $table->string('license_key')->nullable();
            $table->text('remark')->nullable();
            
            // Status tracking
            $table->enum('status', ['active', 'expiring_soon', 'expired', 'archived'])
                ->default('active');
            $table->integer('days_remaining')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('software_inventories');
    }
};