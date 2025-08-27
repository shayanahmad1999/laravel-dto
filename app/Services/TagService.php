<?php

namespace App\Services;

use App\DTOs\TagData;
use App\Models\Tag;
use App\Repositories\TagRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TagService
{
    public function __construct(protected TagRepository $repository) {}

    public function create(TagData $dto): Tag
    {
        return DB::transaction(function () use ($dto) {
            $slug = $dto->slug ?? Str::slug($dto->name, '_');
            $tagDto = new TagData(name: $dto->name, slug: $slug);
            $ids = $this->repository->upsertMany([$tagDto]);
            return Tag::findOrFail($ids[0]);
        });
    }

    public function update(Tag $tag, array $validated): Tag
    {
        $validated['slug'] = Str::slug($validated['name'], '_');
        $tag->update($validated);
        return $tag;
    }

    public function delete(int $id): bool
    {
        $tag = Tag::find($id);
        return $tag ? (bool) $tag->delete() : false;
    }
}
