<?php

namespace App\Services;

use App\DTOs\AuthorData;
use App\Models\Author;
use App\Repositories\AuthorRepository;
use Illuminate\Support\Facades\DB;

class AuthorService
{
    public function __construct(protected AuthorRepository $repository) {}

    public function createOrUpdate(AuthorData $dto): Author
    {
        return DB::transaction(fn() => $this->repository->upsert($dto));
    }

    public function delete(int $id): bool
    {
        $author = $this->repository->findById($id);
        if (! $author) {
            return false;
        }

        return $author->delete();
    }
}
