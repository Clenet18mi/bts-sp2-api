<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Faker\Factory as Faker;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = Faker::create();

        // Seed users table
        DB::table('users')->insert([
            'username' => $faker->userName,
            'email' => $faker->unique()->safeEmail,
            'password' => Hash::make('pwsio'),
            'last_name' => $faker->lastName,
            'first_name' => $faker->firstName,
            'phone' => $faker->phoneNumber,
            'address' => json_encode([
                'street' => $faker->streetAddress,
                'city' => $faker->city,
                'state' => $faker->state,
                'postal_code' => $faker->postcode,
            ]),
            'birth_date' => $faker->date(),
            'registration_date' => now(),
            'last_login' => now(),
            'status' => 'active',
            'profile_image' => $faker->imageUrl(),
            'is_active' => true,
            'activation_token' => Str::random(60),
            'email_verified_at' => now(),
            'remember_token' => Str::random(10),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Seed password_reset_tokens table
        DB::table('password_reset_tokens')->insert([
            'email' => $faker->email,
            'token' => Str::random(60),
            'created_at' => now(),
        ]);

        // Seed sessions table
        DB::table('sessions')->insert([
            'id' => Str::random(40),
            'user_id' => 1,
            'ip_address' => $faker->ipv4,
            'user_agent' => $faker->userAgent,
            'payload' => 'session_data',
            'last_activity' => now()->timestamp,
        ]);
    }
}
