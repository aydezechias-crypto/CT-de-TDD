<?php

namespace Database\Factories;

use App\Enums\Room;
use App\Models\ClosedRoom;
use App\Models\User;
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
            'room' => fake()->randomElement(Room::values()),
            'reason' => fake()->randomElement([
                'Travaux',
                'Panne de chauffage',
                'Inondation',
                'Maintenance électrique',
            ]),
            'closed_by' => User::factory()->admin(),
        ];
    }
}
