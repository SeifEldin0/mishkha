<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PermissionsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\AdminSeeder::class);
    }

    /** @test */
    public function test_guests_can_view_categories()
    {
        Category::factory()->count(3)->create();

        $response = $this->getJson('/api/categories');

        $response->assertStatus(200);
    }

    /** @test */
    public function test_guests_can_view_single_category()
    {
        $category = Category::factory()->create();

        $response = $this->getJson("/api/categories/{$category->id}");

        $response->assertStatus(200);
    }

    /** @test */
    public function test_guests_can_view_products()
    {
        Category::factory()->create();
        Product::factory()->count(3)->create();

        $response = $this->getJson('/api/products');

        $response->assertStatus(200);
    }

    /** @test */
    public function test_guests_can_view_single_product()
    {
        Category::factory()->create();
        $product = Product::factory()->create();

        $response = $this->getJson("/api/products/{$product->id}");

        $response->assertStatus(200);
    }

    /** @test */
    public function test_guests_cannot_create_categories()
    {
        $response = $this->postJson('/api/categories', [
            'name' => 'Test Category',
            'description' => 'Test Description'
        ]);

        $response->assertStatus(401);
    }

    /** @test */
    public function test_guests_cannot_create_products()
    {
        $category = Category::factory()->create();

        $response = $this->postJson('/api/products', [
            'name' => 'Test Product',
            'description' => 'Test Description',
            'price' => 100,
            'category_id' => $category->id
        ]);

        $response->assertStatus(401);
    }

    /** @test */
    public function test_regular_users_cannot_create_categories()
    {
        $user = User::where('email', 'user@example.com')->first();

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/categories', [
                'name' => 'Test Category',
                'description' => 'Test Description'
            ]);

        $response->assertStatus(403);
    }

    /** @test */
    public function test_regular_users_cannot_create_products()
    {
        $user = User::where('email', 'user@example.com')->first();
        $category = Category::factory()->create();

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/products', [
                'name' => 'Test Product',
                'description' => 'Test Description',
                'price' => 100,
                'category_id' => $category->id
            ]);

        $response->assertStatus(403);
    }

    /** @test */
    public function test_admin_can_create_categories()
    {
        $admin = User::where('email', 'admin@example.com')->first();

        $response = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/categories', [
                'name' => 'Test Category',
                'description' => 'Test Description'
            ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('categories', [
            'name' => 'Test Category'
        ]);
    }

    /** @test */
    public function test_admin_can_create_products()
    {
        $admin = User::where('email', 'admin@example.com')->first();
        $category = Category::factory()->create();

        $response = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/products', [
                'name' => 'Test Product',
                'description' => 'Test Description',
                'price' => 100,
                'category_id' => $category->id
            ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('products', [
            'name' => 'Test Product'
        ]);
    }

    /** @test */
    public function test_admin_can_update_categories()
    {
        $admin = User::where('email', 'admin@example.com')->first();
        $category = Category::factory()->create();

        $response = $this->actingAs($admin, 'sanctum')
            ->putJson("/api/categories/{$category->id}", [
                'name' => 'Updated Category',
                'description' => 'Updated Description'
            ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Updated Category'
        ]);
    }

    /** @test */
    public function test_admin_can_delete_categories()
    {
        $admin = User::where('email', 'admin@example.com')->first();
        $category = Category::factory()->create();

        $response = $this->actingAs($admin, 'sanctum')
            ->deleteJson("/api/categories/{$category->id}");

        $response->assertStatus(204);
        $this->assertDatabaseMissing('categories', [
            'id' => $category->id
        ]);
    }

    /** @test */
    public function test_regular_users_cannot_update_categories()
    {
        $user = User::where('email', 'user@example.com')->first();
        $category = Category::factory()->create();

        $response = $this->actingAs($user, 'sanctum')
            ->putJson("/api/categories/{$category->id}", [
                'name' => 'Updated Category',
                'description' => 'Updated Description'
            ]);

        $response->assertStatus(403);
    }

    /** @test */
    public function test_regular_users_cannot_delete_categories()
    {
        $user = User::where('email', 'user@example.com')->first();
        $category = Category::factory()->create();

        $response = $this->actingAs($user, 'sanctum')
            ->deleteJson("/api/categories/{$category->id}");

        $response->assertStatus(403);
    }
}
