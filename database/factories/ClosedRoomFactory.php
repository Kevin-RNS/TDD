<?php

namespace Database\Factories;

use App\Enums\Room;
use App\Models\ClosedRoom;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ClosedRoom>
 */
class ClosedRoomFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'room' => fake()->unique()->randomElement(Room::values()),
            'reason' => fake()->randomElement([
                'Travaux',
                'Panne',
                'Inondation',
                'Fermeture exceptionnelle',
            ]),
            'created_by' => null,
        ];
    }
}
