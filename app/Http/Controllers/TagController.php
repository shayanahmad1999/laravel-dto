<?php

namespace App\Http\Controllers;

use App\DTOs\TagData;
use App\Models\Tag;
use App\Http\Requests\StoreTagRequest;
use App\Http\Requests\UpdateTagRequest;
use App\Repositories\TagRepository;
use App\Services\TagService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Throwable;

class TagController extends Controller
{
    protected TagService $service;

    public function __construct(TagService $service)
    {
        $this->service = $service;
    }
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
            $dto = TagData::fromArray($request->validated());
            $tag = $this->service->create($dto);

            return ApiResponse::created($tag, 'Tag created successfully');
        } catch (Throwable $e) {
            return ApiResponse::error('Integrity constraint', 422, $e->getMessage());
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
            $updatedTag = $this->service->update($tag, $request->validated());
            return ApiResponse::success($updatedTag, 'Tag updated successfully');
        } catch (Throwable $e) {
            return ApiResponse::error('Integrity constraint', 422, $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id): JsonResponse
    {
        $deleted = $this->service->delete((int) $id);

        if (! $deleted) {
            return ApiResponse::error('Tag not found.', 404);
        }

        return ApiResponse::noContent('Tag deleted successfully');
    }
}
