<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Only seed the admin
        $this->call([
            \Database\Seeders\AdminSeeder::class,
        ]);
    }
}
