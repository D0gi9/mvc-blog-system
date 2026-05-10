<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . "/../app/models/Post.php";

class PostTest extends TestCase
{
    public function testCreatePost()
    {
        $post = new Post();

        $result = $post->create("Test Title", "Test Content", 1, 1);

        $this->assertTrue($result);
    }

    public function testGetAllPosts()
    {
        $post = new Post();

        $result = $post->getAll();

        $this->assertIsArray($result);
    }
}