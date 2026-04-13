<?php

namespace Database\Factories;

use App\Enums\ApplicationStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

class ApplicationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->firstName(),
            'surname' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'collaboration_area' => fake()->sentence(6),
            'phone' => fake()->e164PhoneNumber(),
            'social_link' => fake()->optional(0.75)->randomElement([fake()->url(), '@'.fake()->userName()]),
            'message' => fake()->optional()->paragraph(),
            'portfolio_path' => null,
            'status' => ApplicationStatus::Pending,
            'admin_message' => null,
            'approved_at' => null,
            'reviewed_by' => null,
        ];
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ApplicationStatus::Approved,
            'approved_at' => now(),
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ApplicationStatus::Rejected,
            'approved_at' => null,
        ]);
    }
}
