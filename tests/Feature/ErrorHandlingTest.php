<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Customer;
use App\Models\Product;
use App\Models\CreditTransaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ErrorHandlingTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that flash success messages are displayed
     *
     * @test
     */
    public function it_displays_success_flash_messages()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('customers.store'), [
            'name' => 'Test Customer',
            'address' => 'Test Address',
            'phone' => '1234567890',
        ]);

        $response->assertSessionHas('success');
        $this->assertEquals('Pelanggan berhasil ditambahkan.', session('success'));
    }

    /**
     * Test that validation errors are handled properly
     *
     * @test
     */
    public function it_handles_validation_errors()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('customers.store'), [
            'name' => '', // Invalid: required field
            'address' => 'Test Address',
            'phone' => '1234567890',
        ]);

        $response->assertSessionHasErrors(['name']);
    }

    /**
     * Test that business logic errors are handled with flash messages
     *
     * @test
     */
    public function it_handles_business_logic_errors_with_flash_messages()
    {
        $user = User::factory()->create();
        $customer = Customer::factory()->create();
        $product = Product::factory()->create();
        
        // Create a transaction for the customer
        CreditTransaction::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id,
            'status' => 'active',
        ]);

        // Try to delete customer with active transactions
        $response = $this->actingAs($user)->delete(route('customers.destroy', $customer));

        $response->assertSessionHas('error');
        $this->assertStringContainsString('transaksi aktif', session('error'));
    }

    /**
     * Test that product deletion with transactions shows error
     *
     * @test
     */
    public function it_prevents_product_deletion_with_transactions()
    {
        $user = User::factory()->create();
        $customer = Customer::factory()->create();
        $product = Product::factory()->create();
        
        // Create a transaction for the product
        CreditTransaction::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id,
        ]);

        // Try to delete product with transactions
        $response = $this->actingAs($user)->delete(route('products.destroy', $product));

        $response->assertSessionHas('error');
        $this->assertStringContainsString('transaksi', session('error'));
    }

    /**
     * Test that dashboard handles errors gracefully
     *
     * @test
     */
    public function it_handles_dashboard_errors_gracefully()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.index');
    }
}
