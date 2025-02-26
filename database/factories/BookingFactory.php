<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Client;
use App\Models\Driver;
use App\Models\Vehicle;
use App\Models\Agency;
use App\Models\BookingStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Random\RandomException;

class BookingFactory extends Factory
{
    protected $model = Booking::class;

    /**
     * @throws RandomException
     */
    public function definition(): array
    {
        // Generate start and return dates first
        $start_date = $this->faker->dateTimeBetween('-150 week', '+5 week');
        $return_date = $this->faker->dateTimeBetween(
            $start_date,
            Carbon::parse($start_date)->addDays(random_int(1,8))
        );

        // Find a vehicle that is not booked during the generated time frame
        $vehicle = null;

        $bookingStatus = BookingStatus::inRandomOrder()->first()->id ?? 1;

        while (is_null($vehicle)) {
            if($bookingStatus == '2'){
                // Select a random vehicle
                $vehicle = Vehicle::where('vehicle_status_id', '!=', '5')
                    ->where('vehicle_status_id', '!=', '4')
                    ->inRandomOrder()
                    ->first();
            } else if($bookingStatus == '1'){
                // Select a random vehicle
                $vehicle = Vehicle::where('vehicle_status_id', '!=', '1')
                    ->where('vehicle_status_id', '!=', '2')
                    ->where('vehicle_status_id', '!=', '5')
                    ->inRandomOrder()
                    ->first();
            } else {
                // Select a random vehicle
                $vehicle = Vehicle::where('vehicle_status_id', '!=', '5')
                    ->inRandomOrder()
                    ->first();
            }

            // Check if the vehicle is booked during the specified time frame
            $isBooked = Booking::where('vehicle_id', $vehicle->id)
                ->where(function ($query) use ($start_date, $return_date) {
                    $query->whereBetween('start_date', [$start_date, $return_date])
                        ->orWhereBetween('return_date', [$start_date, $return_date])
                        ->orWhere(function ($query) use ($start_date, $return_date) {
                            $query->where('start_date', '<=', $start_date)
                                ->where('return_date', '>=', $return_date);
                        });
                })
                ->exists();

            // If the vehicle is booked, reset it to null and continue the loop
            if ($isBooked) {
                $vehicle = null; // Reset vehicle if it's booked
            }
        }

        return [
            'client_id' => Client::inRandomOrder()->first()->id ?? 1,
            'booking_number' => $this->faker->unique()->numerify('BN###############'),
            'type_of_travel' => $this->faker->randomElement(['Aller simple', 'Aller retour']),
            'type_of_journey' => $this->faker->randomElement(['Matin', 'Après-midi']),
            'start_date' => $start_date,
            'return_date' => $return_date,
            'booking_status_id' => $bookingStatus,
            'driver_id' => Driver::inRandomOrder()->first()->id ?? 1,
            'vehicle_id' => $vehicle->id,
            'agency_id' => Agency::inRandomOrder()->first()->id ?? 1,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
