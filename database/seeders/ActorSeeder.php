<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ActorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Actor::insert([
            ['name_actor' => 'John Doe', 'birthdate' => '1990-01-01', 'gender' => 'Male'],
            ['name_actor' => 'Anna Smith', 'birthdate' => '1992-06-15', 'gender' => 'Female'],
        ]);
    }
}
