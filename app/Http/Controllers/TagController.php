<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use App\Http\Requests\StoreTagRequest;
use App\Http\Requests\UpdateTagRequest;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Throwable;

class TagController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $tags = Tag::all();

        return ApiResponse::success($tags);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTagRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();
            $validated['slug'] = Str::slug($validated['name'], '_');

            $tag = Tag::create($validated);

            return ApiResponse::created($tag, 'Tag created successfully');
        } catch (Throwable $e) {
            return ApiResponse::error(
                'Integrity constraint',
                422,
                $e->getMessage()
            );
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Tag $tag): JsonResponse
    {
        return ApiResponse::success($tag);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTagRequest $request, Tag $tag): JsonResponse
    {
        try {
            $validated = $request->validated();
            $validated['slug'] = Str::slug($validated['name'], '_');

            $tag->update($validated);

            return ApiResponse::success($tag, 'Tag updated successfully');
        } catch (Throwable $e) {
            return ApiResponse::error(
                'Integrity constraint',
                422,
                $e->getMessage()
            );
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id): JsonResponse
    {
        try {
            $tag = Tag::findOrFail($id);
            $tag->delete();

            return ApiResponse::noContent('Tag deleted successfully');
        } catch (Exception $e) {
            return ApiResponse::error(
                'Not Found the the tag.',
                404,
                $e->getMessage()
            );
        }
    }
}
