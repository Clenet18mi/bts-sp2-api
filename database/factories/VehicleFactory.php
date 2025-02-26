<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Vehicle;
use App\Models\VehicleModel;
use App\Models\VehicleStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

class VehicleFactory extends Factory
{
    protected $model = Vehicle::class;

    public function definition(): array
    {
        return [
            'licence_plate' => $this->generateLicencePlate($this->faker),
            'kilometer' => $this->faker->numberBetween(1000, 250000),
            'service_date' => $this->faker->dateTimeBetween('-2 years', '+1 year')->format('Y-m-d'),
            'vehicle_model_id' => VehicleModel::inRandomOrder()->first()->id ?? 1,
            'vehicle_status_id' => VehicleStatus::inRandomOrder()->first()->id ?? 1,
            'created_at' => now(),
            'updated_at' => now()
        ];
    }

    /**
     * Generate a French-style licence plate
     */
    private function generateLicencePlate($faker): string
    {
        // French licence plate format: AA-123-BB
        // Two letters, three numbers, two letters
        $letters1 = strtoupper($faker->randomLetter() . $this->faker->randomLetter());
        $numbers = $faker->numberBetween(100, 999);
        $letters2 = strtoupper($faker->randomLetter() . $this->faker->randomLetter());

        return "{$letters1}-{$numbers}-{$letters2}";
    }
}
