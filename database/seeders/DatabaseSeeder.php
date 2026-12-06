<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([['Demo Admin', 'admin@example.com', true], ['Demo User', 'user@example.com', false]] as [$name,$email,$admin]) {
            $user = User::query()->firstOrNew(['email' => $email]);
            if (! $user->exists) {
                $user->name = $name;
                $user->password = 'password';
                $user->is_admin = $admin;
                $user->save();
            }
        }
        $this->call(QuizSeeder::class);
    }
}
