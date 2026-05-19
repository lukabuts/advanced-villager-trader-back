<?php

namespace App\Models;

use App\Enums\VillagerProfession;
use Illuminate\Database\Eloquent\Model;

class Villager extends Model
{
    protected $casts = [
        'profession' => VillagerProfession::class,
        'is_cured' => 'boolean',
        'is_dead' => 'boolean',
        'killed_at' => 'date',
    ];

    public function world()
    {
        return $this->belongsTo(World::class);
    }
}
