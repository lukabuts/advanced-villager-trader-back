<?php

use App\Constants\Limits;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('worlds', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('icon_url')->nullable();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name', Limits::WORLD_NAME_MAX);
            $table->boolean('is_multiplayer')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('worlds');
    }
};
