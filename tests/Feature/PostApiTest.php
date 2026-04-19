<?php

namespace Tests\Feature;

use App\Models\Post;
use Tests\TestCase;

class PostApiTest extends TestCase
{
    /** @test */
    public function it_can_get_all_posts()
    {
        $response = $this->getJson('/api/posts');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data',
                'current_page',
                'total',
            ]);
    }

    /** @test */
    public function it_can_get_single_post()
    {
        $post = Post::factory()->create([
            'title' => 'Test post',
            'is_published' => true,
            'published_at' => now()->subHour(),
        ]);

        $response = $this->getJson("/api/posts/{$post->id}");

        $response->assertStatus(200)
            ->assertJson([
                'id' => $post->id,
                'title' => $post->title,
            ]);
    }

    /** @test */
    public function it_can_create_post()
    {
        $data = [
            'title' => 'Test post',
            'content' => 'This is a valid content with more than 10 chars',
            'is_published' => true,
            'published_at' => now()->toDateTimeString(),
        ];

        $response = $this->postJson('/api/posts', $data);

        $response->assertStatus(201)
            ->assertJsonFragment([
                'title' => 'Test post',
            ]);

        $this->assertDatabaseHas('posts', [
            'title' => 'Test post',
        ]);
    }

    /** @test */
    public function it_can_update_post()
    {
        $post = Post::factory()->create();

        $data = [
            'title' => 'Updated title',
            'content' => 'Updated content with enough length',
        ];

        $response = $this->putJson("/api/posts/{$post->id}", $data);

        $response->assertStatus(200)
            ->assertJsonFragment([
                'title' => 'Updated title',
            ]);

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'Updated title',
        ]);
    }

    /** @test */
    public function it_can_delete_post()
    {
        $post = Post::factory()->create();

        $response = $this->deleteJson("/api/posts/{$post->id}");

        $response->assertStatus(204);

        $this->assertDatabaseMissing('posts', [
            'id' => $post->id,
        ]);
    }
}
