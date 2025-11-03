<?php

namespace Database\Seeders;

use App\Models\User\User;
use App\Models\Task\Task;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        foreach ($users as $user) {
            $existing = Task::where('user_id', $user->id)->count();
            $toCreate = max(0, 10 - $existing);

            if ($toCreate > 0) {
                Task::factory()->count($toCreate)->create([
                    'user_id' => $user->id,
                ]);
            }
        }
    }
}

