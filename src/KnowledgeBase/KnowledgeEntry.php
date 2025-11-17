<?php

declare(strict_types=1);

namespace BlackCat\Support\KnowledgeBase;

use InvalidArgumentException;

final class KnowledgeEntry
{
    private function __construct(
        private readonly string $id,
        private readonly string $title,
        private readonly string $content,
        private readonly array $tags
    ) {
    }

    /**
     * @param array<string,mixed> $payload
     */
    public static function fromArray(array $payload): self
    {
        foreach (['id', 'title', 'content'] as $field) {
            if (!isset($payload[$field])) {
                throw new InvalidArgumentException("Knowledge entry missing {$field}");
            }
        }

        return new self(
            (string) $payload['id'],
            (string) $payload['title'],
            (string) $payload['content'],
            array_map('strval', $payload['tags'] ?? [])
        );
    }

    public function id(): string
    {
        return $this->id;
    }

    public function title(): string
    {
        return $this->title;
    }

    public function content(): string
    {
        return $this->content;
    }

    /**
     * @return string[]
     */
    public function tags(): array
    {
        return $this->tags;
    }
}
