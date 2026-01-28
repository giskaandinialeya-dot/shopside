<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Product;
use App\Models\CreditTransaction;
use App\Models\Installment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Carbon\Carbon;

class OverdueManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    /** @test */
    public function it_displays_overdue_installments_page()
    {
        $response = $this->actingAs($this->user)
            ->get(route('overdues.index'));

        $response->assertStatus(200);
        $response->assertViewIs('overdues.index');
        $response->assertViewHas('overdues');
        $response->assertViewHas('customers');
    }

    /** @test */
    public function it_shows_only_overdue_installments()
    {
        $customer = Customer::factory()->create();
        $product = Product::factory()->create(['stock' => 100]);
        
        $transaction = CreditTransaction::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id,
            'status' => 'active',
        ]);

        // Create overdue installment
        $overdueInstallment = Installment::create([
            'credit_transaction_id' => $transaction->id,
            'installment_number' => 1,
            'amount' => 100000,
            'due_date' => Carbon::now()->subDays(10),
            'status' => 'pending',
        ]);

        // Create future installment (not overdue)
        $futureInstallment = Installment::create([
            'credit_transaction_id' => $transaction->id,
            'installment_number' => 2,
            'amount' => 100000,
            'due_date' => Carbon::now()->addDays(10),
            'status' => 'pending',
        ]);

        // Create paid installment (not overdue)
        $paidInstallment = Installment::create([
            'credit_transaction_id' => $transaction->id,
            'installment_number' => 3,
            'amount' => 100000,
            'due_date' => Carbon::now()->subDays(5),
            'status' => 'paid',
            'paid_date' => Carbon::now()->subDays(3),
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('overdues.index'));

        $response->assertStatus(200);
        
        $overdues = $response->viewData('overdues');
        
        // Should only show the overdue installment
        $this->assertCount(1, $overdues);
        $this->assertEquals($overdueInstallment->id, $overdues->first()->id);
    }

    /** @test */
    public function it_calculates_days_overdue_correctly()
    {
        $customer = Customer::factory()->create();
        $product = Product::factory()->create(['stock' => 100]);
        
        $transaction = CreditTransaction::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id,
            'status' => 'active',
        ]);

        $daysOverdue = 15;
        $installment = Installment::create([
            'credit_transaction_id' => $transaction->id,
            'installment_number' => 1,
            'amount' => 100000,
            'due_date' => Carbon::now()->subDays($daysOverdue),
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('overdues.index'));

        $response->assertStatus(200);
        
        $overdues = $response->viewData('overdues');
        $this->assertEquals($daysOverdue, $overdues->first()->days_overdue);
    }

    /** @test */
    public function it_sorts_overdues_by_days_overdue_descending()
    {
        $customer = Customer::factory()->create();
        $product = Product::factory()->create(['stock' => 100]);
        
        $transaction = CreditTransaction::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id,
            'status' => 'active',
        ]);

        // Create installments with different overdue days
        $installment1 = Installment::create([
            'credit_transaction_id' => $transaction->id,
            'installment_number' => 1,
            'amount' => 100000,
            'due_date' => Carbon::now()->subDays(5),
            'status' => 'pending',
        ]);

        $installment2 = Installment::create([
            'credit_transaction_id' => $transaction->id,
            'installment_number' => 2,
            'amount' => 100000,
            'due_date' => Carbon::now()->subDays(20),
            'status' => 'pending',
        ]);

        $installment3 = Installment::create([
            'credit_transaction_id' => $transaction->id,
            'installment_number' => 3,
            'amount' => 100000,
            'due_date' => Carbon::now()->subDays(10),
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('overdues.index'));

        $response->assertStatus(200);
        
        $overdues = $response->viewData('overdues');
        
        // Should be sorted by days_overdue descending (20, 10, 5)
        $this->assertEquals($installment2->id, $overdues[0]->id);
        $this->assertEquals($installment3->id, $overdues[1]->id);
        $this->assertEquals($installment1->id, $overdues[2]->id);
    }

    /** @test */
    public function it_filters_overdues_by_customer()
    {
        $customer1 = Customer::factory()->create(['name' => 'Customer 1']);
        $customer2 = Customer::factory()->create(['name' => 'Customer 2']);
        $product = Product::factory()->create(['stock' => 100]);
        
        $transaction1 = CreditTransaction::factory()->create([
            'customer_id' => $customer1->id,
            'product_id' => $product->id,
            'status' => 'active',
        ]);

        $transaction2 = CreditTransaction::factory()->create([
            'customer_id' => $customer2->id,
            'product_id' => $product->id,
            'status' => 'active',
        ]);

        // Create overdue installments for both customers
        $installment1 = Installment::create([
            'credit_transaction_id' => $transaction1->id,
            'installment_number' => 1,
            'amount' => 100000,
            'due_date' => Carbon::now()->subDays(10),
            'status' => 'pending',
        ]);

        $installment2 = Installment::create([
            'credit_transaction_id' => $transaction2->id,
            'installment_number' => 1,
            'amount' => 100000,
            'due_date' => Carbon::now()->subDays(10),
            'status' => 'pending',
        ]);

        // Filter by customer1
        $response = $this->actingAs($this->user)
            ->get(route('overdues.index', ['customer_id' => $customer1->id]));

        $response->assertStatus(200);
        
        $overdues = $response->viewData('overdues');
        
        // Should only show customer1's overdue installment
        $this->assertCount(1, $overdues);
        $this->assertEquals($customer1->id, $overdues->first()->creditTransaction->customer_id);
    }

    /** @test */
    public function it_shows_customer_and_product_information()
    {
        $customer = Customer::factory()->create(['name' => 'John Doe', 'phone' => '08123456789']);
        $product = Product::factory()->create(['name' => 'Laptop']);
        
        $transaction = CreditTransaction::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id,
            'status' => 'active',
        ]);

        $installment = Installment::create([
            'credit_transaction_id' => $transaction->id,
            'installment_number' => 1,
            'amount' => 100000,
            'due_date' => Carbon::now()->subDays(10),
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('overdues.index'));

        $response->assertStatus(200);
        $response->assertSee('John Doe');
        $response->assertSee('08123456789');
        $response->assertSee('Laptop');
    }

    /** @test */
    public function it_requires_authentication()
    {
        $response = $this->get(route('overdues.index'));
        $response->assertRedirect(route('login'));
    }
}

