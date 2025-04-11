<?php
namespace Database\Factories;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
class UserFactory extends Factory
{
    protected $model = User::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'username' => $this->faker->unique()->userName,
            'email' => null, // Will be set based on role in the withRole method
            'password' => bcrypt('12345678'),
            'last_name' => $this->faker->lastName,
            'first_name' => $this->faker->firstName,
            'phone' => $this->faker->phoneNumber,
            'address' => json_encode([
                'street' => $this->faker->streetAddress,
                'city' => $this->faker->city,
                'state' => $this->faker->citySuffix,
                'postal_code' => $this->faker->postcode,
            ]),
            'birth_date' => $this->faker->date('Y-m-d', '-18 years'),
            'registration_date' => $this->faker->dateTimeBetween('-1 year', '-2 months'),
            'last_login' => $this->faker->dateTimeBetween('-2 months', '-1 day'),
            'status' => $this->faker->randomElement(['active', 'inactive', 'pending']),
            'profile_image' => "https://dummyimage.com/420x420/eee/aa",
            'is_active' => 1,
            'activation_token' => Str::random(60),
            'email_verified_at' => now()->subDays(2), // Modified to be firmly in the past
            'remember_token' => Str::random(10),
        ];
    }
    /**
     * Assign a role to the user after creation and set role-specific email.
     *
     * @param string $role
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function withRole($role)
    {
        static $roleCounts = [
            'gestionnaire' => 0,
            'personnel' => 0,
            'utilisateur' => 0,
        ];
        return $this->state(function (array $attributes) use ($role, &$roleCounts) {
            $roleCounts[$role]++;
            return [
                'email' => $role . $roleCounts[$role] . '@example.com',
            ];
        })->afterCreating(function (User $user) use ($role) {
            $user->assignRole($role);
        });
    }
    /**
     * Define a state for gestionnaire users.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function gestionnaire()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'active',
                'is_active' => true,
            ];
        })->withRole('gestionnaire');
    }
    /**
     * Define a state for personnel users.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function personnel()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'active',
                'is_active' => true,
            ];
        })->withRole('personnel');
    }
    /**
     * Define a state for standard users.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function utilisateur()
    {
        return $this->withRole('utilisateur');
    }
}
