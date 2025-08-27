<?php

namespace App\DTOs;

use Carbon\CarbonImmutable;

final class PostData
{
    /** @param TagData[] $tags */
    public function __construct(
        public readonly string $title,
        public readonly string $content,
        public readonly AuthorData $author,
        public readonly array $tags = [],
        public readonly ?CarbonImmutable $publishedAt = null,
        public readonly string $status = 'draft',
    ) {}

    public static function fromArray(array $data): self
    {
        $tags = array_map(
            fn($t) => $t instanceof TagData ? $t : TagData::fromArray($t),
            $data['tags'] ?? []
        );

        $publishedAt = isset($data['published_at'])
            ? CarbonImmutable::parse($data['published_at'])
            : null;

        return new self(
            title: $data['title'],
            content: $data['content'],
            author: $data['author'] instanceof AuthorData
                ? $data['author']
                : AuthorData::fromArray($data['author']),
            tags: $tags,
            publishedAt: $publishedAt,
            status: $data['status'] ?? 'draft',
        );
    }
}
