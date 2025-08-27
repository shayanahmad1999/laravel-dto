<?php

namespace App\Http\Controllers;

use App\DTOs\AuthorData;
use App\Models\Author;
use App\Http\Requests\StoreAuthorRequest;
use App\Http\Requests\UpdateAuthorRequest;
use App\Repositories\AuthorRepository;
use App\Services\AuthorService;
use Exception;
use Illuminate\Http\JsonResponse;

class AuthorController extends Controller
{

    protected AuthorService $service;

    public function __construct(AuthorService $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $authors = Author::all();

        return ApiResponse::success($authors);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAuthorRequest $request): JsonResponse
    {
        $dto = AuthorData::fromArray($request->validated());
        $author = $this->service->createOrUpdate($dto);

        return ApiResponse::created($author, 'Author created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show($id): JsonResponse
    {
        try {
            $author = Author::findOrFail($id);
            return ApiResponse::success($author);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Author Not Found.',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAuthorRequest $request, Author $author): JsonResponse
    {
        $dto = AuthorData::fromArray([
            ...$request->validated(),
            'id' => $author->id,
        ]);

        $updatedAuthor = $this->service->createOrUpdate($dto);

        return ApiResponse::success($updatedAuthor, 'Author updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id): JsonResponse
    {
        $deleted = $this->service->delete((int) $id);

        if (! $deleted) {
            return response()->json([
                'message' => 'Failed to delete author. Author not found.',
            ], 404);
        }

        return ApiResponse::noContent('Author deleted successfully');
    }
}
