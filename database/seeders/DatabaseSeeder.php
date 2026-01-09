<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        //\App\Models\User::factory(10)->create();

        \App\Models\User::factory()->create([
            'name' => 'omarsis',
            'email' => 'omarnelsonfernandez@gmail.com',
            'password' => bcrypt('supergorris2024'),
            'role' => 'admin',
        ]);
        \App\Models\User::factory()->create([
            'name' => 'Juan Tapia',
            'email' => 'tapiaj@gmail.com',
            'password' => bcrypt('tapia2024'),
            'role' => 'recepcion',
        ]);
        \App\Models\User::factory()->create([
            'name' => 'Rosario Flores',
            'email' => 'floresr@gmail.com',
            'password' => bcrypt('flores2024'),
            'role' => 'laboratorio',
        ]);
        \App\Models\User::factory()->create([
            'name' => 'Manuel Torrez',
            'email' => 'torrezm@gmail.com',
            'password' => bcrypt('torrez2024'),
            'role' => 'caja',
        ]);
    }
}
