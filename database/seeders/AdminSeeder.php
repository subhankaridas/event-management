<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::updateOrCreate(
            ['email' => 'subhankaridas69@gmail.com'],
            [
                'name' => 'Subhankari Das',
                'password' => Hash::make('subhankaridas69'),
            ]
        );
    }
}
