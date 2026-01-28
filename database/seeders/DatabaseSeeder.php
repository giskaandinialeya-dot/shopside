<?php

namespace Database\Seeders;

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
        // Create test user for authentication
        User::factory()->create([
            'name' => 'Developer',
            'email' => 'shopside@email.com',
        ]);

        // Seed test data
        $this->call([
            CustomerSeeder::class,
            ProductSeeder::class,
            CreditTransactionSeeder::class,
        ]);
    }
}
