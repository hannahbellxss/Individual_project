<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition(): array
    {
        $type = fake()->randomElement(['income', 'expense']);

        return [
            'name' => fake()->unique()->words(2, true),
            'transaction_type' => $type,
        ];
    }

    public function income(): static
    {
        return $this->state(fn (array $attributes) => [
            'transaction_type' => 'income',
        ]);
    }

    public function expense(): static
    {
        return $this->state(fn (array $attributes) => [
            'transaction_type' => 'expense',
        ]);
    }
}
