<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CreditTransaction>
 */
class CreditTransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $product = Product::factory()->create();
        $quantity = fake()->numberBetween(1, 5);
        $totalPrice = $product->price * $quantity;
        $downPayment = $totalPrice * 0.2; // 20% down payment
        $remainingAmount = $totalPrice - $downPayment;
        $installmentPeriod = fake()->randomElement([6, 12, 18, 24]);
        $installmentAmount = $remainingAmount / $installmentPeriod;

        return [
            'customer_id' => Customer::factory(),
            'product_id' => $product->id,
            'quantity' => $quantity,
            'total_price' => $totalPrice,
            'down_payment' => $downPayment,
            'remaining_amount' => $remainingAmount,
            'installment_amount' => $installmentAmount,
            'installment_period' => $installmentPeriod,
            'status' => 'active',
            'transaction_date' => fake()->dateTimeBetween('-1 month', 'now'),
        ];
    }

    /**
     * Configure the model factory.
     */
    public function configure(): static
    {
        return $this->afterCreating(function ($transaction) {
            $transaction->generateInstallments();
        });
    }
}
