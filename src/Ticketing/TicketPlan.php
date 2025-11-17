<?php

declare(strict_types=1);

namespace BlackCat\Support\Ticketing;

use InvalidArgumentException;

final class TicketPlan
{
    private function __construct(
        private readonly string $id,
        private readonly string $name,
        private readonly string $priority,
        private readonly array $routing,
        private readonly array $sla
    ) {
    }

    /**
     * @param array<string,mixed> $payload
     */
    public static function fromArray(array $payload): self
    {
        foreach (['id', 'name', 'priority'] as $field) {
            if (!isset($payload[$field])) {
                throw new InvalidArgumentException("Ticket plan missing {$field}");
            }
        }

        return new self(
            (string) $payload['id'],
            (string) $payload['name'],
            (string) $payload['priority'],
            is_array($payload['routing'] ?? null) ? $payload['routing'] : [],
            is_array($payload['sla'] ?? null) ? $payload['sla'] : []
        );
    }

    public function id(): string
    {
        return $this->id;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function priority(): string
    {
        return $this->priority;
    }

    /**
     * @return array<string,mixed>
     */
    public function routing(): array
    {
        return $this->routing;
    }

    /**
     * @return array<string,mixed>
     */
    public function sla(): array
    {
        return $this->sla;
    }
}
