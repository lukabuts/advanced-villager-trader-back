<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class World extends Model
{
    use HasUlids;
    
    protected function casts(): array
    {
        return [
            'is_multiplayer' => 'boolean',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'world_members')
                    ->withPivot('role', 'created_at', 'updated_at')
                    ->withTimestamps();
    }

    public function villagers(): HasMany
    {
        return $this->hasMany(Villager::class);
    }
}
