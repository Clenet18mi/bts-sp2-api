<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
use Carbon\Carbon;

class PublishersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('fr_FR');

        $publishers = [];
        $publisherCount = 750;

        $countries = [
            'France', 'États-Unis', 'Royaume-Uni', 'Allemagne', 'Italie',
            'Japon', 'Canada', 'Australie', 'Pays-Bas', 'Suède'
        ];

        for ($i = 0; $i < $publisherCount; $i++) {
            $foundedDate = $faker->optional(0.8)->dateTimeBetween('-70 years', '-5 years');

            $publishers[] = [
                'name' => $faker->unique()->company(),
                'country' => $faker->randomElement($countries),
                'website' => $faker->optional(0.7)->url(),
                'founded_date' => $foundedDate ? Carbon::instance($foundedDate)->format('Y-m-d') : null,
                'description' => $faker->optional(0.6)->paragraph(),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Insert in chunks
        foreach (array_chunk($publishers, 50) as $chunk) {
            DB::table('publishers')->insert($chunk);
        }
    }
}
