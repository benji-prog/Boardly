<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'email' => fake()->unique()->safeEmail(),
            'username' => fake()->unique()->regexify('[a-z]{5}_[0-9]{3}'),
            'full_name' => fake()->name(),
            'password_hash' => static::$password ??= Hash::make('password'),
        ];
    }
}
