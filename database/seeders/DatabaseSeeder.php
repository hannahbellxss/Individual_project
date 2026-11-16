<?php

namespace Database\Seeders;

use App\Models\BusinessTransaction;
use App\Models\Category;
use App\Models\Customer;
use App\Models\LedgerEntry;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'BIZLEDGER Admin',
            'email' => 'admin@bizledger.test',
            'role' => 'admin',
        ]);

        Customer::factory(10)->create()->each(function (Customer $customer): void {
            LedgerEntry::factory(2)->debt()->create([
                'customer_id' => $customer->id,
            ]);

            LedgerEntry::factory()->payment()->create([
                'customer_id' => $customer->id,
            ]);
        });

        Category::factory()->income()->create(['name' => 'Sales']);
        Category::factory()->expense()->create(['name' => 'Operating Expenses']);

        BusinessTransaction::factory(5)->income()->create();
        BusinessTransaction::factory(5)->expense()->create();
    }
}
