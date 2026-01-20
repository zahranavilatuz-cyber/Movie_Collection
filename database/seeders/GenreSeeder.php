<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Genre;

class GenreSeeder extends Seeder
{
    public function run()
    {
        $genres = [
            ['name' => 'Action'],
            ['name' => 'Horror'],
            ['name' => 'Romance'],
            ['name' => 'Thriller'],
        ];

        foreach ($genres as $genre) {
            Genre::create($genre);
        }
    }
}