<?php

namespace App\Services;

use App\DTOs\PostData;
use App\Models\Post;
use App\Repositories\AuthorRepository;
use App\Repositories\PostRepository;
use App\Repositories\TagRepository;
use Illuminate\Support\Facades\DB;

class PostService
{
    public function __construct(
        private readonly AuthorRepository $authors,
        private readonly TagRepository $tags,
        private readonly PostRepository $posts,
    ) {}

    public function create(PostData $dto): Post
    {
        return DB::transaction(function () use ($dto) {

            // 1) Author
            $author = $this->authors->upsert($dto->author);

            // 2) Tags
            $tagIds = $this->tags->upsertMany($dto->tags);

            // 3) Post
            $post = $this->posts->create([
                'title'        => $dto->title,
                'content'      => $dto->content,
                'status'       => $dto->status,
                'published_at' => $dto->publishedAt,
                'author_id'    => $author->id,
            ]);

            // 4) Attach tags
            if (!empty($tagIds)) {
                $post->tags()->sync($tagIds);
            }

            return $post->load(['author', 'tags']);
        });
    }
}
