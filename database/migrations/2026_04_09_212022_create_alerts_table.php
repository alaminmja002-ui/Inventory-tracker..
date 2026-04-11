<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alerts', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('software_inventory_id')
                ->constrained('software_inventories')
                ->onDelete('cascade');
            
            $table->integer('days_before');
            $table->enum('status', ['pending', 'sent', 'dismissed'])
                ->default('pending');
            $table->timestamp('sent_at')->nullable();
            $table->string('sent_to')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alerts');
    }
};