<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PostTagController extends Controller
{
    /**
     * Attach a tag to a post.
     */
    public function attach(Request $request, Post $post): JsonResponse
    {
        $request->validate([
            'tag_id' => ['required', 'integer', 'exists:tags,id'],
        ]);

        $tag = Tag::findOrFail($request->tag_id);
        $post->tags()->attach($tag);

        return ApiResponse::success([
            'data' => $post->load('tags')
        ], 'Tag attached to post successfully');
    }

    /**
     * Detach a tag from a post.
     */
    public function detach(Request $request, Post $post): JsonResponse
    {
        $request->validate([
            'tag_id' => ['required', 'integer', 'exists:tags,id'],
        ]);

        $tag = Tag::findOrFail($request->tag_id);
        $post->tags()->detach($tag);

        return ApiResponse::success([
            'data' => $post->load('tags')
        ], 'Tag detached from post successfully');
    }

    /**
     * Sync tags for a post.
     */
    public function sync(Request $request, Post $post): JsonResponse
    {
        $request->validate([
            'tag_ids' => ['required', 'array'],
            'tag_ids.*' => ['integer', 'exists:tags,id'],
        ]);

        $post->tags()->sync($request->tag_ids);

        return ApiResponse::success([
            'data' => $post->load('tags')
        ], 'Tags synced successfully');
    }
}
