<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Table>
 */
class TableFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $numtables = [123, 124, 125, 126, 127, 128, 129, 115, 121, 137];
        $seatCapacity = [2, 4, 6, 8,];

        return [
            'num_table' => fake()->randomElement($numtables),
            'seating_capacity' => fake()->randomElement($seatCapacity)
        ];
    }
}
