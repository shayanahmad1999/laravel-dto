<?php

namespace App\Repositories;

use App\DTOs\AuthorData;
use App\Models\Author;

class AuthorRepository
{
    public function findById(?int $id): ?Author
    {
        return $id ? Author::find($id) : null;
    }

    public function findByEmail(string $email): ?Author
    {
        return Author::where('email', $email)->first();
    }

    public function upsert(AuthorData $dto): Author
    {
        if ($dto->id && ($author = $this->findById($dto->id))) {
            // optional: keep email immutable if you prefer
            $author->update([
                'name'  => $dto->name,
                'email' => $dto->email,
            ]);
            return $author;
        }

        if ($existing = $this->findByEmail($dto->email)) {
            // keep data fresh
            $existing->update(['name' => $dto->name]);
            return $existing;
        }

        return Author::create([
            'name'  => $dto->name,
            'email' => $dto->email,
        ]);
    }
}
