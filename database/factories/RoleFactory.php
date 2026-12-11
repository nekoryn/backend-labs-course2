<?php

namespace Database\Factories;

use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Role>
 */
class RoleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => Role::READER,
        ];
    }

    public function moderator(): static
    {
        return $this->state(fn (array $attributes): array => [
            'name' => Role::MODERATOR,
        ]);
    }
}
