<?php

use App\Constants\Limits;
use App\Enums\VillagerProfession;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('villagers', function (Blueprint $table) {
            $table->id();
            $table->foreignUlid('world_id')->constrained()->onDelete('cascade');
            $table->string('name', Limits::VILLAGER_NAME_MAX);
            $table->enum('profession', array_column(VillagerProfession::cases(), 'value'));
            $table->string('notes', Limits::VILLAGER_NOTES_MAX)->nullable();
            $table->boolean('is_cured')->default(false);
            $table->boolean('is_dead')->default(false);
            $table->date('killed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('villagers');
    }
};
