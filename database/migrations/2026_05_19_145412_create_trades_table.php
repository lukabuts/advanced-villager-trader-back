<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('trades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('villager_id')->constrained()->onDelete('cascade');
            $table->string('trade_key', 80);
            $table->enum('trade_type', ['buy', 'sell']);
            $table->unsignedTinyInteger('trade_cost');
            $table->unsignedTinyInteger('trade_quantity');
            $table->unsignedTinyInteger('enchantment_level')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trades');
    }
};
