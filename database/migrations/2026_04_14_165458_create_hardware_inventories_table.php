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
        Schema::create('hardware_inventories', function (Blueprint $table) {
            $table->id();
            
            // Basic Info
            $table->string('hardware')->nullable(); // e.g., "IBM Server XM3650 M4"
            $table->string('infra')->nullable(); // e.g., "App/DC server"
            $table->string('serial_number')->nullable();
            $table->string('model')->nullable();
            
            // Stock Info
            $table->integer('quantity')->default(0);
            $table->integer('available_in_stock')->default(0);
            
            // Warranty & Support
            $table->date('warranty_upto')->nullable();
            $table->date('support_amc_valid_upto')->nullable();
            
            // Location & Vendor
            $table->string('location')->nullable(); // e.g., "Dutse"
            $table->string('oem')->nullable(); // e.g., "IBM"
            $table->string('vendor')->nullable();
            
            // Cost Information
            $table->decimal('product_cost', 12, 2)->nullable();
            $table->decimal('amc_support_cost', 12, 2)->nullable();
            $table->string('cost_paid_status')->nullable(); // "Paid" or "Not Paid"
            
            // Operational Info
            $table->string('function_area_project')->nullable(); // e.g., "CERPAC"
            $table->string('business_owner')->nullable(); // e.g., "NIS"
            $table->string('tech_owner')->nullable(); // e.g., "CTTL"
            $table->string('users')->nullable();
            $table->boolean('operational')->default(true); // Y/N
            $table->string('uses')->nullable(); // e.g., "SERVER"
            
            // Life Span
            $table->date('life_span')->nullable(); // e.g., "30/01/2025"
            $table->string('comments')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hardware_inventories');
    }
};