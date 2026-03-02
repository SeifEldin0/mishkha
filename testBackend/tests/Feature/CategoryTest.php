<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed');
    }

    public function test_guest_cannot_access_categories(): void
    {
        $response = $this->getJson('/api/categories');
        $response->assertStatus(401);
    }

    public function test_authenticated_user_can_view_categories(): void
    {
        $user = User::where('email', 'user@example.com')->first();

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/categories');

        $response->assertStatus(200);
    }

    public function test_admin_can_create_category(): void
    {
        $admin = User::where('email', 'admin@example.com')->first();

        $response = $this->actingAs($admin, 'sanctum')->postJson('/api/categories', [
            'name' => 'Test Category',
            'description' => 'Test Description',
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('categories', [
            'name' => 'Test Category',
        ]);
    }

    public function test_regular_user_cannot_create_category(): void
    {
        $user = User::where('email', 'user@example.com')->first();

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/categories', [
            'name' => 'Test Category',
            'description' => 'Test Description',
        ]);

        $response->assertStatus(403);
    }

    public function test_admin_can_update_category(): void
    {
        $admin = User::where('email', 'admin@example.com')->first();
        $category = Category::factory()->create();

        $response = $this->actingAs($admin, 'sanctum')->putJson("/api/categories/{$category->id}", [
            'name' => 'Updated Category',
            'description' => 'Updated Description',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Updated Category',
        ]);
    }

    public function test_admin_can_delete_category(): void
    {
        $admin = User::where('email', 'admin@example.com')->first();
        $category = Category::factory()->create();

        $response = $this->actingAs($admin, 'sanctum')->deleteJson("/api/categories/{$category->id}");

        $response->assertStatus(204);
        $this->assertDatabaseMissing('categories', [
            'id' => $category->id,
        ]);
    }

    public function test_authenticated_user_can_view_single_category(): void
    {
        $user = User::where('email', 'user@example.com')->first();
        $category = Category::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->getJson("/api/categories/{$category->id}");

        $response->assertStatus(200);
        $response->assertJson([
            'data' => [
                'id' => $category->id,
                'name' => $category->name,
            ]
        ]);
    }
}
