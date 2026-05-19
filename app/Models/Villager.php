<?php

namespace App\Models;

use App\Enums\VillagerProfession;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Villager extends Model
{
    protected $casts = [
        'profession' => VillagerProfession::class,
        'is_cured' => 'boolean',
        'is_dead' => 'boolean',
        'killed_at' => 'date',
    ];

    public function world(): BelongsTo
    {
        return $this->belongsTo(World::class);
    }

    public function trades(): HasMany
    {
        return $this->hasMany(Trade::class);
    }
}
