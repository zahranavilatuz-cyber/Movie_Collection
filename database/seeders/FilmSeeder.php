<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FilmSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Film::create([
            'title' => 'Sample Movie',
            'director' => 'James Cameron',
            'release_year' => 2024,
            'duration' => '120 min',
            'poster' => null,
            'trailer' => '120 min',
            'description' => 'Example film description.',
            'genre_id' => 1,
            'country_id' => 1
        ]);
    }
}
