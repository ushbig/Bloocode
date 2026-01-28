<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_products(): void
    {
        $creator = User::factory()->create(['role' => 'creator']);
        Product::factory()->create(['user_id' => $creator->id, 'status' => 'published']);

        $response = $this->getJson('/api/v1/products');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'title', 'description', 'price', 'status'],
                ],
            ]);
    }

    public function test_creator_can_create_product(): void
    {
        Storage::fake('local');
        $creator = User::factory()->create(['role' => 'creator']);
        $token = $creator->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/v1/products', [
                'title' => 'Test Product',
                'description' => 'Test Description',
                'price' => 29.99,
                'status' => 'published',
                'file' => UploadedFile::fake()->create('test.pdf', 100),
            ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('products', [
            'title' => 'Test Product',
            'user_id' => $creator->id,
        ]);
    }

    public function test_customer_cannot_create_product(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $token = $customer->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/v1/products', [
                'title' => 'Test Product',
                'description' => 'Test Description',
                'price' => 29.99,
            ]);

        $response->assertStatus(403);
    }

    public function test_creator_can_update_own_product(): void
    {
        $creator = User::factory()->create(['role' => 'creator']);
        $product = Product::factory()->create(['user_id' => $creator->id]);
        $token = $creator->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->putJson("/api/v1/products/{$product->id}", [
                'title' => 'Updated Title',
                'price' => 39.99,
            ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'title' => 'Updated Title',
        ]);
    }

    public function test_creator_cannot_update_others_product(): void
    {
        $creator1 = User::factory()->create(['role' => 'creator']);
        $creator2 = User::factory()->create(['role' => 'creator']);
        $product = Product::factory()->create(['user_id' => $creator1->id]);
        $token = $creator2->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->putJson("/api/v1/products/{$product->id}", [
                'title' => 'Hacked Title',
            ]);

        $response->assertStatus(403);
    }

    public function test_creator_can_delete_own_product(): void
    {
        $creator = User::factory()->create(['role' => 'creator']);
        $product = Product::factory()->create(['user_id' => $creator->id]);
        $token = $creator->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->deleteJson("/api/v1/products/{$product->id}");

        $response->assertStatus(200);
        $this->assertSoftDeleted('products', ['id' => $product->id]);
    }
}
