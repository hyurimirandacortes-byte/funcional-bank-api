<?php

namespace Database\Factories;

use App\Models\Conta;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContaFactory extends Factory
{
    protected $model = Conta::class;

    public function definition(): array
    {
        return [
            'numero' => $this->faker->unique()->numberBetween(10000, 99999),
            'saldo' => $this->faker->randomFloat(2, 0, 10000),
        ];
    }
}

