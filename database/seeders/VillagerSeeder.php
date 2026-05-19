<?php

namespace Database\Seeders;

use App\Enums\VillagerProfession;
use App\Models\Villager;
use App\Models\World;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VillagerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $world = World::where('name', 'Test World')->first();

        Villager::create([
            'world_id'   => $world->id,
            'name'       => 'Kay Craig',
            'profession' => VillagerProfession::Farmer,
            'notes'      => 'Test notes',
            'is_cured'   => true,
            'is_dead'    => false,
        ]);

    }
}
