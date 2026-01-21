<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MemberFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama' => fake()->name(),
            'plat_nomor' => fake()->regexify('[A-Z]{1,2} [0-9]{1,4} [A-Z]{1,3}'),
            'berlaku_hingga' => fake()->dateTimeBetween(now(), '+2 years'),
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'berlaku_hingga' => fake()->dateTimeBetween(now(), '+1 year'),
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn (array $attributes) => [
            'berlaku_hingga' => fake()->dateTimeBetween('-1 year', now()),
        ]);
    }
}
