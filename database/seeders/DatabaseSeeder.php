<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call(ProductServiceSeeder::class);

        // Seeder admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@bca.test',
            'password' => Hash::make('password123'),
        ]);
    }
}   