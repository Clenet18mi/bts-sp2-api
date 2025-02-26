<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition()
    {
        // Generate a unique number for the email
        static $number = 1;

        return [
            'username' => $this->faker->userName,
            'email' => 'user' . $number++ . '@test.com', // Static email format
            'password' => bcrypt('12345678'),
            'last_name' => $this->faker->last_name,
            'first_name' => $this->faker->first_name,
            'phone' => $this->faker->phoneNumber,
            'address' => json_encode([
                'street' => $this->faker->streetAddress,
                'city' => $this->faker->city,
                'state' => $this->faker->state,
                'postal_code' => $this->faker->postcode,
            ]),
            'birth_date' => $this->faker->date(),
            'registration_date' => now(),
            'last_login' => now(),
            'status' => 'active',
            'profile_image' => "https://dummyimage.com/420x420/eee/aa",
            'is_active' => true,
            'activation_token' => Str::random(60),
            'email_verified_at' => now(),
            'remember_token' => Str::random(10),
        ];
    }

    // Add withRole method to assign roles after user creation
    public function withRole($role)
    {
        return $this->afterCreating(function (User $user) use ($role) {
            $user->assignRole($role); // Assign the role to the user
        });
    }
}
