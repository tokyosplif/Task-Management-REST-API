<?php

namespace Database\Seeders;

use App\Models\User\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::factory()->count(3)->create();

        if (!User::where('role', 'admin')->exists()) {
            $first = $users->first();
            $first?->update(['role' => 'admin']);
        }
    }
}
