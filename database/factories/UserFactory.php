<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'              => $this->faker->name(),
            'email'             => $this->faker->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password'          => Hash::make('password'), // Default password for test users
            'role'              => 'user',
            'is_admin'          => false,
        ];
    }

    public function admin(): static
    {
        return $this->state([
            'role'     => 'admin',
            'is_admin' => true,
        ]);
    }
}
