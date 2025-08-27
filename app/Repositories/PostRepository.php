<?php

namespace App\Repositories;

use App\Models\Post;

class PostRepository
{
    public function create(array $attrs): Post
    {
        return Post::create($attrs);
    }

    public function update(Post $post, array $attrs): Post
    {
        $post->update($attrs);
        return $post;
    }
}
