<?php

namespace App\Repositories;

use App\DTOs\TagData;
use App\Models\Tag;
use Illuminate\Support\Str;

class TagRepository
{
    /** @param TagData[] $tags */
    public function upsertMany(array $tags): array
    {
        $ids = [];

        foreach ($tags as $dto) {
            $slug = $dto->slug ?: Str::slug($dto->name);

            $tag = Tag::firstOrCreate(
                ['slug' => $slug],
                ['name' => $dto->name]
            );

            if ($tag->name !== $dto->name) {
                $tag->update(['name' => $dto->name]);
            }

            $ids[] = $tag->id;
        }

        return $ids;
    }
}
