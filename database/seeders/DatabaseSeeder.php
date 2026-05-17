<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Job;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory()->admin()->create([
            'name' => 'Admin Lebron',
            'email' => 'admin@lebron.com',
            'password'=> bcrypt('lebomboclat'),
        ]);

        User::factory()->count(9)->create();

        $this->call([
            JobSeeder::class,
        ]);
    }
}
