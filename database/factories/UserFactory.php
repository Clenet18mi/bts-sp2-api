<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Faker\Generator as Faker;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition()
    {
        return [
            'username' => $this->faker->userName,
            'email' => $this->faker->unique()->safeEmail,
            'password' => bcrypt('password123'),
            'last_name' => $this->faker->lastName,
            'first_name' => $this->faker->firstName,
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
            $user->assignRole($role); // Assign the random role to the user
        });
    }
}
