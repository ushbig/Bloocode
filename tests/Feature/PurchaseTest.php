<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductFile;
use App\Models\Purchase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PurchaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_checkout_product(): void
    {
        $creator = User::factory()->create(['role' => 'creator']);
        $customer = User::factory()->create(['role' => 'customer']);
        $product = Product::factory()->create([
            'user_id' => $creator->id,
            'price' => 29.99,
        ]);
        $token = $customer->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson("/api/v1/products/{$product->id}/checkout", [
                'product_id' => $product->id,
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'purchase' => ['id', 'product', 'amount', 'status'],
            ]);

        $this->assertDatabaseHas('purchases', [
            'user_id' => $customer->id,
            'product_id' => $product->id,
            'status' => 'completed',
        ]);
    }

    public function test_creator_cannot_checkout_product(): void
    {
        $creator = User::factory()->create(['role' => 'creator']);
        $product = Product::factory()->create(['user_id' => $creator->id]);
        $token = $creator->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson("/api/v1/products/{$product->id}/checkout", [
                'product_id' => $product->id,
            ]);

        $response->assertStatus(403);
    }

    public function test_customer_can_view_library(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $creator = User::factory()->create(['role' => 'creator']);
        $product = Product::factory()->create(['user_id' => $creator->id]);
        Purchase::factory()->create([
            'user_id' => $customer->id,
            'product_id' => $product->id,
        ]);
        $token = $customer->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/v1/library');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'product', 'amount', 'status'],
                ],
            ]);
    }

    public function test_customer_can_get_download_link_for_purchased_product(): void
    {
        Storage::fake('local');
        $customer = User::factory()->create(['role' => 'customer']);
        $creator = User::factory()->create(['role' => 'creator']);
        $product = Product::factory()->create(['user_id' => $creator->id]);

        // Create product file
        Storage::disk('local')->put('products/test.txt', 'test content');
        ProductFile::factory()->create([
            'product_id' => $product->id,
            'path' => 'products/test.txt',
        ]);

        Purchase::factory()->create([
            'user_id' => $customer->id,
            'product_id' => $product->id,
            'status' => 'completed',
        ]);
        $token = $customer->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson("/api/v1/products/{$product->id}/download");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'download_url',
                'expires_at',
            ]);
    }

    public function test_customer_cannot_download_unpurchased_product(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $creator = User::factory()->create(['role' => 'creator']);
        $product = Product::factory()->create(['user_id' => $creator->id]);
        $token = $customer->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson("/api/v1/products/{$product->id}/download");

        $response->assertStatus(403);
    }
}
