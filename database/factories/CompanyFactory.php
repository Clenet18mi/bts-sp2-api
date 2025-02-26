<?php

namespace Database\Factories;

use App\Models\Agency;
use App\Models\Company;
use App\Models\Subscription;
use Illuminate\Database\Eloquent\Factories\Factory;
use Faker\Generator as Faker;

class CompanyFactory extends Factory
{
    protected $model = Company::class;

    public function definition(): array
    {
        $faker = app(Faker::class);

        return [
            'name' => $faker->company(),
            'email' => $faker->companyEmail(),
            'mobile_number' => $faker->phoneNumber(),
            'country' => $faker->country(),
            'url' => $faker->url(),
            'region' => $faker->languageCode(),
            'state' => $faker->hexColor(),
            'city' => $faker->city(),
            'street' => $faker->streetAddress(),
            'postal_code' => $faker->postcode(),
            'number' => $faker->buildingNumber(),
            'longitude' => $faker->longitude(),
            'latitude' => $faker->latitude(),
            'preference_agency_id' => Agency::inRandomOrder()->first()->id ?? 1,
            'subscription_id' => Subscription::inRandomOrder()->first()->id ?? 1,
        ];
    }
}
