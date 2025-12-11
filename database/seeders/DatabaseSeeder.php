<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\News; 

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\User::factory()->create([
            'name' => 'AdminDosen',
            'email' => 'dosen@uty.com',
            'password' => bcrypt('12345678'),
        ]);

        News::factory(10)->create();
    }
}