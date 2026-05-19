<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['villager_id', 'trade_key', 'trade_type', 'trade_cost'])]

class Trade extends Model
{
    public function villager(): BelongsTo
    {
        return $this->belongsTo(Villager::class);
    }
}
