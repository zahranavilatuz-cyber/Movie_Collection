<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Country;

class CountrySeeder extends Seeder
{
    public function run()
    {
        $countries = [
            ['name' => 'Indonesia', 'code' => 'IDN'],
            ['name' => 'United States', 'code' => 'USA'],
            ['name' => 'Japan', 'code' => 'JPN'],
            ['name' => 'South Korea', 'code' => 'KOR'],
            ['name' => 'China', 'code' => 'CHN'],
        ];

        foreach ($countries as $country) {
            Country::create($country);
        }
    }
}