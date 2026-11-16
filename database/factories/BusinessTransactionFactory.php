<?php

namespace Database\Factories;

use App\Models\BusinessTransaction;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BusinessTransaction>
 */
class BusinessTransactionFactory extends Factory
{
    protected $model = BusinessTransaction::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory()->admin(),
            'category_id' => Category::factory()->income(),
            'type' => 'income',
            'amount' => fake()->randomFloat(2, 100, 50000),
            'transaction_date' => fake()->dateTimeBetween('-6 months', 'now'),
            'description' => fake()->sentence(),
        ];
    }

    public function income(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'income',
        ]);
    }

    public function expense(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'expense',
            'category_id' => Category::factory()->expense(),
        ]);
    }
}
