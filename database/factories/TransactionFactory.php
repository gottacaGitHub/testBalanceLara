<?php

namespace Database\Factories;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransactionFactory extends Factory
{
    protected $model = Transaction::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'type' => $this->faker->randomElement(['deposit', 'withdraw', 'transfer_in', 'transfer_out']),
            'amount' => $this->faker->randomFloat(2, 1, 1000),
            'comment' => $this->faker->sentence(),
        ];
    }
}
