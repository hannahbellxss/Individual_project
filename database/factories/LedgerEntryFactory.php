<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\LedgerEntry;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LedgerEntry>
 */
class LedgerEntryFactory extends Factory
{
    protected $model = LedgerEntry::class;

    public function definition(): array
    {
        return [
            'customer_id' => Customer::factory(),
            'entry_type' => 'debt',
            'amount' => fake()->randomFloat(2, 100, 10000),
            'transaction_date' => fake()->dateTimeBetween('-6 months', 'now'),
            'description' => fake()->sentence(),
            'created_by' => User::factory()->admin(),
        ];
    }

    public function debt(): static
    {
        return $this->state(fn (array $attributes) => [
            'entry_type' => 'debt',
        ]);
    }

    public function payment(): static
    {
        return $this->state(fn (array $attributes) => [
            'entry_type' => 'payment',
        ]);
    }
}
