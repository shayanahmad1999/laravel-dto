<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\DTOs\PostData;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Services\PostService;
use Exception;
use Illuminate\Http\JsonResponse;

class PostController extends Controller
{
    public function __construct(private readonly PostService $service) {}

    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $posts = Post::with(['author', 'tags'])->get();

        return ApiResponse::success($posts);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request): JsonResponse
    {
        $dto = PostData::fromArray($request->validated());

        $post = $this->service->create($dto);

        return ApiResponse::created([
            'title'        => $post->title,
            'status'       => $post->status,
        ], 'Post created');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post): JsonResponse
    {
        $post->load(['author', 'tags']);

        return ApiResponse::success([
            'id'           => $post->id,
            'title'        => $post->title,
            'content'      => $post->content,
            'status'       => $post->status,
            'published_at' => optional($post->published_at)?->toIso8601String(),
            'author'       => [
                'id'    => $post->author->id,
                'name'  => $post->author->name,
                'email' => $post->author->email,
            ],
            'tags'         => $post->tags->map(fn($t) => [
                'id'   => $t->id,
                'name' => $t->name,
                'slug' => $t->slug,
            ])->values(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePostRequest $request, Post $post): JsonResponse
    {
        $post->update($request->validated());

        return ApiResponse::success($post->load(['author', 'tags']), 'Post updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id): JsonResponse
    {
        try {

            $post = Post::findOrFail($id);
            $post->delete();

            return ApiResponse::noContent('Post deleted successfully');
        } catch (Exception $e) {
            return ApiResponse::error(
                'Not Found the post.',
                404,
                $e->getMessage()
            );
        }
    }
}
