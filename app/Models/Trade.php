<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['villager_id', 'trade_key', 'trade_type', 'trade_cost'])]

class Trade extends Model
{
    public function villager()
    {
        return $this->belongsTo(Villager::class);
    }
}
