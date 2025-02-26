<?php

namespace Database\Factories;

use App\Models\Agency;
use App\Models\Agent;
use App\Models\Booking;
use App\Models\Damage;
use App\Models\Report;
use App\Models\ReportStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReportFactory extends Factory
{
    protected $model = Report::class;

    public function definition(): array
    {
        return [
            'agent_id' => Agent::inRandomOrder()->first()->id ?? 1,
            'date' => $this->faker->date(),
            'comment' => $this->faker->text(),
            'report_status_id' => ReportStatus::inRandomOrder()->first()->id ?? 1,
            'booking_id' => Booking::inRandomOrder()->first()->id ?? 1,
            'created_at' => $this->faker->dateTimeBetween('-3 months', 'now'),
            'updated_at' => $this->faker->dateTimeBetween('-3 months', 'now'),
        ];
    }
}
