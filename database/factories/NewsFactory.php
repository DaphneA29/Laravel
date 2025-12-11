<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class NewsFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(6), // Judul acak 6 kata
            'content' => $this->faker->paragraph(10), // Isi berita 10 paragraf
            'category' => $this->faker->randomElement(['FPS', 'RPG', 'MOBA', 'Open World', 'Console']),
            'author' => $this->faker->name(), // Nama penulis acak
            'image_url' => 'assets/images/gta.jpeg', // Default gambar (biar aman di flutter)
        ];
    }
}