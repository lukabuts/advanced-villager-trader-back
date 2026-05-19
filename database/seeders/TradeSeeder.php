<?php

namespace Database\Seeders;

use App\Models\Trade;
use App\Models\Villager;
use Illuminate\Database\Seeder;

class TradeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $villager = Villager::where('name', 'Kay Craig')->first();

        $trades = [
            ['trade_key' => 'bread',      'trade_type' => 'buy', 'trade_cost' => 1,  'trade_quantity' => 6],
            ['trade_key' => 'pumpkin_pie','trade_type' => 'buy', 'trade_cost' => 8,  'trade_quantity' => 4],
            ['trade_key' => 'golden_carrot','trade_type'=>'buy', 'trade_cost' => 7,  'trade_quantity' => 3],
        ];

        foreach ($trades as $trade) {
            Trade::create([...$trade, 'villager_id' => $villager->id]);
        }

    }
}
