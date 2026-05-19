<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\World;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WorldSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::where('email', 'test@test.com')->first();

        $world = World::create([
            'user_id' => $user->id,
            'name' => 'Test World',
            'is_multiplayer' => false,
        ]);

        // Add user as admin in world_members
        $world->members()->attach($user->id, [
            'role' => 'admin',
        ]);

    }
}
