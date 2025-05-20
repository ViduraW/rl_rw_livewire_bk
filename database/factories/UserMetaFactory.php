<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UserMeta>
 */
class UserMetaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
        'user_id' => User::factory(),
        'phone_number' => $this->faker->phoneNumber,
        'address' => $this->faker->address,
        'license_number' => $this->faker->randomNumber(8),
        'license_expiry' => $this->faker->date(),
        'position' => $this->faker->word,
        'hired_date' => $this->faker->date(),
        'super_admin' => 0,
        ];
    }
}
