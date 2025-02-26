<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Driver;
use Illuminate\Database\Eloquent\Factories\Factory;

class DriverFactory extends Factory
{
    protected $model = Driver::class;

    public function definition(): array
    {
        return [
            'firstname' => $this->faker->firstName(),
            'lastname' => $this->faker->lastName(),
            'business_email' => $this->faker->companyEmail(),
            'mobile_number' => $this->faker->phoneNumber(),
            'license_number' => $this->faker->unique()->numerify('LN####'),
            'country' => $this->faker->country(),
            'region' => $this->faker->city(),
            'state' => $this->faker->city(),
            'city' => $this->faker->city(),
            'street' => $this->faker->streetAddress(),
            'postal_code' => $this->faker->postcode(),
            'number' => $this->faker->buildingNumber(),
            'longitude' => $this->faker->longitude(),
            'latitude' => $this->faker->latitude(),
            'role_in_organization' => 'assistant',
            'company_id' => Company::inRandomOrder()->first()->id ?? 1,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
