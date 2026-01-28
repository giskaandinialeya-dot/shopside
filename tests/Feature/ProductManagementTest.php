<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that authenticated users can view the products index page.
     */
    public function test_authenticated_users_can_view_products_index(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('products.index'));

        $response->assertStatus(200);
        $response->assertViewIs('products.index');
    }

    /**
     * Test that authenticated users can view the create product form.
     */
    public function test_authenticated_users_can_view_create_product_form(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('products.create'));

        $response->assertStatus(200);
        $response->assertViewIs('products.create');
    }

    /**
     * Test that authenticated users can create a new product.
     */
    public function test_authenticated_users_can_create_product(): void
    {
        $user = User::factory()->create();

        $productData = [
            'name' => 'Test Product',
            'description' => 'Test Description',
            'price' => 100000,
            'stock' => 50,
        ];

        $response = $this->actingAs($user)->post(route('products.store'), $productData);

        $response->assertRedirect();
        $this->assertDatabaseHas('products', [
            'name' => 'Test Product',
            'price' => 100000,
            'stock' => 50,
        ]);
    }

    /**
     * Test that authenticated users can view a product's details.
     */
    public function test_authenticated_users_can_view_product_details(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();

        $response = $this->actingAs($user)->get(route('products.show', $product));

        $response->assertStatus(200);
        $response->assertViewIs('products.show');
        $response->assertViewHas('product', $product);
    }

    /**
     * Test that authenticated users can view the edit product form.
     */
    public function test_authenticated_users_can_view_edit_product_form(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();

        $response = $this->actingAs($user)->get(route('products.edit', $product));

        $response->assertStatus(200);
        $response->assertViewIs('products.edit');
        $response->assertViewHas('product', $product);
    }

    /**
     * Test that authenticated users can update a product.
     */
    public function test_authenticated_users_can_update_product(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'name' => 'Original Name',
            'price' => 50000,
        ]);

        $updatedData = [
            'name' => 'Updated Name',
            'description' => 'Updated Description',
            'price' => 75000,
            'stock' => 100,
        ];

        $response = $this->actingAs($user)->put(route('products.update', $product), $updatedData);

        $response->assertRedirect();
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Updated Name',
            'price' => 75000,
        ]);
    }

    /**
     * Test that products without transactions can be deleted.
     */
    public function test_products_without_transactions_can_be_deleted(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();

        $response = $this->actingAs($user)->delete(route('products.destroy', $product));

        $response->assertRedirect(route('products.index'));
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    /**
     * Test that product creation requires valid data.
     */
    public function test_product_creation_requires_valid_data(): void
    {
        $user = User::factory()->create();

        // Test without name
        $response = $this->actingAs($user)->post(route('products.store'), [
            'price' => 100000,
            'stock' => 50,
        ]);
        $response->assertSessionHasErrors('name');

        // Test with negative price
        $response = $this->actingAs($user)->post(route('products.store'), [
            'name' => 'Test Product',
            'price' => -100,
            'stock' => 50,
        ]);
        $response->assertSessionHasErrors('price');

        // Test with negative stock
        $response = $this->actingAs($user)->post(route('products.store'), [
            'name' => 'Test Product',
            'price' => 100000,
            'stock' => -10,
        ]);
        $response->assertSessionHasErrors('stock');
    }
}
