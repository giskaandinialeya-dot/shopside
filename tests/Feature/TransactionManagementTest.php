<?php

namespace Tests\Feature;

use App\Models\CreditTransaction;
use App\Models\Customer;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Customer $customer;
    protected Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->customer = Customer::factory()->create();
        $this->product = Product::factory()->create([
            'price' => 1000000,
            'stock' => 10,
        ]);
    }

    public function test_can_view_transactions_index(): void
    {
        $response = $this->actingAs($this->user)->get(route('transactions.index'));

        $response->assertStatus(200);
        $response->assertViewIs('transactions.index');
    }

    public function test_can_view_create_transaction_form(): void
    {
        $response = $this->actingAs($this->user)->get(route('transactions.create'));

        $response->assertStatus(200);
        $response->assertViewIs('transactions.create');
        $response->assertViewHas('customers');
        $response->assertViewHas('products');
    }

    public function test_can_create_transaction(): void
    {
        $transactionData = [
            'customer_id' => $this->customer->id,
            'product_id' => $this->product->id,
            'quantity' => 2,
            'down_payment' => 500000,
            'installment_period' => 12,
            'transaction_date' => now()->format('Y-m-d'),
        ];

        $response = $this->actingAs($this->user)
            ->post(route('transactions.store'), $transactionData);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('credit_transactions', [
            'customer_id' => $this->customer->id,
            'product_id' => $this->product->id,
            'quantity' => 2,
            'status' => 'active',
        ]);

        // Verify stock was decreased
        $this->product->refresh();
        $this->assertEquals(8, $this->product->stock);

        // Verify installments were generated
        $transaction = CreditTransaction::first();
        $this->assertEquals(12, $transaction->installments()->count());
    }

    public function test_can_view_transaction_details(): void
    {
        $transaction = CreditTransaction::factory()->create([
            'customer_id' => $this->customer->id,
            'product_id' => $this->product->id,
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('transactions.show', $transaction));

        $response->assertStatus(200);
        $response->assertViewIs('transactions.show');
        $response->assertViewHas('transaction');
    }

    public function test_can_cancel_transaction(): void
    {
        $initialStock = $this->product->stock;

        $transaction = CreditTransaction::factory()->create([
            'customer_id' => $this->customer->id,
            'product_id' => $this->product->id,
            'quantity' => 2,
            'status' => 'active',
        ]);

        $this->product->decreaseStock(2);

        $response = $this->actingAs($this->user)
            ->post(route('transactions.cancel', $transaction));

        $response->assertRedirect(route('transactions.index'));
        $response->assertSessionHas('success');

        $transaction->refresh();
        $this->assertEquals('cancelled', $transaction->status);

        // Verify stock was restored
        $this->product->refresh();
        $this->assertEquals($initialStock, $this->product->stock);
    }

    public function test_cannot_cancel_transaction_with_payments(): void
    {
        $transaction = CreditTransaction::factory()->create([
            'customer_id' => $this->customer->id,
            'product_id' => $this->product->id,
            'status' => 'active',
        ]);

        // Create a payment
        $transaction->payments()->create([
            'installment_id' => $transaction->installments()->first()->id,
            'amount' => 100000,
            'payment_date' => now(),
        ]);

        $response = $this->actingAs($this->user)
            ->post(route('transactions.cancel', $transaction));

        $response->assertRedirect();
        $response->assertSessionHas('error');

        $transaction->refresh();
        $this->assertEquals('active', $transaction->status);
    }

    public function test_transaction_requires_authentication(): void
    {
        $response = $this->get(route('transactions.index'));
        $response->assertRedirect(route('login'));

        $response = $this->get(route('transactions.create'));
        $response->assertRedirect(route('login'));
    }
}
