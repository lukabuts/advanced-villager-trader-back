<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class World extends Model
{
    use HasUlids;
    
    protected function casts(): array
    {
        return [
            'is_multiplayer' => 'boolean',
        ];
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function members()
    {
        return $this->belongsToMany(User::class, 'world_members')
                    ->withPivot('role', 'created_at', 'updated_at')
                    ->withTimestamps();
    }

    public function villagers()
    {
        return $this->hasMany(Villager::class);
    }
}
