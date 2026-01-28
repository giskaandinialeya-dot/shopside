<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create and authenticate a user
        $user = User::factory()->create();
        $this->actingAs($user);
    }

    /** @test */
    public function it_can_display_customers_index_page()
    {
        $response = $this->get(route('customers.index'));
        
        $response->assertStatus(200);
    }

    /** @test */
    public function it_can_search_customers_by_name()
    {
        Customer::factory()->create(['name' => 'John Doe', 'phone' => '1234567890']);
        Customer::factory()->create(['name' => 'Jane Smith', 'phone' => '0987654321']);

        $response = $this->get(route('customers.index', ['search' => 'John']));
        
        $response->assertStatus(200);
    }

    /** @test */
    public function it_can_search_customers_by_phone()
    {
        Customer::factory()->create(['name' => 'John Doe', 'phone' => '1234567890']);
        Customer::factory()->create(['name' => 'Jane Smith', 'phone' => '0987654321']);

        $response = $this->get(route('customers.index', ['search' => '1234567890']));
        
        $response->assertStatus(200);
    }

    /** @test */
    public function it_can_display_create_customer_form()
    {
        $response = $this->get(route('customers.create'));
        
        $response->assertStatus(200);
    }

    /** @test */
    public function it_can_store_a_new_customer()
    {
        $customerData = [
            'name' => 'Test Customer',
            'address' => '123 Test Street',
            'phone' => '1234567890',
            'id_card_number' => '1234567890123456',
            'notes' => 'Test notes',
        ];

        $response = $this->post(route('customers.store'), $customerData);
        
        $this->assertDatabaseHas('customers', [
            'name' => 'Test Customer',
            'phone' => '1234567890',
        ]);
    }

    /** @test */
    public function it_validates_required_fields_when_storing_customer()
    {
        $response = $this->post(route('customers.store'), []);
        
        $response->assertSessionHasErrors(['name', 'address', 'phone']);
    }

    /** @test */
    public function it_validates_phone_format()
    {
        $customerData = [
            'name' => 'Test Customer',
            'address' => '123 Test Street',
            'phone' => 'invalid',
        ];

        $response = $this->post(route('customers.store'), $customerData);
        
        $response->assertSessionHasErrors(['phone']);
    }

    /** @test */
    public function it_can_display_customer_details()
    {
        $customer = Customer::factory()->create();

        $response = $this->get(route('customers.show', $customer));
        
        $response->assertStatus(200);
    }

    /** @test */
    public function it_can_display_edit_customer_form()
    {
        $customer = Customer::factory()->create();

        $response = $this->get(route('customers.edit', $customer));
        
        $response->assertStatus(200);
    }

    /** @test */
    public function it_can_update_customer()
    {
        $customer = Customer::factory()->create([
            'name' => 'Old Name',
        ]);

        $updateData = [
            'name' => 'New Name',
            'address' => $customer->address,
            'phone' => $customer->phone,
        ];

        $response = $this->put(route('customers.update', $customer), $updateData);
        
        $this->assertDatabaseHas('customers', [
            'id' => $customer->id,
            'name' => 'New Name',
        ]);
    }

    /** @test */
    public function it_can_delete_customer_without_transactions()
    {
        $customer = Customer::factory()->create();

        $response = $this->delete(route('customers.destroy', $customer));
        
        $this->assertDatabaseMissing('customers', [
            'id' => $customer->id,
        ]);
    }

    /** @test */
    public function it_cannot_delete_customer_with_active_transactions()
    {
        $customer = Customer::factory()->create();
        $product = Product::factory()->create();
        
        // Create an active transaction for the customer
        $customer->creditTransactions()->create([
            'product_id' => $product->id,
            'quantity' => 1,
            'total_price' => 1000,
            'down_payment' => 100,
            'remaining_amount' => 900,
            'installment_amount' => 300,
            'installment_period' => 3,
            'status' => 'active',
            'transaction_date' => now(),
        ]);

        $response = $this->delete(route('customers.destroy', $customer));
        
        $this->assertDatabaseHas('customers', [
            'id' => $customer->id,
        ]);
    }
}
