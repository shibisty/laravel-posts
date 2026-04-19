<?php

namespace Tests\Unit;

use App\Models\Post;
use Tests\TestCase;

class PostTest extends TestCase
{

    public function test_post_is_visible_when_published_and_date_is_valid(): void
    {
        $post = new Post([
            'is_published' => true,
            'published_at' => now()->subHour(),
        ]);

        $this->assertFalse($post->isUnvisible());
    }

    public function test_post_is_not_visible_when_not_published(): void
    {
        $post = new Post([
            'is_published' => false,
            'published_at' => now()->subHour(),
        ]);

        $this->assertTrue($post->isUnvisible());
    }

    public function test_post_is_not_visible_when_published_at_is_null(): void
    {
        $post = new Post([
            'is_published' => true,
            'published_at' => null,
        ]);

        $this->assertTrue($post->isUnvisible());
    }

    public function test_post_is_not_visible_when_date_is_in_future(): void
    {
        $post = new Post([
            'is_published' => true,
            'published_at' => now()->addHour(),
        ]);

        $this->assertTrue($post->isUnvisible());
    }
}
