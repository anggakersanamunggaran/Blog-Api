<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;

class PostApiTest extends TestCase
{
    use RefreshDatabase; // ← reset database tiap test, pakai SQLite in-memory

    /** @test */
    public function it_can_create_a_post(): void
    {
        // Arrange — buat user dulu
        $user = User::factory()->create();

        // Act — hit endpoint
        $response = $this->actingAs($user)
            ->postJson('/api/posts', [
                'title' => 'Hello World',
                'body'  => 'Post content here',
            ]);

        // Assert — cek response
        $response->assertStatus(201)
                 ->assertJsonStructure([
                     'id', 'title', 'body', 'status', 'created_at'
                 ])
                 ->assertJsonPath('status', 'draft')
                 ->assertJsonPath('title', 'Hello World');
    }
}