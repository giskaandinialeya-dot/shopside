<?php

namespace Tests\Feature;

use App\Models\CreditTransaction;
use App\Models\Customer;
use App\Models\Installment;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Customer $customer;
    private Product $product;
    private CreditTransaction $transaction;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->customer = Customer::factory()->create();
        $this->product = Product::factory()->create([
            'price' => 1000000,
            'stock' => 10,
        ]);

        $this->transaction = CreditTransaction::factory()->create([
            'customer_id' => $this->customer->id,
            'product_id' => $this->product->id,
            'quantity' => 1,
            'total_price' => 1000000,
            'down_payment' => 200000,
            'remaining_amount' => 800000,
            'installment_amount' => 200000,
            'installment_period' => 4,
            'status' => 'active',
        ]);

        $this->transaction->generateInstallments();
    }

    /** @test */
    public function can_view_payment_create_form()
    {
        $response = $this->actingAs($this->user)
            ->get(route('payments.create', $this->transaction));

        $response->assertStatus(200);
        $response->assertViewIs('payments.create');
        $response->assertViewHas('transaction');
        $response->assertViewHas('unpaidInstallments');
    }

    /** @test */
    public function can_create_payment()
    {
        $installment = $this->transaction->installments()->first();

        $paymentData = [
            'installment_id' => $installment->id,
            'amount' => $installment->amount,
            'payment_date' => now()->format('Y-m-d'),
            'notes' => 'Test payment',
        ];

        $response = $this->actingAs($this->user)
            ->post(route('payments.store'), $paymentData);

        $response->assertRedirect(route('payments.index', $this->transaction));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('payments', [
            'credit_transaction_id' => $this->transaction->id,
            'installment_id' => $installment->id,
            'amount' => $installment->amount,
        ]);

        $installment->refresh();
        $this->assertEquals('paid', $installment->status);
    }

    /** @test */
    public function payment_reduces_remaining_debt()
    {
        $installment = $this->transaction->installments()->first();
        $initialRemainingAmount = $this->transaction->remaining_amount;

        $paymentData = [
            'installment_id' => $installment->id,
            'amount' => $installment->amount,
            'payment_date' => now()->format('Y-m-d'),
        ];

        $this->actingAs($this->user)
            ->post(route('payments.store'), $paymentData);

        $this->transaction->refresh();
        $expectedRemainingAmount = $initialRemainingAmount - $installment->amount;

        $this->assertEquals($expectedRemainingAmount, $this->transaction->remaining_amount);
    }

    /** @test */
    public function transaction_marked_as_paid_when_all_installments_paid()
    {
        $installments = $this->transaction->installments;

        foreach ($installments as $installment) {
            $paymentData = [
                'installment_id' => $installment->id,
                'amount' => $installment->amount,
                'payment_date' => now()->format('Y-m-d'),
            ];

            $this->actingAs($this->user)
                ->post(route('payments.store'), $paymentData);
        }

        $this->transaction->refresh();
        $this->assertEquals('paid', $this->transaction->status);
        $this->assertEquals(0, $this->transaction->remaining_amount);
    }

    /** @test */
    public function can_view_payment_history()
    {
        $installment = $this->transaction->installments()->first();

        Payment::create([
            'credit_transaction_id' => $this->transaction->id,
            'installment_id' => $installment->id,
            'amount' => $installment->amount,
            'payment_date' => now(),
            'notes' => 'Test payment',
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('payments.index', $this->transaction));

        $response->assertStatus(200);
        $response->assertViewIs('payments.index');
        $response->assertViewHas('transaction');
        $response->assertViewHas('payments');
        $response->assertSee('Test payment');
    }

    /** @test */
    public function payment_requires_authentication()
    {
        $response = $this->get(route('payments.create', $this->transaction));
        $response->assertRedirect(route('login'));

        $response = $this->get(route('payments.index', $this->transaction));
        $response->assertRedirect(route('login'));
    }
}
