<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Vehicle>
 */
class VehicleFactory extends Factory
{

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // "name" => $this->faker->name,
            "model" => $this->faker->company,
            "brand" => $this->faker->company,
            "chassis_number" => $this->faker->randomNumber(9),
            "made_year" => $this->faker->year,
            "reg_number" => $this->faker->randomNumber(8),
            "color" => $this->faker->colorName,
            "status" => $this->faker->randomElement([true,false]),
            "type" => $this->faker->randomElement(['Sedaan', 'Hatch Back', 'Jeep']),
            "created_by" => $this->faker->randomNumber([1,9]),
        ];
    }
}
