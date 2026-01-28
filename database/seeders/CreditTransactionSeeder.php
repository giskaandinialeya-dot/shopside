<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Product;
use App\Models\CreditTransaction;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class CreditTransactionSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get existing customers and products
        $customers = Customer::all();
        $products = Product::all();

        if ($customers->isEmpty() || $products->isEmpty()) {
            $this->command->warn('Please run CustomerSeeder and ProductSeeder first!');
            return;
        }

        // Create 10 sample transactions with various scenarios
        $transactions = [
            [
                'customer' => $customers->random(),
                'product' => $products->random(),
                'quantity' => 1,
                'down_payment_percent' => 0.30, // 30%
                'installment_period' => 12,
                'transaction_date' => Carbon::now()->subMonths(3),
                'status' => 'active',
            ],
            [
                'customer' => $customers->random(),
                'product' => $products->random(),
                'quantity' => 2,
                'down_payment_percent' => 0.20, // 20%
                'installment_period' => 6,
                'transaction_date' => Carbon::now()->subMonths(2),
                'status' => 'active',
            ],
            [
                'customer' => $customers->random(),
                'product' => $products->random(),
                'quantity' => 1,
                'down_payment_percent' => 0.25, // 25%
                'installment_period' => 18,
                'transaction_date' => Carbon::now()->subMonths(4),
                'status' => 'active',
            ],
            [
                'customer' => $customers->random(),
                'product' => $products->random(),
                'quantity' => 1,
                'down_payment_percent' => 0.40, // 40%
                'installment_period' => 24,
                'transaction_date' => Carbon::now()->subMonths(1),
                'status' => 'active',
            ],
            [
                'customer' => $customers->random(),
                'product' => $products->random(),
                'quantity' => 3,
                'down_payment_percent' => 0.15, // 15%
                'installment_period' => 12,
                'transaction_date' => Carbon::now()->subMonths(5),
                'status' => 'active',
            ],
            [
                'customer' => $customers->random(),
                'product' => $products->random(),
                'quantity' => 1,
                'down_payment_percent' => 0.50, // 50%
                'installment_period' => 6,
                'transaction_date' => Carbon::now()->subMonths(6),
                'status' => 'paid', // Fully paid transaction
            ],
            [
                'customer' => $customers->random(),
                'product' => $products->random(),
                'quantity' => 2,
                'down_payment_percent' => 0.20, // 20%
                'installment_period' => 12,
                'transaction_date' => Carbon::now()->subWeeks(2),
                'status' => 'active',
            ],
            [
                'customer' => $customers->random(),
                'product' => $products->random(),
                'quantity' => 1,
                'down_payment_percent' => 0.35, // 35%
                'installment_period' => 18,
                'transaction_date' => Carbon::now()->subMonths(7),
                'status' => 'active',
            ],
        ];

        foreach ($transactions as $data) {
            $product = $data['product'];
            $quantity = $data['quantity'];
            
            // Check if stock is sufficient
            if ($product->stock < $quantity) {
                $this->command->warn("Skipping transaction for {$product->name} - insufficient stock");
                continue;
            }

            $totalPrice = $product->price * $quantity;
            $downPayment = $totalPrice * $data['down_payment_percent'];
            $remainingAmount = $totalPrice - $downPayment;
            $installmentAmount = $remainingAmount / $data['installment_period'];

            $transaction = CreditTransaction::create([
                'customer_id' => $data['customer']->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'total_price' => $totalPrice,
                'down_payment' => $downPayment,
                'remaining_amount' => $remainingAmount,
                'installment_amount' => $installmentAmount,
                'installment_period' => $data['installment_period'],
                'status' => $data['status'],
                'transaction_date' => $data['transaction_date'],
            ]);

            // Reduce stock
            $product->decreaseStock($quantity);

            // Generate installments
            $transaction->generateInstallments();

            $this->command->info("Created transaction #{$transaction->id} for {$data['customer']->name}");
        }
    }
}
